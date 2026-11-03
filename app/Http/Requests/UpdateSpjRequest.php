<?php

namespace App\Http\Requests;

use App\Models\Spj;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSpjRequest extends FormRequest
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
        $spjId = $this->route('spj') instanceof Spj ? $this->route('spj')->id : $this->route('spj');

        return [
            'agenda_id' => ['required', 'integer', 'exists:agenda,id'],
            'sppd_id' => ['nullable', 'integer', 'exists:sppd,id'],
            'nomor_spj' => ['nullable', 'string', 'max:100', Rule::unique('spj', 'nomor_spj')->ignore($spjId)],
            'jenis_spj' => ['required', 'string', Rule::in(Spj::JENIS_SPJ)],
            'total_diajukan' => ['required', 'numeric', 'gt:0'],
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
            'agenda_id.required' => 'Agenda kegiatan terkait wajib dipilih.',
            'agenda_id.exists' => 'Agenda kegiatan tidak ditemukan.',
            'sppd_id.exists' => 'SPPD tidak ditemukan.',
            'nomor_spj.unique' => 'Nomor SPJ sudah digunakan.',
            'jenis_spj.required' => 'Jenis SPJ wajib dipilih.',
            'jenis_spj.in' => 'Jenis SPJ tidak valid.',
            'total_diajukan.required' => 'Total anggaran yang diajukan wajib diisi.',
            'total_diajukan.gt' => 'Total anggaran harus lebih besar dari 0.',
        ];
    }
}
