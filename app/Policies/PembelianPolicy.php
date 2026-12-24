<?php

namespace App\Policies;

use App\Models\Pembelian;
use App\Models\User;

/**
 * PembelianPolicy, siapa boleh mengurus pembelian.
 * Aturan lama dipertahankan: Admin dan Owner boleh,
 * Kasir tidak. Harga beli dari supplier bukan urusan kasir.
 */
class PembelianPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isKasir();
    }

    public function view(User $user, Pembelian $pembelian): bool
    {
        return ! $user->isKasir();
    }

    public function create(User $user): bool
    {
        return ! $user->isKasir();
    }
}