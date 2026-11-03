<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Validator;

class StoreDokumentasiRequest extends FormRequest
{
    /**
     * Authorization is enforced by DokumentasiPolicy in the controller.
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
            'dokumentasi' => ['required', 'array', 'max:5'],
            'dokumentasi.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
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
            'dokumentasi.required' => 'Pilih minimal satu file dokumentasi.',
            'dokumentasi.array' => 'Dokumentasi harus diunggah sebagai daftar file.',
            'dokumentasi.max' => 'Maksimal 5 file dokumentasi untuk setiap agenda.',
            'dokumentasi.*.required' => 'File dokumentasi wajib diunggah.',
            'dokumentasi.*.file' => 'Dokumentasi harus berupa berkas yang valid.',
            'dokumentasi.*.mimes' => 'Dokumentasi harus berupa file JPG, JPEG, PNG, atau PDF.',
            'dokumentasi.*.max' => 'Ukuran setiap file dokumentasi maksimal 2 MB.',
        ];
    }

    /**
     * Ensure the new uploads do not exceed the five-file limit.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $agenda = $this->route('agenda');

                if (! $agenda instanceof Agenda) {
                    return;
                }

                $files = array_filter(
                    $this->file('dokumentasi', []),
                    fn (mixed $file): bool => $file instanceof UploadedFile
                );

                if ($agenda->dokumentasi()->count() + count($files) > 5) {
                    $validator->errors()->add(
                        'dokumentasi',
                        'Maksimal 5 file dokumentasi untuk setiap agenda.'
                    );
                }
            },
        ];
    }
}
