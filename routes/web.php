<?php

use App\Http\Controllers\SitusController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

// Web resmi toko, boleh dibuka tanpa login.
Route::get('/', [SitusController::class, 'beranda'])->name('situs.beranda');
Route::get('/daftar-harga', [SitusController::class, 'daftarHarga'])->name('situs.daftar-harga');
Route::get('/paket-cctv', [SitusController::class, 'paketCctv'])->name('situs.paket-cctv');
Route::get('/kontak', [SitusController::class, 'kontak'])->name('situs.kontak');

// Struk hanya untuk akun yang sudah login panel.
Route::middleware('auth')->get('/struk/{transaksi}', StrukController::class)
    ->name('struk.cetak');