<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


/**
 * Model Barang, wakil tabel barang.
 * Tiap barang milik satu kategori dan satu merek.
 */
class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'merek_id', 'satuan',
        'harga_beli', 'harga_jual', 'stok', 'stok_minimum',
        'deskripsi',
        'foto',
    ];

    // Tipe data kolom saat dibaca ke PHP.
    // Harga tetap string decimal dari database supaya
    // tidak ada pembulatan diam-diam khas float.
    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
        ];
    }

    /**
     * Kategori barang ini.
     * belongsTo artinya kolom kategori_id ada di tabel barang.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function merek(): BelongsTo
    {
        return $this->belongsTo(Merek::class, 'merek_id');
    }

// Riwayat pembelian barang ini.
    public function pembelianDetail(): HasMany
    {
        return $this->hasMany(PembelianDetail::class, 'barang_id');
    }

    // Riwayat penjualan barang ini.
    public function transaksiDetail(): HasMany
    {
        return $this->hasMany(TransaksiDetail::class, 'barang_id');
    }
}