<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePengaturanLaporanRequest extends FormRequest
{
    /**
     * Determine whether the administrator may update report settings.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_penandatangan' => ['required', 'string', 'max:150'],
            'jabatan_penandatangan' => ['required', 'string', 'max:150'],
            'tempat_cetak' => ['nullable', 'string', 'max:100'],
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
            'nama_penandatangan.required' => 'Nama penanda tangan wajib diisi.',
            'nama_penandatangan.max' => 'Nama penanda tangan maksimal 150 karakter.',
            'jabatan_penandatangan.required' => 'Jabatan penanda tangan wajib diisi.',
            'jabatan_penandatangan.max' => 'Jabatan penanda tangan maksimal 150 karakter.',
            'tempat_cetak.max' => 'Tempat cetak maksimal 100 karakter.',
        ];
    }

    /**
     * Trim text values before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_penandatangan' => trim((string) $this->input('nama_penandatangan')),
            'jabatan_penandatangan' => trim((string) $this->input('jabatan_penandatangan')),
            'tempat_cetak' => filled($this->input('tempat_cetak'))
                ? trim((string) $this->input('tempat_cetak'))
                : null,
        ]);
    }
}
