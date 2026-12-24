<?php

namespace App\Filament\Resources\Pembelians\Pages;

use App\Filament\Resources\Pembelians\PembelianResource;
use App\Models\Barang;
use App\Models\HutangSupplier;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

/**
 * Halaman buat pembelian.
 *
 * Sebelum simpan: total dihitung server dari daftar barang,
 * nomor sementara dibuat, pencatat adalah user yang login.
 * Sesudah simpan: nomor final dari ID, stok barang naik,
 * dan hutang supplier lahir otomatis bila status Hutang.
 * Semua dalam satu transaksi database panel, jadi gagal
 * di tengah berarti tidak ada yang tersimpan setengah.
 */
class CreatePembelian extends CreateRecord
{
    protected static string $resource = PembelianResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['total'] = 0;

        $data['nomor'] = 'BUY-TMP-' . Str::uuid();
        $data['user_id'] = auth()->id();
        $data['idempotency_key'] = (string) Str::uuid();

        // Lunas tidak punya jatuh tempo, Hutang tidak punya
        // metode bayar, sama seperti aturan API.
        if ($data['status_bayar'] === 'Lunas') {
            $data['jatuh_tempo'] = null;
        } else {
            $data['metode_bayar'] = null;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        $pembelian = $this->record;
    // Total dihitung ulang dari detail yang benar-benar
    // tersimpan, bukan dari data form.
    $pembelian->update([
    'total' => $pembelian->detail()->sum('subtotal'),
]);
        $pembelian->update([
            'nomor' => 'BUY-' . $pembelian->tanggal->format('Ymd') . '-' . str_pad($pembelian->id, 4, '0', STR_PAD_LEFT),
        ]);

        foreach ($pembelian->detail as $item) {
            Barang::whereKey($item->barang_id)->increment('stok', $item->jumlah);
        }

        if ($pembelian->status_bayar === 'Hutang') {
            HutangSupplier::create([
                'pembelian_id' => $pembelian->id,
                'supplier_id' => $pembelian->supplier_id,
                'total_hutang' => $pembelian->total,
                'sudah_dibayar' => 0,
                'sisa_hutang' => $pembelian->total,
                'jatuh_tempo' => $pembelian->jatuh_tempo,
                'status' => 'Belum Lunas',
            ]);
        }
    }
}