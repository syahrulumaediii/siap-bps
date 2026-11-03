<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKuitansiRequest extends FormRequest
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
            'nomor_kuitansi' => ['nullable', 'string', 'max:100'],
            'tanggal' => ['required', 'date'],
            'penerima' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'terbilang' => ['nullable', 'string', 'max:1000'],
            'keterangan' => ['required', 'string', 'max:1000'],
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
            'tanggal.required' => 'Tanggal kuitansi wajib diisi.',
            'penerima.required' => 'Nama penerima pembayaran wajib diisi.',
            'nominal.required' => 'Nominal kuitansi wajib diisi.',
            'nominal.gt' => 'Nominal kuitansi harus lebih besar dari 0.',
            'keterangan.required' => 'Keterangan pembayaran wajib diisi.',
        ];
    }
}
