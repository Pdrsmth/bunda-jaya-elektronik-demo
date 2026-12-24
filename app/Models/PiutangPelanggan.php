<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model PiutangPelanggan, wakil tabel piutang_pelanggan.
 * Hutang pelanggan ke toko dari penjualan kredit.
 */
class PiutangPelanggan extends Model
{
    protected $table = 'piutang_pelanggan';

    protected $fillable = [
        'transaksi_id', 'pelanggan_nama', 'pelanggan_kontak',
        'total_piutang', 'uang_muka', 'sudah_dibayar',
        'sisa_piutang', 'status',
    ];

    protected function casts(): array
    {
        return [
            'total_piutang' => 'decimal:2',
            'uang_muka' => 'decimal:2',
            'sudah_dibayar' => 'decimal:2',
            'sisa_piutang' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Riwayat cicilan piutang ini.
    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranPiutang::class, 'piutang_id');
    }
}