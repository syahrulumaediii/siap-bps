<?php

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApprovalFlowRequest extends FormRequest
{
    /**
     * Determine whether the user may configure approval flows.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('approval.configure') === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'is_active' => ['sometimes', 'boolean'],
            'steps' => ['required', 'array', 'min:1'],
            'steps.*.nama_tahap' => ['required', 'string', 'max:100'],
            'steps.*.role_penyetuju' => ['required', Rule::enum(Role::class)],
            'steps.*.is_required' => ['sometimes', 'boolean'],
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
            'nama.required' => 'Nama alur wajib diisi.',
            'steps.required' => 'Minimal satu tahap persetujuan harus tersedia.',
            'steps.*.nama_tahap.required' => 'Nama tahap wajib diisi.',
            'steps.*.role_penyetuju.required' => 'Role penyetuju wajib dipilih.',
            'steps.*.role_penyetuju.enum' => 'Role penyetuju tidak valid.',
        ];
    }
}
