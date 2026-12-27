<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'kode' => ['required', 'string', 'max:5', Rule::unique('kriteria', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['keuntungan', 'biaya'])],
            'bobot_bawaan' => ['sometimes', 'numeric', 'min:0', 'max:1'],
            'satuan' => ['required', 'string', 'max:20'],
            'nilai_minimum' => ['required', 'numeric', 'min:0'],
            'nilai_maksimum' => ['nullable', 'numeric', 'gte:nilai_minimum'],
            'aktif' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode.required' => 'Kode kriteria wajib diisi.',
            'kode.unique' => 'Kode kriteria sudah digunakan.',
            'nama.required' => 'Nama kriteria wajib diisi.',
            'jenis.in' => 'Jenis kriteria harus keuntungan atau biaya.',
            'satuan.required' => 'Satuan kriteria wajib diisi.',
            'nilai_minimum.min' => 'Nilai minimum tidak boleh negatif.',
            'nilai_maksimum.gte' => 'Nilai maksimum harus lebih besar atau sama dengan nilai minimum.',
        ];
    }
}
