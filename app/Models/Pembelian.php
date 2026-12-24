<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Pembelian, wakil tabel pembelian.
 * Header barang masuk dari supplier.
 */
class Pembelian extends Model
{
    protected $table = 'pembelian';

    protected $fillable = [
        'nomor', 'tanggal', 'supplier_id', 'total',
        'status_bayar', 'metode_bayar', 'jatuh_tempo',
        'user_id', 'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jatuh_tempo' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Admin yang menginput pembelian ini.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PembelianDetail::class, 'pembelian_id');
    }

    // Hutang yang lahir dari pembelian ini, kalau statusnya Hutang.
    // hasOne karena satu pembelian tepat satu record hutang.
    public function hutang(): HasOne
    {
        return $this->hasOne(HutangSupplier::class, 'pembelian_id');
    }
}