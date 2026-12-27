<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenilaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nilai' => ['required', 'array', 'min:1'],
            'nilai.*' => ['nullable', 'numeric', 'min:0'],
            'sumber_data' => ['nullable', 'string', 'max:255'],
            'tanggal_data' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai.required' => 'Daftar nilai kriteria wajib diisi.',
            'nilai.*.numeric' => 'Nilai kriteria harus berupa angka.',
            'nilai.*.min' => 'Nilai kriteria tidak boleh negatif.',
        ];
    }
}
