<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RekapFilterRequest extends FormRequest
{
    /**
     * Determine whether the administrator may use recap filters.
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
            'tahun' => ['nullable', 'integer', 'between:2020,2100'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tim_id' => ['nullable', 'integer', 'exists:tim,id'],
            'pegawai_id' => ['nullable', 'integer', 'exists:users,id'],
            'kegiatan_id' => [
                'nullable',
                'integer',
                Rule::exists('kegiatan', 'id')->whereNull('deleted_at'),
            ],
            'jenis_kepentingan_id' => ['nullable', 'integer', 'exists:jenis_kepentingan,id'],
            'tujuan_kecamatan_id' => ['nullable', 'integer', 'exists:kecamatan,id'],
            'tujuan_lain' => ['nullable', 'string', 'max:150'],
            'tanpa_tujuan' => ['nullable', 'boolean'],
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
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.between' => 'Tahun harus berada antara 2020 sampai 2100.',
            'bulan.integer' => 'Bulan harus berupa angka.',
            'bulan.between' => 'Bulan harus berada antara 1 sampai 12.',
            'tim_id.exists' => 'Tim yang dipilih tidak tersedia.',
            'pegawai_id.exists' => 'Pegawai yang dipilih tidak tersedia.',
            'kegiatan_id.exists' => 'Kegiatan yang dipilih tidak tersedia.',
            'jenis_kepentingan_id.exists' => 'Jenis kepentingan yang dipilih tidak tersedia.',
            'tujuan_kecamatan_id.exists' => 'Kecamatan tujuan yang dipilih tidak tersedia.',
            'tujuan_lain.max' => 'Tujuan lain maksimal 150 karakter.',
            'tanpa_tujuan.boolean' => 'Parameter tujuan tidak diketahui tidak valid.',
        ];
    }

    /**
     * Return normalized recap filters with current-year fallback.
     *
     * @return array{
     *     tahun: int,
     *     bulan: ?int,
     *     tim_id: ?int,
     *     pegawai_id: ?int,
     *     kegiatan_id: ?int,
     *     jenis_kepentingan_id: ?int,
     *     tujuan_kecamatan_id: ?int,
     *     tujuan_lain: ?string,
     *     tanpa_tujuan: bool
     * }
     */
    public function filters(): array
    {
        $data = $this->validated();

        return [
            'tahun' => filled($data['tahun'] ?? null) ? (int) $data['tahun'] : (int) now()->year,
            'bulan' => filled($data['bulan'] ?? null) ? (int) $data['bulan'] : null,
            'tim_id' => filled($data['tim_id'] ?? null) ? (int) $data['tim_id'] : null,
            'pegawai_id' => filled($data['pegawai_id'] ?? null) ? (int) $data['pegawai_id'] : null,
            'kegiatan_id' => filled($data['kegiatan_id'] ?? null) ? (int) $data['kegiatan_id'] : null,
            'jenis_kepentingan_id' => filled($data['jenis_kepentingan_id'] ?? null)
                ? (int) $data['jenis_kepentingan_id']
                : null,
            'tujuan_kecamatan_id' => filled($data['tujuan_kecamatan_id'] ?? null)
                ? (int) $data['tujuan_kecamatan_id']
                : null,
            'tujuan_lain' => filled($data['tujuan_lain'] ?? null)
                ? trim((string) $data['tujuan_lain'])
                : null,
            'tanpa_tujuan' => $this->boolean('tanpa_tujuan'),
        ];
    }
}
