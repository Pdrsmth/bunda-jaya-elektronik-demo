<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * AuthController
 *
 * Login, logout, dan profil user yang sedang login.
 * Token Sanctum yang jadi kunci masuk API:
 * frontend menyimpannya dan mengirimnya di header
 * Authorization tiap request.
 */
class AuthController extends Controller
{
    /**
     * POST /api/login
     * Username dan password benar, token dikembalikan.
     * Salah lima kali dari alamat yang sama, dikunci semenit.
     * Ini pengganti tabel login_attempts lama, bawaan Laravel.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $kunci = 'login:' . $request->input('username') . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages([
                'username' => ['Terlalu banyak percobaan login. Coba lagi semenit lagi.'],
            ]);
        }

        $user = User::where('username', $request->input('username'))->first();

        // Pesan error sengaja sama untuk username tidak ada
        // dan password salah, supaya penyerang tidak bisa
        // menebak username mana yang terdaftar.
        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($kunci, 60);

            throw ValidationException::withMessages([
                'username' => ['Username atau password salah.'],
            ]);
        }

        // Akun nonaktif tidak boleh masuk, walau password benar.
        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'username' => ['Akun ini dinonaktifkan. Hubungi Admin.'],
            ]);
        }

        RateLimiter::clear($kunci);

        return response()->json([
            'token' => $user->createToken('frontend')->plainTextToken,
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'nama' => $user->name,
                'role' => $user->role,
            ],
        ]);
    }

    /**
     * POST /api/logout
     * Token yang sedang dipakai dimatikan.
     * Token lain milik user yang sama tidak ikut mati.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout.',
        ]);
    }

    /**
     * GET /api/me
     * Profil user pemilik token, dipakai frontend
     * buat tahu siapa yang login dan role-nya apa.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'id' => $user->id,
            'username' => $user->username,
            'nama' => $user->name,
            'role' => $user->role,
        ]);
    }
}