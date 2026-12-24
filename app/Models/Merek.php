<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Merek, wakil tabel merek.
 * Satu merek punya banyak barang.
 */
class Merek extends Model
{
    protected $table = 'merek';

    protected $fillable = ['nama'];

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class, 'merek_id');
    }
}