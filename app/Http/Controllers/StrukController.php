<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\View\View;

/**
 * Halaman cetak struk penjualan.
 * Hanya akun login yang bisa membuka, isinya ringkas
 * buat kertas kasir 80 mm.
 */
class StrukController extends Controller
{
    public function __invoke(Transaksi $transaksi): View
    {
        $transaksi->load(['detail.barang', 'kasir', 'piutang']);

        return view('struk', ['transaksi' => $transaksi]);
    }
}