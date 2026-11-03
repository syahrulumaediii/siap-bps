<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class StoreDisposisiRequest extends FormRequest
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
            'kepada_user_ids' => ['required', 'array', 'min:1'],
            'kepada_user_ids.*' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $user = User::query()->find($value);
                    if (! $user || ! $user->is_active) {
                        $fail('Disposisi hanya dapat diberikan kepada pegawai berstatus aktif.');
                    }
                },
            ],
            'instruksi' => ['required', 'string', 'max:2000'],
            'batas_waktu' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'kepada_user_ids' => 'tujuan disposisi pegawai',
            'instruksi' => 'petunjuk / instruksi disposisi',
            'batas_waktu' => 'batas waktu penyelesaian',
        ];
    }
}
