<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class UpdateTemplateLaporanRequest extends FormRequest
{
    /**
     * Determine whether the administrator may replace report templates.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'template' => [
                'required',
                'file',
                'max:5120',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! $value instanceof UploadedFile) {
                        $fail('Template harus berupa file yang valid.');

                        return;
                    }

                    if (strtolower($value->getClientOriginalExtension()) !== 'docx') {
                        $fail('Template harus berformat .docx.');

                        return;
                    }

                    $mime = (string) $value->getMimeType();
                    $mimeDiizinkan = [
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/zip',
                        'application/x-zip-compressed',
                        'application/octet-stream',
                    ];

                    if (! in_array($mime, $mimeDiizinkan, true)) {
                        $fail('File yang diunggah bukan dokumen Word .docx yang valid.');
                    }
                },
            ],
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
            'template.required' => 'Pilih file template .docx yang akan diunggah.',
            'template.file' => 'Template harus berupa file yang valid.',
            'template.max' => 'Ukuran template maksimal 5 MB.',
        ];
    }
}
