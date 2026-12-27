<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('provider', 'nama')->ignore($id)],
            'deskripsi' => ['nullable', 'string'],
            'situs_web' => ['nullable', 'url', 'max:255'],
            'nomor_kontak' => ['nullable', 'string', 'max:30'],
            'aktif' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama provider wajib diisi.',
            'nama.unique' => 'Nama provider sudah terdaftar.',
            'situs_web.url' => 'Format situs web harus berupa URL yang sah.',
        ];
    }
}
