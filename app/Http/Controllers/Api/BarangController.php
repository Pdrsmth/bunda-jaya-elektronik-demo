<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BarangRequest;
use App\Http\Resources\BarangResource;
use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * BarangController, semua urusan barang lewat API.
 * Dipakai halaman Barang, Daftar Harga, dan POS.
 */
class BarangController extends Controller
{
    /**
     * GET /api/barang
     * Parameter opsional:
     *   cari     kata kunci nama atau kode barang
     *   kategori id kategori
     *   merek    id merek
     *   menipis  1 untuk stok di bawah minimum saja
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Barang::with(['kategori', 'merek'])->orderBy('nama');

        if ($request->filled('cari')) {
            $kata = $request->input('cari');
            $query->where(function ($q) use ($kata) {
                $q->where('nama', 'like', "%{$kata}%")
                    ->orWhere('kode', 'like', "%{$kata}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->input('kategori'));
        }

        if ($request->filled('merek')) {
            $query->where('merek_id', $request->input('merek'));
        }

        if ($request->boolean('menipis')) {
            // whereColumn membandingkan dua kolom,
            // stok lawan stok_minimum.
            $query->whereColumn('stok', '<=', 'stok_minimum');
        }

        return BarangResource::collection($query->get());
    }

    public function store(BarangRequest $request): JsonResponse
    {
        $barang = Barang::create($request->validated());
        $barang->load(['kategori', 'merek']);

        return (new BarangResource($barang))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Barang $barang): BarangResource
    {
        $barang->load(['kategori', 'merek']);

        return new BarangResource($barang);
    }

    public function update(BarangRequest $request, Barang $barang): BarangResource
    {
        $barang->update($request->validated());
        $barang->load(['kategori', 'merek']);

        return new BarangResource($barang);
    }

    public function destroy(Barang $barang): JsonResponse
    {
        // Barang yang pernah dibeli atau dijual tidak boleh hilang,
        // riwayat transaksinya harus tetap bisa ditelusur.
        $pernahTransaksi = $barang->pembelianDetail()->exists()
            || $barang->transaksiDetail()->exists();

        if ($pernahTransaksi) {
            return response()->json([
                'message' => 'Barang punya riwayat transaksi, tidak bisa dihapus.',
            ], 422);
        }

        $barang->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.',
        ]);
    }
}