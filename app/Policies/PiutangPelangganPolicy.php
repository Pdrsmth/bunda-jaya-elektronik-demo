<?php

namespace App\Policies;

use App\Models\PiutangPelanggan;
use App\Models\User;

/**
 * PiutangPelangganPolicy, piutang pelanggan hanya
 * Admin dan Owner. Kasir tidak mengurus tagihan.
 */
class PiutangPelangganPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isKasir();
    }

    public function view(User $user, PiutangPelanggan $piutang): bool
    {
        return ! $user->isKasir();
    }

    public function bayar(User $user, PiutangPelanggan $piutang): bool
    {
        return ! $user->isKasir();
    }
}