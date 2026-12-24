<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Supplier, wakil tabel supplier.
 * Satu supplier punya banyak pembelian dan hutang.
 */
class Supplier extends Model
{
    protected $table = 'supplier';

    protected $fillable = ['nama', 'kontak', 'alamat'];

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'supplier_id');
    }

    public function hutang(): HasMany
    {
        return $this->hasMany(HutangSupplier::class, 'supplier_id');
    }
}