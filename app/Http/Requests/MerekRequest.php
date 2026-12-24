<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * MerekRequest, aturan validasi simpan dan ubah merek.
 */
class MerekRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $merek = $this->route('merek');

        return [
            'nama' => [
                'required', 'string', 'max:100',
                Rule::unique('merek', 'nama')->ignore($merek?->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama merek wajib diisi.',
            'nama.unique' => 'Merek dengan nama itu sudah ada.',
        ];
    }
}