<?php

namespace App\Policies;

use App\Models\HutangSupplier;
use App\Models\User;

/**
 * HutangSupplierPolicy, hutang ke supplier hanya
 * Admin dan Owner. Kasir tidak perlu tahu toko
 * berhutang berapa ke siapa.
 */
class HutangSupplierPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isKasir();
    }

    public function view(User $user, HutangSupplier $hutang): bool
    {
        return ! $user->isKasir();
    }

    public function bayar(User $user, HutangSupplier $hutang): bool
    {
        return ! $user->isKasir();
    }
}