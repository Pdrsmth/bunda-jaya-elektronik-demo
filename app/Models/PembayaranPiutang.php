<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model PembayaranPiutang, wakil tabel pembayaran_piutang.
 * Satu baris cicilan piutang pelanggan.
 */
class PembayaranPiutang extends Model
{
    protected $table = 'pembayaran_piutang';

    const UPDATED_AT = null;

    protected $fillable = [
        'piutang_id', 'tanggal_bayar', 'jumlah_bayar',
        'metode_bayar', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'date',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function piutang(): BelongsTo
    {
        return $this->belongsTo(PiutangPelanggan::class, 'piutang_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}