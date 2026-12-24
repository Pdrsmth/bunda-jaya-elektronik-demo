<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * HutangResource, bentuk JSON satu hutang supplier.
 * status_tempo dihitung backend dari jatuh tempo,
 * frontend tinggal mewarnai.
 */
class HutangResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pembelian_id' => $this->pembelian_id,
            'pembelian_nomor' => $this->whenLoaded(
                'pembelian', fn () => $this->pembelian->nomor
            ),
            'supplier_id' => $this->supplier_id,
            'supplier_nama' => $this->whenLoaded(
                'supplier', fn () => $this->supplier->nama
            ),
            'total_hutang' => (float) $this->total_hutang,
            'sudah_dibayar' => (float) $this->sudah_dibayar,
            'sisa_hutang' => (float) $this->sisa_hutang,
            'jatuh_tempo' => $this->jatuh_tempo?->toDateString(),
            'status' => $this->status,
            'status_tempo' => $this->statusTempo(),
            'pembayaran' => PembayaranResource::collection(
                $this->whenLoaded('pembayaran')
            ),
        ];
    }

    private function statusTempo(): string
    {
        if ($this->status === 'Lunas') {
            return 'Lunas';
        }

        $hari = now()->startOfDay()
            ->diffInDays($this->jatuh_tempo->startOfDay(), false);

        return match (true) {
            $hari < 0 => 'Terlambat',
            $hari === 0 => 'Jatuh Tempo Hari Ini',
            $hari <= 7 => 'Segera Jatuh Tempo',
            default => 'Belum Jatuh Tempo',
        };
    }
}