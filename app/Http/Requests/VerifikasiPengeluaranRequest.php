<?php

namespace App\Http\Requests;

use App\Models\PengeluaranRiil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPengeluaranRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status_verifikasi' => [
                'required',
                'string',
                Rule::in([
                    PengeluaranRiil::STATUS_DIVERIFIKASI,
                    PengeluaranRiil::STATUS_REVISI,
                    PengeluaranRiil::STATUS_DITOLAK,
                ]),
            ],
            'catatan_verifikator' => [
                Rule::requiredIf(fn () => in_array($this->status_verifikasi, [PengeluaranRiil::STATUS_REVISI, PengeluaranRiil::STATUS_DITOLAK], true)),
                'nullable',
                'string',
                'max:1000',
            ],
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
            'status_verifikasi.required' => 'Keputusan verifikasi wajib dipilih.',
            'status_verifikasi.in' => 'Keputusan verifikasi tidak valid.',
            'catatan_verifikator.required' => 'Catatan verifikator wajib diisi jika meminta revisi atau menolak pengeluaran.',
        ];
    }
}
