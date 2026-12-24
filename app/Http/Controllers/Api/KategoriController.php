<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriRequest;
use App\Http\Resources\KategoriResource;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * KategoriController
 *
 * Semua urusan kategori lewat API: daftar, tambah,
 * lihat satu, ubah, hapus. Validasi dijaga
 * KategoriRequest, bentuk JSON dijaga KategoriResource,
 * controller ini cuma mengatur alurnya.
 */
class KategoriController extends Controller
{
    // GET /api/kategori, daftar semua kategori urut nama.
    public function index(): AnonymousResourceCollection
    {
        return KategoriResource::collection(
            Kategori::orderBy('nama')->get()
        );
    }

    // POST /api/kategori, tambah kategori baru.
    // Status 201 artinya data baru berhasil dibuat.
    public function store(KategoriRequest $request): JsonResponse
    {
        $kategori = Kategori::create($request->validated());

        return (new KategoriResource($kategori))
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/kategori/{id}, lihat satu kategori.
    // Laravel otomatis mencari id-nya, tidak ketemu
    // langsung dijawab 404 tanpa kita tulis.
    public function show(Kategori $kategori): KategoriResource
    {
        return new KategoriResource($kategori);
    }

    // PUT /api/kategori/{id}, ubah kategori.
    public function update(KategoriRequest $request, Kategori $kategori): KategoriResource
    {
        $kategori->update($request->validated());

        return new KategoriResource($kategori);
    }

    // DELETE /api/kategori/{id}, hapus kategori.
    // Kategori yang masih dipakai barang ditolak database
    // lewat foreign key restrict yang kita pasang Fase 1.
    public function destroy(Kategori $kategori): JsonResponse
    {
        if ($kategori->barang()->exists()) {
            return response()->json([
                'message' => 'Kategori masih dipakai barang, tidak bisa dihapus.',
            ], 422);
        }

        $kategori->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus.',
        ]);
    }
}