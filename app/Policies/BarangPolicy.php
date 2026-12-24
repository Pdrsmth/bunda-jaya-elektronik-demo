<?php

namespace App\Policies;

use App\Models\Barang;
use App\Models\User;

/**
 * Aturan akses barang di panel.
 * Barang yang punya riwayat pembelian atau penjualan
 * tidak boleh dihapus, riwayat transaksinya harus utuh.
 */
class BarangPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Barang $barang): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Barang $barang): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Barang $barang): bool
    {
        return $user->is_active
            && ! $barang->pembelianDetail()->exists()
            && ! $barang->transaksiDetail()->exists();
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}