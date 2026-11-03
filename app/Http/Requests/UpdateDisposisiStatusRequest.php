<?php

namespace App\Http\Requests;

use App\Models\Disposisi;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDisposisiStatusRequest extends FormRequest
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
            'status' => [
                'required',
                'in:'.implode(',', [
                    Disposisi::STATUS_DIBACA,
                    Disposisi::STATUS_DIPROSES,
                    Disposisi::STATUS_SELESAI,
                    Disposisi::STATUS_DITOLAK,
                ]),
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:1000',
                'required_if:status,'.Disposisi::STATUS_DITOLAK,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'catatan.required_if' => 'Alasan penolakan disposisi wajib diisi.',
        ];
    }
}
