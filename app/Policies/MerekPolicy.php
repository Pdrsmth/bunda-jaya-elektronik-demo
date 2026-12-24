<?php

namespace App\Policies;

use App\Models\Merek;
use App\Models\User;

/**
 * Aturan akses merek di panel.
 * Merek yang masih dipakai barang tidak boleh dihapus.
 */
class MerekPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Merek $merek): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Merek $merek): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Merek $merek): bool
    {
        return $user->is_active && ! $merek->barang()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}