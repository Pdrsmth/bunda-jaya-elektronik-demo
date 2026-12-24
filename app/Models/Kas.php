<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model Kas, wakil tabel kas.
 * Satu baris per tanggal, saldo harian toko.
 * Tidak punya relasi, dia ringkasan harian.
 */
class Kas extends Model
{
    protected $table = 'kas';

    protected $fillable = [
        'tanggal', 'saldo_awal', 'kas_masuk',
        'kas_keluar', 'saldo_akhir',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'saldo_awal' => 'decimal:2',
            'kas_masuk' => 'decimal:2',
            'kas_keluar' => 'decimal:2',
            'saldo_akhir' => 'decimal:2',
        ];
    }
}