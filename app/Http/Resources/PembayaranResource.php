<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * PembayaranResource, satu baris riwayat pembayaran,
 * untuk hutang maupun piutang.
 */
class PembayaranResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tanggal_bayar' => $this->tanggal_bayar?->toDateString(),
            'jumlah_bayar' => (float) $this->jumlah_bayar,
            'metode_bayar' => $this->metode_bayar,
            'user_nama' => $this->whenLoaded('user', fn () => $this->user->name),
        ];
    }
}