<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Model Transaksi, wakil tabel transaksi.
 * Header struk penjualan kasir.
 */
class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'nomor', 'tanggal', 'kasir_id', 'subtotal',
        'diskon_tipe', 'diskon_nilai', 'diskon_amount',
        'total', 'metode_bayar', 'jumlah_bayar',
        'kembalian', 'idempotency_key',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'subtotal' => 'decimal:2',
            'diskon_nilai' => 'decimal:2',
            'diskon_amount' => 'decimal:2',
            'total' => 'decimal:2',
            'jumlah_bayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    // Kasir yang melayani transaksi ini.
    public function kasir(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }

    // Piutang yang lahir dari transaksi ini, kalau kredit.
    public function piutang(): HasOne
    {
        return $this->hasOne(PiutangPelanggan::class, 'transaksi_id');
    }
}