<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * PembelianResource, bentuk JSON satu pembelian.
 */
class PembelianResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor' => $this->nomor,
            'tanggal' => $this->tanggal?->toDateString(),
            'supplier_id' => $this->supplier_id,
            'supplier_nama' => $this->whenLoaded('supplier', fn () => $this->supplier->nama),
            'total' => (float) $this->total,
            'status_bayar' => $this->status_bayar,
            'metode_bayar' => $this->metode_bayar,
            'jatuh_tempo' => $this->jatuh_tempo?->toDateString(),
            'user_id' => $this->user_id,
            'user_nama' => $this->whenLoaded('user', fn () => $this->user->name),
            'items' => PembelianDetailResource::collection(
                $this->whenLoaded('detail')
            ),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}