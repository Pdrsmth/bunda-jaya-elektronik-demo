<?php

use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Struk hanya untuk akun yang sudah login panel.
Route::middleware('auth')->get('/struk/{transaksi}', StrukController::class)
    ->name('struk.cetak');