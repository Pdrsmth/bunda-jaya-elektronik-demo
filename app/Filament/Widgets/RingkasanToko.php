<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use App\Models\HutangSupplier;
use App\Models\PiutangPelanggan;
use App\Models\Transaksi;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Kartu angka ringkasan toko di dashboard.
 *
 * Hitungannya sama dengan API dashboard Fase 5:
 * transaksi dan omzet hari ini, laba kotor hari ini,
 * stok menipis, piutang aktif, hutang jatuh tempo dekat.
 */
class RingkasanToko extends BaseWidget
{
    // Angka toko tidak perlu diperbarui tiap 5 detik,
    // cukup saat halaman dibuka.
    protected ?string $pollingInterval = null;

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $hariIni = Transaksi::whereDate('tanggal', today());

        $jumlahTransaksi = (clone $hariIni)->count();
        $omzet = (float) (clone $hariIni)->sum('total');

        // Laba kotor: omzet setelah diskon dikurangi HPP,
        // HPP dari harga beli snapshot di detail transaksi.
        $hpp = (float) Transaksi::whereDate('tanggal', today())
            ->join('transaksi_detail', 'transaksi_detail.transaksi_id', '=', 'transaksi.id')
            ->sum(\DB::raw('transaksi_detail.jumlah * transaksi_detail.harga_beli'));
        $laba = $omzet - $hpp;

        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        $piutangAktif = PiutangPelanggan::where('status', 'Belum Lunas');
        $jumlahPiutang = (clone $piutangAktif)->count();
        $sisaPiutang = (float) (clone $piutangAktif)->sum('sisa_piutang');

        $hutangDekat = HutangSupplier::where('status', 'Belum Lunas')
            ->whereDate('jatuh_tempo', '<=', today()->addDays(7));
        $jumlahHutang = (clone $hutangDekat)->count();
        $sisaHutang = (float) (clone $hutangDekat)->sum('sisa_hutang');

        return [
            Stat::make('Transaksi Hari Ini', number_format($jumlahTransaksi, 0, ',', '.'))
                ->description('Omzet ' . $this->rupiah($omzet))
                ->color('info'),
            Stat::make('Laba Kotor Hari Ini', $this->rupiah($laba))
                ->description('Omzet dikurangi HPP')
                ->color($laba >= 0 ? 'success' : 'danger'),
            Stat::make('Stok Menipis', number_format($stokMenipis, 0, ',', '.') . ' barang')
                ->description('Stok di bawah atau sama dengan minimum')
                ->color($stokMenipis > 0 ? 'warning' : 'success'),
            Stat::make('Piutang Aktif', $this->rupiah($sisaPiutang))
                ->description($jumlahPiutang . ' pelanggan belum lunas')
                ->color($jumlahPiutang > 0 ? 'warning' : 'success'),
            Stat::make('Hutang Jatuh Tempo 7 Hari', $this->rupiah($sisaHutang))
                ->description($jumlahHutang . ' hutang supplier')
                ->color($jumlahHutang > 0 ? 'danger' : 'success'),
        ];
    }

    private function rupiah(float $nilai): string
    {
        return 'Rp' . number_format($nilai, 0, ',', '.');
    }
}