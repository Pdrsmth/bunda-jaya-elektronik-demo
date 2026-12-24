<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * BarangRequest, aturan validasi simpan dan ubah barang.
 * Kategori dan merek wajib ada beneran di database,
 * bukan sekadar angka asal.
 */
class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $barang = $this->route('barang');

        return [
            'kode' => [
                'required', 'string', 'max:20',
                Rule::unique('barang', 'kode')->ignore($barang?->id),
            ],
            'nama' => ['required', 'string', 'max:200'],
            // exists memastikan id-nya menunjuk data yang nyata.
            'kategori_id' => ['required', 'integer', 'exists:kategori,id'],
            'merek_id' => ['required', 'integer', 'exists:merek,id'],
            'satuan' => ['nullable', 'string', 'max:20'],
            // Harga dan stok tidak boleh negatif.
            // Stok awal boleh diisi saat barang pertama dibuat.
            'harga_beli' => ['nullable', 'numeric', 'min:0'],
            'harga_jual' => ['nullable', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'stok_minimum' => ['nullable', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode barang wajib diisi.',
            'kode.unique' => 'Kode barang itu sudah dipakai.',
            'nama.required' => 'Nama barang wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak ada.',
            'merek_id.required' => 'Merek wajib dipilih.',
            'merek_id.exists' => 'Merek yang dipilih tidak ada.',
        ];
    }
}