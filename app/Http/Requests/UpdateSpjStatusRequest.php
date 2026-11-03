<?php

namespace App\Http\Requests;

use App\Models\Spj;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSpjStatusRequest extends FormRequest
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
            'status' => ['required', 'string', Rule::in(Spj::ALL_STATUSES)],
            'catatan' => [
                Rule::requiredIf(fn () => in_array($this->status, [Spj::STATUS_PERLU_REVISI, Spj::STATUS_DITOLAK], true)),
                'nullable',
                'string',
                'max:2000',
            ],
            'tanggal_pencairan' => [
                Rule::requiredIf(fn () => $this->status === Spj::STATUS_DICAIRKAN),
                'nullable',
                'date',
            ],
            'total_disetujui' => ['nullable', 'numeric', 'min:0'],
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
            'status.required' => 'Status baru wajib dipilih.',
            'status.in' => 'Status SPJ tidak valid.',
            'catatan.required' => 'Catatan wajib diisi saat meminta revisi atau menolak SPJ.',
            'tanggal_pencairan.required' => 'Tanggal pencairan wajib diisi saat menandai SPJ dicairkan.',
        ];
    }
}
