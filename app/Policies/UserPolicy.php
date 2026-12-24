<?php

namespace App\Policies;

use App\Models\User;

/**
 * UserPolicy, aturan siapa boleh mengutak-atik akun pengguna.
 * Keputusan Pedro 25 Nov 2026: Kelola Pengguna HANYA Admin.
 * Owner dan Kasir ditolak, termasuk kalau nembak API langsung.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $model): bool
    {
        // Admin tidak boleh menghapus akunnya sendiri.
        // Salah klik bisa mengunci semua orang dari sistem.
        return $user->isAdmin() && $user->id !== $model->id;
    }
}