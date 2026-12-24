<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model PembelianDetail, wakil tabel pembelian_detail.
 * Satu baris rincian barang dalam satu pembelian.
 * Catatan sejarah, tidak pernah diubah setelah dibuat,
 * makanya tidak ada updated_at.
 */
class PembelianDetail extends Model
{
    protected $table = 'pembelian_detail';

    // Matikan updated_at, tabel ini cuma punya created_at.
    const UPDATED_AT = null;

    protected $fillable = [
        'pembelian_id', 'barang_id', 'jumlah',
        'harga_beli', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_beli' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}