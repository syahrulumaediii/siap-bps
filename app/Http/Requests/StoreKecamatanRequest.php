<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;

class StoreKecamatanRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'digits:3', 'unique:kecamatan,kode'],
            'nama' => ['required', 'string', 'max:100', 'unique:kecamatan,nama'],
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
            'kode.digits' => 'Kode kecamatan harus terdiri dari tepat 3 digit angka.',
            'kode.unique' => 'Kode kecamatan sudah digunakan.',
            'nama.unique' => 'Nama kecamatan sudah digunakan.',
        ];
    }

    /**
     * Normalize the district code without converting it to an integer.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('kode')) {
            $this->merge(['kode' => trim((string) $this->input('kode'))]);
        }
    }
}
