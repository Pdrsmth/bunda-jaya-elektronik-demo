<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BarangResource;
use App\Http\Resources\TransaksiResource;
use App\Models\Barang;
use App\Models\PembayaranHutang;
use App\Models\PembayaranPiutang;
use App\Models\Pembelian;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * LaporanController, laporan finansial toko.
 * Hanya Owner, ditegakkan di sini, bukan cuma
 * menu-nya disembunyikan di tampilan.
 */
class LaporanController extends Controller
{
    private function hanyaOwner(Request $request): void
    {
        abort_unless(
            $request->user()->isOwner(),
            403,
            'Akses ditolak. Laporan hanya untuk Owner.'
        );
    }

    /**
     * GET /api/laporan/penjualan-harian?tanggal=2026-12-23
     */
    public function penjualanHarian(Request $request): JsonResponse
    {
        $this->hanyaOwner($request);

        $tanggal = $request->input('tanggal', now()->toDateString());
        $query = Transaksi::whereDate('tanggal', $tanggal);

        $perMetode = collect(['Tunai', 'Transfer', 'QRIS', 'Kredit'])
            ->mapWithKeys(function ($metode) use ($tanggal) {
                $q = Transaksi::whereDate('tanggal', $tanggal)
                    ->where('metode_bayar', $metode);

                return [
                    strtolower($metode) => (float) (clone $q)->sum('total'),
                    strtolower($metode) . '_count' => (clone $q)->count(),
                ];
            });

        $pendapatan = (float) (clone $query)->sum('total');
        $hpp = (float) TransaksiDetail::whereHas(
            'transaksi',
            fn ($q) => $q->whereDate('tanggal', $tanggal)
        )->sum(DB::raw('jumlah * harga_beli'));

        return response()->json([
            'data' => [
                'tanggal' => $tanggal,
                'summary' => array_merge($perMetode->all(), [
                    'total_transaksi' => (clone $query)->count(),
                    'total_pendapatan' => $pendapatan,
                    'total_hpp' => $hpp,
                    'laba_kotor' => $pendapatan - $hpp,
                ]),
                'transactions' => TransaksiResource::collection(
                    (clone $query)
                        ->with(['kasir', 'detail.barang', 'piutang'])
                        ->orderByDesc('tanggal')
                        ->get()
                ),
            ],
        ]);
    }

    /**
     * GET /api/laporan/terlaris?date_from=&date_to=&sort=quantity
     * sort boleh quantity, revenue, atau profit.
     */
    public function terlaris(Request $request): JsonResponse
    {
        $this->hanyaOwner($request);

        $dari = $request->input('date_from', now()->startOfMonth()->toDateString());
        $sampai = $request->input('date_to', now()->toDateString());

        $kolomSort = [
            'quantity' => 'total_terjual',
            'revenue' => 'total_revenue',
            'profit' => 'total_laba',
        ][$request->input('sort', 'quantity')] ?? 'total_terjual';

        $produk = TransaksiDetail::join(
                'barang', 'barang.id', '=', 'transaksi_detail.barang_id'
            )
            ->join(
                'transaksi', 'transaksi.id', '=', 'transaksi_detail.transaksi_id'
            )
            ->leftJoin('kategori', 'kategori.id', '=', 'barang.kategori_id')
            ->leftJoin('merek', 'merek.id', '=', 'barang.merek_id')
            ->whereBetween(DB::raw('DATE(transaksi.tanggal)'), [$dari, $sampai])
            ->select(
                'barang.id',
                'barang.kode',
                'barang.nama',
                'kategori.nama as kategori',
                'merek.nama as merek',
                DB::raw('SUM(transaksi_detail.jumlah) as total_terjual'),
                DB::raw('SUM(transaksi_detail.subtotal) as total_revenue'),
                // Laba per barang memperhitungkan jatah diskon transaksi.
                DB::raw(
                    'SUM(transaksi_detail.subtotal
                        - (transaksi_detail.subtotal * transaksi.diskon_amount
                            / NULLIF(transaksi.subtotal, 0))
                        - transaksi_detail.jumlah * transaksi_detail.harga_beli
                    ) as total_laba'
                )
            )
            ->groupBy(
                'barang.id', 'barang.kode', 'barang.nama',
                'kategori.nama', 'merek.nama'
            )
            ->orderByDesc($kolomSort)
            ->limit(50)
            ->get();

        return response()->json([
            'data' => [
                'period' => ['from' => $dari, 'to' => $sampai],
                'products' => $produk->map(fn ($p) => [
                    'id' => $p->id,
                    'kode' => $p->kode,
                    'nama' => $p->nama,
                    'kategori' => $p->kategori,
                    'merek' => $p->merek,
                    'total_terjual' => (int) $p->total_terjual,
                    'total_revenue' => (float) $p->total_revenue,
                    'total_laba' => (float) $p->total_laba,
                ]),
            ],
        ]);
    }

    /**
     * GET /api/laporan/stok-menipis
     */
    public function stokMenipis(Request $request): JsonResponse
    {
        $this->hanyaOwner($request);

        $barang = Barang::with(['kategori', 'merek'])
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->orderByDesc('stok_minimum')
            ->get();

        return response()->json([
            'data' => BarangResource::collection($barang),
        ]);
    }

    /**
     * GET /api/laporan/kas-harian?tanggal=2026-12-23
     * Arus kas tunai hari itu saja, tanpa saldo awal fiktif.
     * Masuk: penjualan tunai dan cicilan piutang tunai.
     * Keluar: pembelian lunas tunai dan bayar hutang tunai.
     */
    public function kasHarian(Request $request): JsonResponse
    {
        $this->hanyaOwner($request);

        $tanggal = $request->input('tanggal', now()->toDateString());

        $masukPenjualan = (float) Transaksi::whereDate('tanggal', $tanggal)
            ->where('metode_bayar', 'Tunai')
            ->sum('total');

        $masukPiutang = (float) PembayaranPiutang::whereDate(
                'tanggal_bayar', $tanggal
            )
            ->where('metode_bayar', 'Tunai')
            ->sum('jumlah_bayar');

        $keluarPembelian = (float) Pembelian::whereDate('tanggal', $tanggal)
            ->where('status_bayar', 'Lunas')
            ->where('metode_bayar', 'Tunai')
            ->sum('total');

        $keluarHutang = (float) PembayaranHutang::whereDate(
                'tanggal_bayar', $tanggal
            )
            ->where('metode_bayar', 'Tunai')
            ->sum('jumlah_bayar');

        $kasMasuk = $masukPenjualan + $masukPiutang;
        $kasKeluar = $keluarPembelian + $keluarHutang;

        return response()->json([
            'data' => [
                'tanggal' => $tanggal,
                'kas_masuk' => $kasMasuk,
                'kas_keluar' => $kasKeluar,
                'selisih' => $kasMasuk - $kasKeluar,
                'detail_kas_masuk' => Transaksi::whereDate('tanggal', $tanggal)
                    ->where('metode_bayar', 'Tunai')
                    ->orderByDesc('tanggal')
                    ->get(['nomor', 'tanggal', 'total', 'metode_bayar'])
                    ->map(fn ($t) => [
                        'nomor' => $t->nomor,
                        'tanggal' => $t->tanggal->toDateTimeString(),
                        'total' => (float) $t->total,
                        'metode_bayar' => $t->metode_bayar,
                    ]),
            ],
        ]);
    }
}