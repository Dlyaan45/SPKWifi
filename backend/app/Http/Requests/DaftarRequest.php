<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DaftarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'surel' => ['required', 'email', 'max:150', 'unique:pengguna,surel'],
            'kata_sandi' => ['required', 'string', 'min:8'],
            'nama_usaha' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi.',
            'surel.required' => 'Surel wajib diisi.',
            'surel.email' => 'Format surel tidak valid.',
            'surel.unique' => 'Surel sudah terdaftar.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal 8 karakter.',
        ];
    }
}
