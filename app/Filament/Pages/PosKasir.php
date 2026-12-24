<?php

namespace App\Filament\Pages;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\PembayaranPiutang;
use App\Models\PiutangPelanggan;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * POS kasir grid barang.
 *
 * Klik barang masuk keranjang, pembayaran di kanan.
 * Aturan checkout sama dengan POS form lama: stok
 * dikunci dan dicek, harga dari server, diskon tidak
 * boleh melebihi subtotal, Tunai boleh kembalian,
 * Transfer dan QRIS harus pas, Kredit melahirkan
 * piutang. Semua dalam satu database transaction.
 */
class PosKasir extends Page
{
    protected string $view = 'filament.pages.pos-kasir';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'POS Kasir';

    protected static string|\UnitEnum|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 0;

    public string $cari = '';

    public ?int $kategoriId = null;

    /** Keranjang: barang_id => jumlah */
    public array $keranjang = [];

    public string $diskonTipe = 'Nominal';

    public float $diskonNilai = 0;

    public string $metodeBayar = 'Tunai';

    public float $jumlahBayar = 0;

    public string $pelangganNama = '';

    public string $pelangganKontak = '';

    public float $uangMuka = 0;

    public string $dpMetode = 'Tunai';

    public function getBarangProperty()
    {
        return Barang::query()
            ->when($this->kategoriId, fn ($q) => $q->where('kategori_id', $this->kategoriId))
            ->when($this->cari !== '', fn ($q) => $q->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->cari . '%')
                    ->orWhere('kode', 'like', '%' . $this->cari . '%');
            }))
            ->orderBy('nama')
            ->limit(60)
            ->get();
    }

    public function getKategoriProperty()
    {
        return Kategori::orderBy('nama')->get();
    }

    public function tambah(int $barangId): void
    {
        $barang = Barang::find($barangId);

        if (! $barang || $barang->stok <= 0) {
            Notification::make()->title('Stok habis')->danger()->send();

            return;
        }

        $jumlah = ($this->keranjang[$barangId] ?? 0) + 1;

        if ($jumlah > $barang->stok) {
            Notification::make()->title('Stok tidak cukup, sisa ' . $barang->stok)->danger()->send();

            return;
        }

        $this->keranjang[$barangId] = $jumlah;
    }

    public function kurang(int $barangId): void
    {
        if (! isset($this->keranjang[$barangId])) {
            return;
        }

        $this->keranjang[$barangId]--;

        if ($this->keranjang[$barangId] <= 0) {
            unset($this->keranjang[$barangId]);
        }
    }

    public function hapus(int $barangId): void
    {
        unset($this->keranjang[$barangId]);
    }

    public function getIsiKeranjangProperty(): array
    {
        $isi = [];

        foreach ($this->keranjang as $barangId => $jumlah) {
            $barang = Barang::find($barangId);

            if ($barang) {
                $isi[] = [
                    'barang' => $barang,
                    'jumlah' => $jumlah,
                    'subtotal' => $jumlah * (float) $barang->harga_jual,
                ];
            }
        }

        return $isi;
    }

    public function getSubtotalProperty(): float
    {
        return array_sum(array_column($this->isiKeranjang, 'subtotal'));
    }

    public function getDiskonAmountProperty(): float
    {
        if ($this->diskonTipe === 'Persen') {
            return $this->subtotal * min($this->diskonNilai, 100) / 100;
        }

        return min($this->diskonNilai, $this->subtotal);
    }

    public function getTotalProperty(): float
    {
        return max($this->subtotal - $this->diskonAmount, 0);
    }

    public function getKembalianProperty(): float
    {
        return max($this->jumlahBayar - $this->total, 0);
    }

    public function nominalCepat(float $nominal): void
    {
        $this->jumlahBayar = $nominal;
    }

    public function uangPas(): void
    {
        $this->jumlahBayar = $this->total;
    }

    public function checkout(): void
    {
        if ($this->keranjang === []) {
            Notification::make()->title('Keranjang kosong')->danger()->send();

            return;
        }

        if ($this->metodeBayar === 'Kredit' && ($this->pelangganNama === '' || $this->pelangganKontak === '')) {
            Notification::make()->title('Kredit wajib nama dan nomor HP pelanggan')->danger()->send();

            return;
        }

        try {
            $transaksi = DB::transaction(function () {
                $subtotal = 0;
                $baris = [];

                foreach ($this->keranjang as $barangId => $jumlah) {
                    $barang = Barang::lockForUpdate()->findOrFail($barangId);

                    if ($jumlah > $barang->stok) {
                        throw new \RuntimeException('Stok ' . $barang->nama . ' tidak cukup, sisa ' . $barang->stok);
                    }

                    $subtotal += $jumlah * (float) $barang->harga_jual;
                    $baris[] = [$barang, $jumlah];
                }

                $diskon = $this->diskonTipe === 'Persen'
                    ? $subtotal * min($this->diskonNilai, 100) / 100
                    : min($this->diskonNilai, $subtotal);
                $total = $subtotal - $diskon;

                if ($this->metodeBayar === 'Tunai' && $this->jumlahBayar < $total) {
                    throw new \RuntimeException('Jumlah bayar kurang dari total');
                }

                if (in_array($this->metodeBayar, ['Transfer', 'QRIS']) && (float) $this->jumlahBayar !== (float) $total) {
                    throw new \RuntimeException($this->metodeBayar . ' harus pas sebesar total');
                }

                if ($this->metodeBayar === 'Kredit' && $this->uangMuka > $total) {
                    throw new \RuntimeException('Uang muka melebihi total');
                }

                $transaksi = Transaksi::create([
                    'nomor' => 'TRX-TMP-' . Str::uuid(),
                    'tanggal' => now(),
                    'kasir_id' => auth()->id(),
                    'subtotal' => $subtotal,
                    'diskon_tipe' => $this->diskonNilai > 0 ? $this->diskonTipe : null,
                    'diskon_nilai' => $this->diskonNilai,
                    'diskon_amount' => $diskon,
                    'total' => $total,
                    'metode_bayar' => $this->metodeBayar,
                    'jumlah_bayar' => $this->metodeBayar === 'Kredit' ? $this->uangMuka : $this->jumlahBayar,
                    'kembalian' => $this->metodeBayar === 'Tunai' ? $this->jumlahBayar - $total : 0,
                    'idempotency_key' => (string) Str::uuid(),
                ]);

                $transaksi->update([
                    'nomor' => 'TRX-' . now()->format('Ymd') . '-' . str_pad((string) $transaksi->id, 4, '0', STR_PAD_LEFT),
                ]);

                foreach ($baris as [$barang, $jumlah]) {
                    TransaksiDetail::create([
                        'transaksi_id' => $transaksi->id,
                        'barang_id' => $barang->id,
                        'jumlah' => $jumlah,
                        'harga_jual' => $barang->harga_jual,
                        'harga_beli' => $barang->harga_beli,
                        'subtotal' => $jumlah * (float) $barang->harga_jual,
                    ]);

                    $barang->decrement('stok', $jumlah);
                }

                if ($this->metodeBayar === 'Kredit') {
                    $piutang = PiutangPelanggan::create([
                        'transaksi_id' => $transaksi->id,
                        'pelanggan_nama' => $this->pelangganNama,
                        'pelanggan_kontak' => $this->pelangganKontak,
                        'total_piutang' => $total,
                        'uang_muka' => $this->uangMuka,
                        'sudah_dibayar' => $this->uangMuka,
                        'sisa_piutang' => $total - $this->uangMuka,
                        'status' => $total - $this->uangMuka <= 0 ? 'Lunas' : 'Belum Lunas',
                    ]);

                    if ($this->uangMuka > 0) {
                        PembayaranPiutang::create([
                            'piutang_id' => $piutang->id,
                            'tanggal_bayar' => today(),
                            'jumlah_bayar' => $this->uangMuka,
                            'metode_bayar' => $this->dpMetode,
                            'user_id' => auth()->id(),
                        ]);
                    }
                }

                return $transaksi;
            });
        } catch (\RuntimeException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();

            return;
        }

        $this->reset(['keranjang', 'diskonNilai', 'jumlahBayar', 'pelangganNama', 'pelangganKontak', 'uangMuka', 'cari']);

        Notification::make()
            ->title('Transaksi ' . $transaksi->nomor . ' tersimpan')
            ->success()
            ->send();

        $this->redirect(route('struk.cetak', $transaksi), navigate: false);
    }
}