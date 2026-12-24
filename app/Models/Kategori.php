<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Kategori, wakil tabel kategori.
 * Satu kategori punya banyak barang.
 */
class Kategori extends Model
{
    // Nama tabel disebut eksplisit karena Laravel menebak
    // nama tabel bahasa Inggris jamak, bukan kategori.
    protected $table = 'kategori';

    // Kolom yang boleh diisi massal dari request.
    // Ini pagar keamanan: kolom di luar daftar ini
    // tidak bisa diselundupkan lewat form.
    protected $fillable = ['nama', 'deskripsi'];

    /**
     * Barang-barang di kategori ini.
     * Dipakai misalnya $kategori->barang.
     */
    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'kategori_id');
    }
}