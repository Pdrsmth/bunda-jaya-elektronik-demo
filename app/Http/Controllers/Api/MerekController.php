<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MerekRequest;
use App\Http\Resources\MerekResource;
use App\Models\Merek;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * MerekController, semua urusan merek lewat API.
 */
class MerekController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return MerekResource::collection(
            Merek::orderBy('nama')->get()
        );
    }

    public function store(MerekRequest $request): JsonResponse
    {
        $merek = Merek::create($request->validated());

        return (new MerekResource($merek))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Merek $merek): MerekResource
    {
        return new MerekResource($merek);
    }

    public function update(MerekRequest $request, Merek $merek): MerekResource
    {
        $merek->update($request->validated());

        return new MerekResource($merek);
    }

    public function destroy(Merek $merek): JsonResponse
    {
        // Merek yang masih dipakai barang tidak boleh hilang.
        if ($merek->barang()->exists()) {
            return response()->json([
                'message' => 'Merek masih dipakai barang, tidak bisa dihapus.',
            ], 422);
        }

        $merek->delete();

        return response()->json([
            'message' => 'Merek berhasil dihapus.',
        ]);
    }
}