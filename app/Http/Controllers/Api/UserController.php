<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

/**
 * UserController, CRUD akun pengguna.
 * Semua pintu dijaga UserPolicy: hanya Admin yang lewat.
 */
class UserController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', User::class);

        return UserResource::collection(
            User::orderBy('username')->get()
        );
    }

    public function store(UserRequest $request): JsonResponse
    {
        Gate::authorize('create', User::class);

        $data = $request->validated();
        $data['name'] = $data['nama'];
        unset($data['nama']);
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    public function show(User $pengguna): UserResource
    {
        Gate::authorize('view', $pengguna);

        return new UserResource($pengguna);
    }

    public function update(UserRequest $request, User $pengguna): UserResource
    {
        Gate::authorize('update', $pengguna);

        $data = $request->validated();
        $data['name'] = $data['nama'];
        unset($data['nama']);

        // Password kosong artinya tidak diganti.
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        // Admin tidak boleh menurunkan role atau menonaktifkan
        // akunnya sendiri, bisa terkunci dari sistem.
        if ($request->user()->id === $pengguna->id) {
            $data['role'] = $pengguna->role;
            $data['is_active'] = true;
        }

        $pengguna->update($data);

        return new UserResource($pengguna);
    }

    public function destroy(User $pengguna): Response|JsonResponse
    {
        Gate::authorize('delete', $pengguna);

        // Akun yang sudah punya riwayat transaksi atau pembelian
        // tidak dihapus, cukup dinonaktifkan. Riwayat toko
        // tidak boleh kehilangan nama pelakunya.
        $punyaRiwayat = $pengguna->transaksi()->exists()
            || $pengguna->pembelian()->exists();

        if ($punyaRiwayat) {
            return response()->json([
                'message' => 'Pengguna ini punya riwayat transaksi, nonaktifkan saja, jangan dihapus.',
            ], 422);
        }

        $pengguna->delete();

        return response()->noContent();
    }
}