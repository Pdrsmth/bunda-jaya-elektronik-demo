<?php

namespace App\Policies;

use App\Models\Kategori;
use App\Models\User;

/**
 * Aturan akses kategori di panel.
 *
 * Semua akun aktif boleh melihat dan mengelola kategori.
 * Kategori yang masih dipakai barang tidak boleh dihapus,
 * sama seperti aturan API Fase 3, supaya data barang tidak yatim.
 */
class KategoriPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Kategori $kategori): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Kategori $kategori): bool
    {
        return $user->is_active;
    }

    public function delete(User $user, Kategori $kategori): bool
    {
        return $user->is_active && ! $kategori->barang()->exists();
    }

    public function deleteAny(User $user): bool
    {
        // Hapus massal dimatikan, hapus satu-satu supaya aturan
        // kategori terpakai selalu terperiksa.
        return false;
    }
}