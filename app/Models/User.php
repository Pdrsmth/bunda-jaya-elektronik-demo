<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

// Kolom yang boleh diisi massal.
// username, role, dan is_active kolom khas toko,
// ditambahkan lewat migration Fase 1.
#[Fillable(['username', 'name', 'email', 'password', 'role', 'is_active'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser{
    /** @use HasFactory<UserFactory> */
// HasApiTokens memberi user kemampuan punya token login API.
use HasApiTokens, HasFactory, Notifiable;
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
{
    return [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        // is_active dibaca sebagai true/false,
        // bukan angka 1/0 mentah dari database.
        'is_active' => 'boolean',
    ];
}
// Transaksi penjualan yang dilayani user ini sebagai kasir.
public function transaksi(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Transaksi::class, 'kasir_id');
}

// Pembelian yang dicatat user ini.
public function pembelian(): \Illuminate\Database\Eloquent\Relations\HasMany
{
    return $this->hasMany(Pembelian::class, 'user_id');
}
/**
 * Cek role user. Dipakai policy dan controller
 * supaya aturan role terbaca jelas di kode,
 * bukan perbandingan string berserakan.
 */

public function isOwner(): bool
{
    return $this->role === 'Owner';
}

public function isAdmin(): bool
{
    return $this->role === 'Admin';
}

public function isKasir(): bool
{
    return $this->role === 'Kasir';
}
/**
 * Gerbang masuk panel: hanya akun aktif yang boleh masuk,
 * role apa pun. Batasan per halaman diatur Policy masing-masing.
 * Tanpa method ini, Filament menolak semua orang di production.
 */
public function canAccessPanel(Panel $panel): bool
{
    return $this->is_active;
}
}
