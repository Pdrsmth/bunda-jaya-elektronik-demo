<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\MerekController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\PembelianController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\HutangController;
use App\Http\Controllers\Api\PiutangController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\LaporanController;

// Login terbuka, belum punya token memang belum bisa bawa token.
Route::post('login', [AuthController::class, 'login']);

// Semua di dalam grup ini wajib token login yang sah.
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    Route::apiResource('kategori', KategoriController::class);
    Route::apiResource('merek', MerekController::class);
    Route::apiResource('supplier', SupplierController::class);
    Route::apiResource('barang', BarangController::class);

    // Kelola Pengguna, dijaga UserPolicy khusus Admin.
Route::apiResource('pengguna', UserController::class)
    ->parameters(['pengguna' => 'pengguna']);

    // Pembelian hanya daftar, detail, dan tambah.
// Tidak ada ubah dan hapus, riwayat tidak diutak-atik.
Route::apiResource('pembelian', PembelianController::class)
    ->only(['index', 'show', 'store']);

    // Transaksi penjualan, semua role boleh checkout.
Route::apiResource('transaksi', TransaksiController::class)
    ->only(['index', 'show', 'store']);

    // Hutang dan piutang, Admin dan Owner saja.
Route::get('hutang', [HutangController::class, 'index']);
Route::get('hutang/{hutang}', [HutangController::class, 'show']);
Route::post('hutang/{hutang}/bayar', [HutangController::class, 'bayar']);
Route::get('piutang', [PiutangController::class, 'index']);
Route::get('piutang/{piutang}', [PiutangController::class, 'show']);
Route::post('piutang/{piutang}/bayar', [PiutangController::class, 'bayar']);

// Dashboard semua role, laporan hanya Owner.
Route::get('dashboard', [DashboardController::class, 'metrics']);
Route::get('dashboard/chart-7hari', [DashboardController::class, 'chart7Hari']);
Route::get('laporan/penjualan-harian', [LaporanController::class, 'penjualanHarian']);
Route::get('laporan/terlaris', [LaporanController::class, 'terlaris']);
Route::get('laporan/stok-menipis', [LaporanController::class, 'stokMenipis']);
Route::get('laporan/kas-harian', [LaporanController::class, 'kasHarian']);
});
