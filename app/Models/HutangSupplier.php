<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model HutangSupplier, wakil tabel hutang_supplier.
 * Hutang toko ke supplier dari pembelian kredit.
 */
class HutangSupplier extends Model
{
    protected $table = 'hutang_supplier';

    protected $fillable = [
        'pembelian_id', 'supplier_id', 'total_hutang',
        'sudah_dibayar', 'sisa_hutang', 'jatuh_tempo', 'status',
    ];

    protected function casts(): array
    {
        return [
            'total_hutang' => 'decimal:2',
            'sudah_dibayar' => 'decimal:2',
            'sisa_hutang' => 'decimal:2',
            'jatuh_tempo' => 'date',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    // Riwayat cicilan hutang ini.
    public function pembayaran(): HasMany
    {
        return $this->hasMany(PembayaranHutang::class, 'hutang_id');
    }
}