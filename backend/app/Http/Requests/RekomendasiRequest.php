<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RekomendasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'judul' => ['nullable', 'string', 'max:150'],
            'bobot' => ['required', 'array', 'min:2'],
            'bobot.*' => ['required', 'numeric', 'min:0', 'max:100'],
            'anggaran_maksimum' => ['nullable', 'numeric', 'min:0'],
            'kecepatan_minimum' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'bobot.required' => 'Bobot kriteria wajib diisi.',
            'bobot.min' => 'Minimal diperlukan 2 kriteria untuk perhitungan.',
            'bobot.*.numeric' => 'Bobot harus berupa angka.',
            'bobot.*.min' => 'Bobot tidak boleh negatif.',
            'bobot.*.max' => 'Bobot per kriteria maksimal 100%.',
            'anggaran_maksimum.min' => 'Anggaran maksimum tidak boleh negatif.',
            'kecepatan_minimum.min' => 'Kecepatan minimum tidak boleh negatif.',
        ];
    }
}
