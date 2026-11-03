<?php

namespace App\Http\Requests;

use App\Services\JadwalService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCutiRequest extends AdminFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', 'pegawai')
                        ->whereNull('deleted_at')
                ),
            ],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis_cuti' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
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
            'user_id.exists' => 'Pegawai yang dipilih tidak tersedia.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }

    /**
     * Check leave conflicts against agendas and other leave records.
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

                $userId = (int) $this->input('user_id');

                if ($userId <= 0) {
                    return;
                }

                $konflik = app(JadwalService::class)->cekBentrokUntukCuti(
                    $userId,
                    (string) $this->input('tanggal_mulai'),
                    (string) $this->input('tanggal_selesai'),
                    $this->abaikanCutiId(),
                );

                if ($konflik !== null) {
                    $validator->errors()->add('tanggal_mulai', $konflik->pesan);
                }
            },
        ];
    }

    /**
     * Cuti ID yang dikecualikan dari pengecekan bentrok.
     */
    protected function abaikanCutiId(): ?int
    {
        return null;
    }
}
