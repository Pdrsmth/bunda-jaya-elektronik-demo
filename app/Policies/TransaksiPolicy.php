<?php

namespace App\Policies;

use App\Models\Transaksi;
use App\Models\User;

/**
 * Aturan akses penjualan di panel.
 * Semua akun aktif boleh melihat dan membuat penjualan,
 * termasuk Kasir. Riwayat penjualan tidak bisa diedit
 * atau dihapus dari panel.
 */
class TransaksiPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Transaksi $transaksi): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Transaksi $transaksi): bool
    {
        return false;
    }

    public function delete(User $user, Transaksi $transaksi): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}