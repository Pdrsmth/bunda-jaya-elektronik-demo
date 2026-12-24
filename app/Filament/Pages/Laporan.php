<?php

namespace App\Filament\Pages;

use App\Models\Barang;
use App\Models\PembayaranHutang;
use App\Models\PembayaranPiutang;
use App\Models\Pembelian;
use App\Models\Transaksi;
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

/**
 * Halaman laporan toko, khusus Owner.
 *
 * Isinya sama dengan laporan API Fase 5: penjualan harian
 * per metode, barang terlaris 30 hari terakhir sampai
 * tanggal pilihan, stok menipis, dan kas harian tunai.
 * Admin dan Kasir tidak melihat menu ini dan ditolak
 * kalau membuka alamatnya langsung.
 */
class Laporan extends Page
{
    protected string $view = 'filament.pages.laporan';

    protected static ?string $title = 'Laporan';

    protected static ?string $navigationLabel = 'Laporan';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    // Tanggal laporan, bisa diganti dari halaman.
    public string $tanggal = '';

    public function mount(): void
    {
        $this->tanggal = today()->toDateString();
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    protected function getViewData(): array
    {
        $tanggal = Carbon::parse($this->tanggal ?: today());

        $penjualan = Transaksi::whereDate('tanggal', $tanggal);

        $perMetode = (clone $penjualan)
            ->select('metode_bayar', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total) as total'))
            ->groupBy('metode_bayar')
            ->get()
            ->keyBy('metode_bayar');

        $pendapatan = (float) (clone $penjualan)->sum('total');

        $hpp = (float) Transaksi::whereDate('transaksi.tanggal', $tanggal)
            ->join('transaksi_detail', 'transaksi_detail.transaksi_id', '=', 'transaksi.id')
            ->sum(DB::raw('transaksi_detail.jumlah * transaksi_detail.harga_beli'));

        // Terlaris 30 hari sampai tanggal pilihan, laba per
        // barang dari snapshot harga jual dan harga beli.
        $terlaris = DB::table('transaksi_detail')
            ->join('transaksi', 'transaksi.id', '=', 'transaksi_detail.transaksi_id')
            ->join('barang', 'barang.id', '=', 'transaksi_detail.barang_id')
            ->whereBetween('transaksi.tanggal', [$tanggal->copy()->subDays(29)->startOfDay(), $tanggal->copy()->endOfDay()])
            ->select(
                'barang.nama',
                DB::raw('SUM(transaksi_detail.jumlah) as jumlah'),
                DB::raw('SUM(transaksi_detail.subtotal) as pendapatan'),
                DB::raw('SUM(transaksi_detail.jumlah * (transaksi_detail.harga_jual - transaksi_detail.harga_beli)) as laba')
            )
            ->groupBy('barang.id', 'barang.nama')
            ->orderByDesc('jumlah')
            ->limit(10)
            ->get();

        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        // Kas harian hanya arus tunai, tanpa saldo awal fiktif.
        $kasMasukPenjualan = (float) Transaksi::whereDate('tanggal', $tanggal)
            ->where('metode_bayar', 'Tunai')
            ->sum('total');
        $kasMasukPiutang = (float) PembayaranPiutang::whereDate('tanggal_bayar', $tanggal)
            ->where('metode_bayar', 'Tunai')
            ->sum('jumlah_bayar');
        $kasKeluarPembelian = (float) Pembelian::whereDate('tanggal', $tanggal)
            ->where('status_bayar', 'Lunas')
            ->where('metode_bayar', 'Tunai')
            ->sum('total');
        $kasKeluarHutang = (float) PembayaranHutang::whereDate('tanggal_bayar', $tanggal)
            ->where('metode_bayar', 'Tunai')
            ->sum('jumlah_bayar');

        return [
            'tanggalTampil' => $tanggal->translatedFormat('l, j F Y'),
            'perMetode' => $perMetode,
            'jumlahTransaksi' => (clone $penjualan)->count(),
            'pendapatan' => $pendapatan,
            'hpp' => $hpp,
            'laba' => $pendapatan - $hpp,
            'terlaris' => $terlaris,
            'stokMenipis' => $stokMenipis,
            'kasMasuk' => $kasMasukPenjualan + $kasMasukPiutang,
            'kasKeluar' => $kasKeluarPembelian + $kasKeluarHutang,
            'kasMasukPenjualan' => $kasMasukPenjualan,
            'kasMasukPiutang' => $kasMasukPiutang,
            'kasKeluarPembelian' => $kasKeluarPembelian,
            'kasKeluarHutang' => $kasKeluarHutang,
        ];
    }

    public function rupiah(float $nilai): string
    {
        return 'Rp' . number_format($nilai, 0, ',', '.');
    }
}