<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * SitusController
 *
 * Tugasnya: halaman publik web resmi toko.
 * Halaman ini boleh dibuka tanpa login, jadi
 * hanya data aman yang dikirim ke tampilan:
 * nama barang, harga jual, dan status stok.
 * Harga beli dan jumlah stok persis tidak keluar.
 */
class SitusController extends Controller
{
    public function beranda(): View
{
    return view('situs.beranda', [
        'totalBarang' => Barang::count(),
        // Rak beranda ala Netflix: tiap kategori berisi
        // maksimal 10 barang pertama menurut nama.
        'rakKategori' => Kategori::query()
            ->with(['barang' => function ($query) {
                $query->with('merek')->orderBy('nama')->limit(10);
            }])
            ->orderBy('nama')
            ->get()
            ->filter(fn ($kategori) => $kategori->barang->isNotEmpty()),
    ]);
}

    public function daftarHarga(Request $request): View
    {
        $barang = Barang::query()
            ->with(['kategori', 'merek'])
            ->when($request->filled('cari'), function ($query) use ($request) {
                $query->where('nama', 'like', '%' . $request->string('cari') . '%');
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('kategori_id', $request->integer('kategori'));
            })
            ->orderBy('nama')
            ->paginate(24)
            ->withQueryString();

        return view('situs.daftar-harga', [
            'barang' => $barang,
            'kategori' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function paketCctv(): View
    {
        return view('situs.paket-cctv');
    }

    public function kontak(): View
    {
        return view('situs.kontak');
    }
}