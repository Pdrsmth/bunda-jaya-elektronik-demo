<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;

/**
 * Aturan akses supplier di panel.
 * Supplier yang punya riwayat pembelian tidak boleh dihapus,
 * riwayat hutangnya harus tetap bisa ditelusuri.
 */
class SupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Supplier $supplier): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Supplier $supplier): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->is_active && ! $supplier->pembelian()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}