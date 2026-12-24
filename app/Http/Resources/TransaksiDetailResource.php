<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * TransaksiDetailResource, satu baris barang terjual.
 * Harga jual dan harga beli snapshot saat transaksi,
 * supaya laporan laba lama tidak berubah kalau
 * harga barang diubah belakangan.
 */
class TransaksiDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'barang_id' => $this->barang_id,
            'barang_kode' => $this->whenLoaded('barang', fn () => $this->barang->kode),
            'barang_nama' => $this->whenLoaded('barang', fn () => $this->barang->nama),
            'jumlah' => $this->jumlah,
            'harga_jual' => (float) $this->harga_jual,
            'subtotal' => (float) $this->subtotal,
        ];
    }
}