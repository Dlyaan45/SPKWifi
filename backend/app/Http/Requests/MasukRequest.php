<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'surel' => ['required', 'email'],
            'kata_sandi' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'surel.required' => 'Surel wajib diisi.',
            'surel.email' => 'Format surel tidak valid.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ];
    }
}
