<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model PembayaranHutang, wakil tabel pembayaran_hutang.
 * Satu baris cicilan hutang supplier.
 */
class PembayaranHutang extends Model
{
    protected $table = 'pembayaran_hutang';

    const UPDATED_AT = null;

    protected $fillable = [
        'hutang_id', 'tanggal_bayar', 'jumlah_bayar',
        'metode_bayar', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function hutang(): BelongsTo
    {
        return $this->belongsTo(HutangSupplier::class, 'hutang_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}