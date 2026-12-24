<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * PiutangResource, bentuk JSON satu piutang pelanggan.
 */
class PiutangResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'transaksi_id' => $this->transaksi_id,
            'transaksi_nomor' => $this->whenLoaded(
                'transaksi', fn () => $this->transaksi->nomor
            ),
            'pelanggan_nama' => $this->pelanggan_nama,
            'pelanggan_kontak' => $this->pelanggan_kontak,
            'total_piutang' => (float) $this->total_piutang,
            'uang_muka' => (float) $this->uang_muka,
            'sudah_dibayar' => (float) $this->sudah_dibayar,
            'sisa_piutang' => (float) $this->sisa_piutang,
            'status' => $this->status,
            'pembayaran' => PembayaranResource::collection(
                $this->whenLoaded('pembayaran')
            ),
        ];
    }
}