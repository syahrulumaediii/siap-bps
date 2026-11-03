<?php

namespace App\Http\Requests;

use App\Models\Sppd;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateSppdRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $sppd = $this->route('sppd');

        return $sppd instanceof Sppd && $this->user()->can('update', $sppd);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $sppd = $this->route('sppd');

        return [
            'nomor_sppd' => [
                'nullable',
                'string',
                'max:100',
                Rule::unique('sppd', 'nomor_sppd')->ignore($sppd?->id),
            ],
            'nomor_surat_tugas' => ['nullable', 'string', 'max:100'],
            'pejabat_pemberi_tugas_id' => ['nullable', 'integer', 'exists:users,id'],
            'kota_asal' => ['required', 'string', 'max:150'],
            'kota_tujuan' => ['required', 'string', 'max:150'],
            'tanggal_berangkat' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_berangkat'],
            'alat_angkut' => ['nullable', 'string', 'max:100'],
            'maksud_perjalanan' => ['required', 'string', 'max:2000'],
            'tingkat_biaya' => ['nullable', 'string', 'max:50'],
            'biaya' => ['nullable', 'array'],
            'biaya.*.jenis_biaya' => ['required_with:biaya', 'string', 'max:50'],
            'biaya.*.volume' => ['required_with:biaya', 'numeric', 'min:0.01'],
            'biaya.*.satuan' => ['nullable', 'string', 'max:50'],
            'biaya.*.tarif' => ['required_with:biaya', 'numeric', 'min:0'],
            'biaya.*.keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor_sppd.unique' => 'Nomor SPPD sudah terdaftar.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal berangkat.',
        ];
    }
}
