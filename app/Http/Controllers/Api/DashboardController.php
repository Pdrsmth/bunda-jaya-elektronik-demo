<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Http\Resources\HutangResource;
use App\Models\Barang;
use App\Models\HutangSupplier;
use App\Models\PiutangPelanggan;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * DashboardController, angka ringkasan halaman depan
 * dan data grafik 7 hari. Boleh dilihat semua role
 * yang sudah login.
 */
class DashboardController extends Controller
{
    /**
     * GET /api/dashboard
     */
    public function metrics(): JsonResponse
    {
        $hariIni = now()->toDateString();

        $transaksiHariIni = Transaksi::whereDate('tanggal', $hariIni);

        $omzet = (float) (clone $transaksiHariIni)->sum('total');

        // Laba kotor: omzet setelah diskon dikurangi HPP.
        $hpp = (float) TransaksiDetail::whereHas(
            'transaksi',
            fn ($q) => $q->whereDate('tanggal', $hariIni)
        )->sum(DB::raw('jumlah * harga_beli'));

        $stokMenipis = Barang::with(['kategori', 'merek'])
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(5)
            ->get();

        $terlaris = TransaksiDetail::join(
                'barang', 'barang.id', '=', 'transaksi_detail.barang_id'
            )
            ->select(
                'barang.nama',
                DB::raw('SUM(transaksi_detail.jumlah) as total_qty'),
                DB::raw('SUM(transaksi_detail.subtotal) as total_revenue')
            )
            ->groupBy('barang.id', 'barang.nama')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Hutang yang jatuh tempo dalam 7 hari, termasuk terlambat.
        $hutangDekat = HutangSupplier::with('supplier')
            ->where('status', 'Belum Lunas')
            ->whereDate('jatuh_tempo', '<=', now()->addDays(7))
            ->orderBy('jatuh_tempo')
            ->limit(5)
            ->get();

        $piutangAktif = PiutangPelanggan::where('status', 'Belum Lunas');

        return response()->json([
            'data' => [
                'total_transaksi' => (clone $transaksiHariIni)->count(),
                'total_omzet' => $omzet,
                'laba_kotor' => $omzet - $hpp,
                'stok_menipis_count' => Barang::whereColumn(
                    'stok', '<=', 'stok_minimum'
                )->count(),
                'top_products' => $terlaris->map(fn ($p) => [
                    'nama' => $p->nama,
                    'total_qty' => (int) $p->total_qty,
                    'total_revenue' => (float) $p->total_revenue,
                ]),
                'low_stock_items' => BarangResource::collection($stokMenipis),
                'active_debts' => HutangResource::collection($hutangDekat),
                'piutang_aktif_count' => (clone $piutangAktif)->count(),
                'piutang_aktif_total' => (float) (clone $piutangAktif)
                    ->sum('sisa_piutang'),
            ],
        ]);
    }

    /**
     * GET /api/dashboard/chart-7hari
     */
    public function chart7Hari(): JsonResponse
    {
        $data = collect(range(6, 0))->map(function ($mundur) {
            $tanggal = now()->subDays($mundur)->toDateString();
            $query = Transaksi::whereDate('tanggal', $tanggal);

            return [
                'date' => $tanggal,
                'label' => now()->subDays($mundur)->translatedFormat('D, j M'),
                'count' => (clone $query)->count(),
                'omzet' => (float) (clone $query)->sum('total'),
            ];
        });

        return response()->json(['data' => $data]);
    }
}