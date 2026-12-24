<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * TransaksiRequest, aturan validasi checkout POS.
 * Harga tidak dikirim frontend, server yang mengambil
 * dari tabel barang. Frontend cuma bilang barang apa,
 * berapa biji, bayar pakai apa.
 */
class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'metode_bayar' => [
                'required',
                Rule::in(['Tunai', 'Transfer', 'QRIS', 'Kredit']),
            ],
            'jumlah_bayar' => ['nullable', 'numeric', 'min:0'],
            'diskon_tipe' => ['nullable', Rule::in(['Nominal', 'Persen'])],
            'diskon_nilai' => ['nullable', 'numeric', 'min:0'],
            'pelanggan_nama' => [
                'required_if:metode_bayar,Kredit', 'nullable',
                'string', 'max:100',
            ],
            'pelanggan_kontak' => [
                'required_if:metode_bayar,Kredit', 'nullable',
                'string', 'max:50',
            ],
            'uang_muka' => ['nullable', 'numeric', 'min:0'],
            'dp_metode_bayar' => [
                'nullable', Rule::in(['Tunai', 'Transfer', 'QRIS']),
            ],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang tidak boleh kosong.',
            'items.*.barang_id.exists' => 'Ada barang yang tidak ditemukan.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',
            'metode_bayar.required' => 'Metode pembayaran harus dipilih.',
            'pelanggan_nama.required_if' => 'Nama pelanggan wajib diisi untuk transaksi kredit.',
            'pelanggan_kontak.required_if' => 'No. HP pelanggan wajib diisi untuk transaksi kredit.',
        ];
    }
}