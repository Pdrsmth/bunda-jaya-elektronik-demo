<?php

namespace App\Filament\Resources\Transaksis\Pages;

use App\Filament\Resources\Transaksis\TransaksiResource;
use App\Models\Barang;
use App\Models\PembayaranPiutang;
use App\Models\PiutangPelanggan;
use App\Models\Transaksi;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Halaman kasir penjualan.
 *
 * Semua aturan checkout API Fase 5 berlaku di sini:
 * barang sama digabung, stok dikunci dan dicek, harga dari
 * server, diskon dihitung server, Tunai boleh kembalian,
 * Transfer dan QRIS harus tepat, Kredit wajib pelanggan
 * dan melahirkan piutang plus catatan uang muka.
 * Gagal satu aturan berarti tidak ada yang tersimpan.
 */
class CreateTransaksi extends CreateRecord
{
    protected static string $resource = TransaksiResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Gabung barang yang sama supaya cek stok kumulatif.
        $items = collect($data['detail'] ?? [])
            ->groupBy('barang_id')
            ->map(fn ($rows, $barangId): array => [
                'barang_id' => (int) $barangId,
                'jumlah' => (int) $rows->sum('jumlah'),
            ])
            ->values();

        if ($items->isEmpty()) {
            throw ValidationException::withMessages([
                'data.detail' => 'Pilih minimal satu barang.',
            ]);
        }

        $barangMap = Barang::whereIn('id', $items->pluck('barang_id'))
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $subtotal = 0;

        foreach ($items as $item) {
            $barang = $barangMap->get($item['barang_id']);

            if (! $barang || $barang->stok < $item['jumlah']) {
                throw ValidationException::withMessages([
                    'data.detail' => 'Stok ' . ($barang?->nama ?? 'barang') . ' tidak cukup, sisa ' . ($barang?->stok ?? 0) . '.',
                ]);
            }

            $subtotal += (float) $barang->harga_jual * $item['jumlah'];
        }

        $diskonTipe = $data['diskon_tipe'] ?? null;
        $diskonNilai = (float) ($data['diskon_nilai'] ?? 0);

        if ($diskonTipe === 'Persen' && $diskonNilai > 100) {
            throw ValidationException::withMessages([
                'data.diskon_nilai' => 'Diskon persen maksimal 100.',
            ]);
        }

        $diskonAmount = $diskonTipe === 'Persen'
            ? $subtotal * $diskonNilai / 100
            : $diskonNilai;

        if ($diskonAmount > $subtotal) {
            throw ValidationException::withMessages([
                'data.diskon_nilai' => 'Diskon tidak boleh melebihi subtotal.',
            ]);
        }

        $total = $subtotal - $diskonAmount;
        $metode = $data['metode_bayar'];
        $jumlahBayar = (float) ($data['jumlah_bayar'] ?? 0);
        $kembalian = 0;

        if ($metode === 'Tunai') {
            if ($jumlahBayar < $total) {
                throw ValidationException::withMessages([
                    'data.jumlah_bayar' => 'Uang tunai kurang dari total.',
                ]);
            }

            $kembalian = $jumlahBayar - $total;
        } elseif (in_array($metode, ['Transfer', 'QRIS'], true)) {
            if (abs($jumlahBayar - $total) > 0.01) {
                throw ValidationException::withMessages([
                    'data.jumlah_bayar' => 'Pembayaran ' . $metode . ' harus tepat sebesar total.',
                ]);
            }
        } else {
            $uangMuka = (float) ($data['uang_muka'] ?? 0);

            if ($uangMuka > $total) {
                throw ValidationException::withMessages([
                    'data.uang_muka' => 'Uang muka tidak boleh melebihi total.',
                ]);
            }

            $jumlahBayar = $uangMuka;
        }

        $transaksi = Transaksi::create([
            'nomor' => 'TRX-TMP-' . Str::uuid(),
            'tanggal' => now(),
            'kasir_id' => auth()->id(),
            'subtotal' => $subtotal,
            'diskon_tipe' => $diskonAmount > 0 ? $diskonTipe : null,
            'diskon_nilai' => $diskonAmount > 0 ? $diskonNilai : 0,
            'diskon_amount' => $diskonAmount,
            'total' => $total,
            'metode_bayar' => $metode,
            'jumlah_bayar' => $jumlahBayar,
            'kembalian' => $kembalian,
            'idempotency_key' => (string) Str::uuid(),
        ]);

        $transaksi->update([
            'nomor' => 'TRX-' . now()->format('Ymd') . '-' . str_pad($transaksi->id, 4, '0', STR_PAD_LEFT),
        ]);

        foreach ($items as $item) {
            $barang = $barangMap->get($item['barang_id']);

            // Snapshot harga jual dan harga beli saat transaksi,
            // laporan laba tidak berubah walau harga barang
            // diubah belakangan.
            $transaksi->detail()->create([
                'barang_id' => $barang->id,
                'jumlah' => $item['jumlah'],
                'harga_jual' => $barang->harga_jual,
                'harga_beli' => $barang->harga_beli,
                'subtotal' => (float) $barang->harga_jual * $item['jumlah'],
            ]);

            $barang->decrement('stok', $item['jumlah']);
        }

        if ($metode === 'Kredit') {
            $uangMuka = (float) ($data['uang_muka'] ?? 0);
            $sisa = $total - $uangMuka;

            $piutang = PiutangPelanggan::create([
                'transaksi_id' => $transaksi->id,
                'pelanggan_nama' => $data['pelanggan_nama'],
                'pelanggan_kontak' => $data['pelanggan_kontak'],
                'total_piutang' => $total,
                'uang_muka' => $uangMuka,
                'sudah_dibayar' => $uangMuka,
                'sisa_piutang' => $sisa,
                'status' => $sisa <= 0 ? 'Lunas' : 'Belum Lunas',
            ]);

            if ($uangMuka > 0) {
                PembayaranPiutang::create([
                    'piutang_id' => $piutang->id,
                    'tanggal_bayar' => today(),
                    'jumlah_bayar' => $uangMuka,
                    'metode_bayar' => $data['dp_metode_bayar'] ?? 'Tunai',
                    'user_id' => auth()->id(),
                ]);
            }
        }

        return $transaksi;
    }
}