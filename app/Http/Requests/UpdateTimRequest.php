<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateTimRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tim', 'kode')->ignore($this->route('tim')),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'warna' => ['required', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'kepala_tim_id' => ['nullable', 'integer', 'exists:users,id'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'warna.regex' => 'Warna tim harus menggunakan format heksadesimal #RRGGBB.',
        ];
    }

    /**
     * Normalize the hexadecimal color before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('warna')) {
            $this->merge(['warna' => strtoupper((string) $this->input('warna'))]);
        }
    }
}
