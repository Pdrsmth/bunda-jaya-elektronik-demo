<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * KategoriRequest
 *
 * Aturan validasi simpan dan ubah kategori.
 * Satu file dipakai dua-duanya karena aturannya sama.
 */
class KategoriRequest extends FormRequest
{
    // Otorisasi role diatur terpisah di Fase 4.
    // Untuk sekarang semua request lolos ke validasi.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Saat mengubah kategori, nama uniknya harus
        // mengabaikan baris kategori itu sendiri.
        // Tanpa ini, simpan tanpa ganti nama pun ditolak
        // karena namanya dianggap sudah dipakai, oleh dirinya.
        $kategori = $this->route('kategori');

        return [
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('kategori', 'nama')->ignore($kategori?->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    // Pesan error bahasa Indonesia, yang baca orang toko,
    // bukan programmer.
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Kategori dengan nama itu sudah ada.',
            'nama.max' => 'Nama kategori maksimal 100 karakter.',
        ];
    }
}