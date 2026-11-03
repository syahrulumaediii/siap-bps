<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ApprovalActionRequest extends FormRequest
{
    /**
     * Determine whether the user may submit an approval action.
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
        return [
            'catatan' => ['nullable', 'string', 'max:2000'],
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
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
        ];
    }

    /**
     * Trim the note before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('catatan')) {
            $this->merge(['catatan' => trim((string) $this->input('catatan'))]);
        }
    }
}
