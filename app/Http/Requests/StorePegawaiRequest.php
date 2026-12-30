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
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username'],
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
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, underscore, atau strip.',
            'username.unique' => 'Username sudah terdaftar.',
        ];
    }

    /**
     * Normalize the NIP before validation.
     */
    protected function prepareForValidation(): void
    {
        $updates = [];

        if ($this->has('nip')) {
            $updates['nip'] = trim((string) $this->input('nip'));
        }

        if ($this->has('username')) {
            $updates['username'] = trim((string) $this->input('username'));
        }

        if ($updates !== []) {
            $this->merge($updates);
        }
    }
}
