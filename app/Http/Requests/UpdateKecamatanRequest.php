<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateKecamatanRequest extends AdminFormRequest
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
                'digits:3',
                Rule::unique('kecamatan', 'kode')->ignore($this->route('kecamatan')),
            ],
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kecamatan', 'nama')->ignore($this->route('kecamatan')),
            ],
            'nilai_transport' => ['nullable', 'numeric', 'min:0'],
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
            'nilai_transport.numeric' => 'Nilai transport harus berupa angka valid.',
            'nilai_transport.min' => 'Nilai transport tidak boleh bernilai negatif.',
        ];
    }

    /**
     * Normalize the district code and transport rate input.
     */
    protected function prepareForValidation(): void
    {
        $merge = [];

        if ($this->has('kode')) {
            $merge['kode'] = trim((string) $this->input('kode'));
        }

        if ($this->has('nilai_transport')) {
            $raw = preg_replace('/[^0-9]/', '', (string) $this->input('nilai_transport'));
            $merge['nilai_transport'] = $raw !== '' ? (float) $raw : 0;
        }

        if (! empty($merge)) {
            $this->merge($merge);
        }
    }
}
