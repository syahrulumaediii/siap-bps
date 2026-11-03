<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class StoreKegiatanRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kode' => ['nullable', 'string', 'max:20'],
            'nama' => ['required', 'string', 'max:255'],
            'tim_id' => ['required', 'integer', 'exists:tim,id'],
            'ketua_tim_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->where('role', Role::Pegawai->value)
                        ->whereNull('deleted_at')
                ),
            ],
            'tahun' => ['required', 'integer', 'between:2020,2100'],
            'periode_mulai' => ['nullable', 'date'],
            'periode_selesai' => ['nullable', 'date', 'after_or_equal:periode_mulai'],
            'jadwal_teks' => ['nullable', 'string', 'max:255'],
            'warna' => ['required', 'string', 'max:7', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'is_active' => ['sometimes', 'boolean'],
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
            'warna.regex' => 'Warna kegiatan harus menggunakan format heksadesimal #RRGGBB.',
            'periode_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'tim_id.exists' => 'Tim yang dipilih tidak valid.',
            'ketua_tim_id.exists' => 'Ketua tim yang dipilih tidak valid.',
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
