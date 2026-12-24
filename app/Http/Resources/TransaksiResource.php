<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * TransaksiResource, bentuk JSON satu transaksi penjualan.
 * sisa_piutang dan pelanggan_nama ikut keluar untuk
 * transaksi kredit, dipakai struk dan histori.
 */
class TransaksiResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomor' => $this->nomor,
            'tanggal' => $this->tanggal?->toDateTimeString(),
            'kasir_id' => $this->kasir_id,
            'kasir_nama' => $this->whenLoaded('kasir', fn () => $this->kasir->name),
            'subtotal' => (float) $this->subtotal,
            'diskon_tipe' => $this->diskon_tipe,
            'diskon_nilai' => (float) $this->diskon_nilai,
            'diskon_amount' => (float) $this->diskon_amount,
            'total' => (float) $this->total,
            'metode_bayar' => $this->metode_bayar,
            'jumlah_bayar' => (float) $this->jumlah_bayar,
            'kembalian' => (float) $this->kembalian,
            'pelanggan_nama' => $this->whenLoaded(
                'piutang', fn () => $this->piutang?->pelanggan_nama
            ),
            'sisa_piutang' => $this->whenLoaded(
                'piutang', fn () => (float) ($this->piutang?->sisa_piutang ?? 0)
            ),
            'items' => TransaksiDetailResource::collection(
                $this->whenLoaded('detail')
            ),
        ];
    }
}