<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class KalenderEventRequest extends FormRequest
{
    /**
     * Determine whether an authenticated user may request calendar events.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $aturan = [
            'start' => ['required', 'date'],
            'end' => ['required', 'date', 'after:start'],
        ];

        if ($this->user()?->isAdmin() === true) {
            $aturan['user_id'] = [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', Role::Pegawai->value)
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ];
            $aturan['tim_id'] = ['nullable', 'integer', 'exists:tim,id'];
            $aturan['kegiatan_id'] = [
                'nullable',
                'integer',
                Rule::exists('kegiatan', 'id')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ];
        }

        return $aturan;
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'start.required' => 'Parameter tanggal mulai kalender wajib diisi.',
            'start.date' => 'Parameter tanggal mulai kalender tidak valid.',
            'end.required' => 'Parameter tanggal selesai kalender wajib diisi.',
            'end.date' => 'Parameter tanggal selesai kalender tidak valid.',
            'end.after' => 'Parameter tanggal selesai harus setelah tanggal mulai.',
            'user_id.exists' => 'Pegawai yang dipilih tidak aktif atau tidak tersedia.',
            'tim_id.exists' => 'Tim yang dipilih tidak tersedia.',
            'kegiatan_id.exists' => 'Kegiatan yang dipilih tidak aktif atau tidak tersedia.',
        ];
    }

    /**
     * Return validation errors as JSON for the calendar event endpoint.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Parameter kalender tidak valid.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
