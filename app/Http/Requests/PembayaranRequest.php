<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * PembayaranRequest, aturan validasi bayar cicilan.
 * Dipakai pembayaran hutang dan piutang, bentuknya sama.
 * Tanggal bayar boleh kosong, artinya hari ini.
 */
class PembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode_bayar' => [
                'required', Rule::in(['Tunai', 'Transfer', 'QRIS']),
            ],
            'tanggal_bayar' => [
                'nullable', 'date', 'before_or_equal:today',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_bayar.required' => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min' => 'Jumlah bayar minimal Rp 1.',
            'metode_bayar.required' => 'Metode bayar wajib dipilih.',
            'tanggal_bayar.before_or_equal' => 'Tanggal bayar tidak boleh melebihi hari ini.',
        ];
    }
}