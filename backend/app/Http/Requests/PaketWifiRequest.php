<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaketWifiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'provider_id' => ['required', 'integer', 'exists:provider,id'],
            'kode' => ['required', 'string', 'max:10', Rule::unique('paket_wifi', 'kode')->ignore($id)],
            'nama_paket' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'aktif' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'provider_id.required' => 'Provider wajib dipilih.',
            'provider_id.exists' => 'Provider tidak ditemukan.',
            'kode.required' => 'Kode paket wajib diisi.',
            'kode.unique' => 'Kode paket sudah digunakan.',
            'nama_paket.required' => 'Nama paket wajib diisi.',
        ];
    }
}
