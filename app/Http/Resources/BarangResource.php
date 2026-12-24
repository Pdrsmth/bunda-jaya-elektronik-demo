<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * BarangResource, bentuk JSON barang ke frontend.
 * Nama kategori dan merek ikut dikirim supaya frontend
 * tidak perlu bertanya dua kali.
 */
class BarangResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'nama' => $this->nama,
            'kategori_id' => $this->kategori_id,
            'kategori' => $this->whenLoaded('kategori', fn () => $this->kategori->nama),
            'merek_id' => $this->merek_id,
            'merek' => $this->whenLoaded('merek', fn () => $this->merek->nama),
            'satuan' => $this->satuan,
            // Harga dikirim sebagai angka, bukan teks,
            // supaya frontend bisa langsung menghitung.
            'harga_beli' => (float) $this->harga_beli,
            'harga_jual' => (float) $this->harga_jual,
            'stok' => $this->stok,
            'stok_minimum' => $this->stok_minimum,
            // Status stok dihitung backend, satu sumber kebenaran.
            'status_stok' => $this->stok <= 0
                ? 'Habis'
                : ($this->stok <= $this->stok_minimum ? 'Menipis' : 'Aman'),
            'deskripsi' => $this->deskripsi,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}