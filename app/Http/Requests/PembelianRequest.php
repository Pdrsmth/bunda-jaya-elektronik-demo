<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PembelianRequest, aturan validasi form pembelian.
 * Lunas wajib ada metode bayar. Hutang wajib ada jatuh tempo,
 * dan jatuh tempo tidak boleh sebelum tanggal pembelian.
 */
class PembelianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:supplier,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'status_bayar' => ['required', Rule::in(['Lunas', 'Hutang'])],
            'metode_bayar' => [
                'required_if:status_bayar,Lunas', 'nullable',
                Rule::in(['Tunai', 'Transfer', 'QRIS']),
            ],
            'jatuh_tempo' => [
                'required_if:status_bayar,Hutang', 'nullable',
                'date', 'after_or_equal:tanggal',
            ],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'exists:barang,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.harga_beli' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'supplier_id.exists' => 'Supplier tidak ditemukan.',
            'tanggal.required' => 'Tanggal pembelian wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal pembelian tidak boleh melebihi hari ini.',
            'metode_bayar.required_if' => 'Metode bayar wajib dipilih untuk pembelian lunas.',
            'jatuh_tempo.required_if' => 'Jatuh tempo wajib diisi untuk pembelian hutang.',
            'jatuh_tempo.after_or_equal' => 'Jatuh tempo tidak boleh lebih awal dari tanggal pembelian.',
            'items.required' => 'Item pembelian tidak boleh kosong.',
            'items.*.barang_id.exists' => 'Ada barang yang tidak ditemukan.',
            'items.*.jumlah.min' => 'Jumlah beli minimal 1.',
            'items.*.harga_beli.min' => 'Harga beli tidak boleh negatif.',
        ];
    }
}