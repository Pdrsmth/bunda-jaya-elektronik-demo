<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model TransaksiDetail, wakil tabel transaksi_detail.
 * Satu baris barang dalam satu struk.
 * Harga jual dan beli snapshot saat transaksi,
 * dasar hitung laba.
 */
class TransaksiDetail extends Model
{
    protected $table = 'transaksi_detail';

    const UPDATED_AT = null;

    protected $fillable = [
        'transaksi_id', 'barang_id', 'jumlah',
        'harga_jual', 'harga_beli', 'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_jual' => 'decimal:2',
            'harga_beli' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}