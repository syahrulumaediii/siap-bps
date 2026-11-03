<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class StorePegawaiRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nip' => ['required', 'string', 'max:18', 'regex:/^\d+$/', 'unique:users,nip'],
            'name' => ['required', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'golongan' => ['nullable', 'string', 'max:10'],
            'status_kepegawaian' => ['nullable', 'string', 'in:PNS,PPPK'],
            'unit_kerja' => ['nullable', 'string', 'max:150'],
            'tim_id' => ['nullable', 'integer', 'exists:tim,id'],
            'role' => ['required', Rule::enum(Role::class)],
            'is_active' => ['sometimes', 'boolean'],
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
            'nip.regex' => 'NIP hanya boleh berisi angka.',
            'nip.unique' => 'NIP sudah terdaftar.',
        ];
    }

    /**
     * Normalize the NIP before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('nip')) {
            $this->merge(['nip' => trim((string) $this->input('nip'))]);
        }
    }
}
