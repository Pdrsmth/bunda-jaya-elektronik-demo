<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * UserRequest, aturan validasi form kelola pengguna.
 * Password wajib saat bikin akun baru, boleh kosong saat
 * mengubah akun lama, artinya password lama tetap dipakai.
 */
class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('pengguna')?->id;

        return [
            'username' => [
                'required', 'string', 'max:50',
                Rule::unique('users', 'username')->ignore($id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'nullable', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($id),
            ],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['Owner', 'Admin', 'Kasir'])],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username itu sudah dipakai.',
            'nama.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email itu sudah dipakai akun lain.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.in' => 'Role harus Owner, Admin, atau Kasir.',
        ];
    }
}