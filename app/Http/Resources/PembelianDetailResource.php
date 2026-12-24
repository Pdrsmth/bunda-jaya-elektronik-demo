<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * PembelianDetailResource, satu baris barang dalam pembelian.
 * Harga beli di sini snapshot saat transaksi terjadi,
 * tidak ikut berubah kalau harga barang diubah belakangan.
 */
class PembelianDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'barang_id' => $this->barang_id,
            'barang_kode' => $this->whenLoaded('barang', fn () => $this->barang->kode),
            'barang_nama' => $this->whenLoaded('barang', fn () => $this->barang->nama),
            'jumlah' => $this->jumlah,
            'harga_beli' => (float) $this->harga_beli,
            'subtotal' => (float) $this->subtotal,
        ];
    }
}