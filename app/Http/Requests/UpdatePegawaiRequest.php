<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdatePegawaiRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nip' => [
                'required',
                'string',
                'max:18',
                'regex:/^\d+$/',
                Rule::unique('users', 'nip')->ignore($this->route('pegawai')),
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($this->route('pegawai')),
            ],
            'name' => ['required', 'string', 'max:150'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'golongan' => ['nullable', 'string', 'max:10'],
            'status_kepegawaian' => ['nullable', 'string', 'in:PNS,PPPK'],
            'unit_kerja' => ['nullable', 'string', 'max:150'],
            'tim_id' => ['nullable', 'integer', 'exists:tim,id'],
            'role' => ['required', Rule::enum(Role::class)],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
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
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak sesuai.',
        ];
    }

    /**
     * Apply rules that depend on the account being edited.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $pegawai = $this->route('pegawai');

                if (! $pegawai instanceof User || ! $pegawai->is($this->user())) {
                    return;
                }

                if ($this->input('role') !== Role::Admin->value
                    && Role::tryFrom((string) $this->input('role'))?->isAdminArea() !== true) {
                    $validator->errors()->add(
                        'role',
                        'Anda tidak dapat mengubah role akun sendiri menjadi pegawai.'
                    );
                }

                if (! $this->boolean('is_active')) {
                    $validator->errors()->add(
                        'is_active',
                        'Anda tidak dapat menonaktifkan akun sendiri.'
                    );
                }
            },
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
