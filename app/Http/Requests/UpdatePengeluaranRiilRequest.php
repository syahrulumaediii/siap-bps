<?php

namespace App\Http\Requests;

use App\Models\PengeluaranRiil;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePengeluaranRiilRequest extends FormRequest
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
            'tanggal_pengeluaran' => ['required', 'date'],
            'jenis_pengeluaran' => ['required', 'string', Rule::in(PengeluaranRiil::JENIS_PENGELUARAN)],
            'uraian' => ['required', 'string', 'max:1000'],
            'nominal' => ['required', 'numeric', 'gt:0'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'bukti' => ['nullable', 'array', 'max:10'],
            'bukti.*' => ['file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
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
            'tanggal_pengeluaran.required' => 'Tanggal pengeluaran wajib diisi.',
            'jenis_pengeluaran.required' => 'Jenis pengeluaran wajib dipilih.',
            'jenis_pengeluaran.in' => 'Jenis pengeluaran tidak valid.',
            'uraian.required' => 'Uraian pengeluaran wajib diisi.',
            'nominal.required' => 'Nominal pengeluaran wajib diisi.',
            'nominal.gt' => 'Nominal pengeluaran harus lebih besar dari 0.',
            'bukti.*.mimes' => 'Bukti pengeluaran harus berupa file JPG, JPEG, PNG, atau PDF.',
            'bukti.*.max' => 'Ukuran setiap file bukti maksimal 5 MB.',
        ];
    }
}
