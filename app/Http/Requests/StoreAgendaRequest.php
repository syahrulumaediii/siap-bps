<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use App\Services\JadwalService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreAgendaRequest extends FormRequest
{
    /**
     * Determine whether the user may create an agenda.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Agenda::class) === true;
    }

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
            'kegiatan_id' => [
                'required',
                'integer',
                Rule::exists('kegiatan', 'id')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->whereNull('deleted_at')
                ),
            ],
            'jenis_kepentingan_id' => [
                'required',
                'integer',
                Rule::exists('jenis_kepentingan', 'id')->where('is_active', true),
            ],
            'kecamatan_id' => ['nullable', 'integer', 'exists:kecamatan,id'],
            'tujuan_lain' => ['nullable', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'no_surat_tugas' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'laporan' => ['nullable', 'string', 'max:10000'],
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
            'kegiatan_id.exists' => 'Kegiatan yang dipilih tidak aktif atau tidak tersedia.',
            'jenis_kepentingan_id.exists' => 'Jenis kepentingan yang dipilih tidak aktif atau tidak tersedia.',
            'kecamatan_id.exists' => 'Kecamatan yang dipilih tidak tersedia.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ];
    }

    /**
     * Run additional destination and conflict validation.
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

                if (blank($this->input('kecamatan_id')) && blank($this->input('tujuan_lain'))) {
                    $validator->errors()->add(
                        'kecamatan_id',
                        'Pilih kecamatan atau isi tujuan lain untuk agenda ini.'
                    );
                }

                $userId = (int) $this->input('user_id');

                if ($userId <= 0) {
                    return;
                }

                $konflik = app(JadwalService::class)->cekBentrokUntukAgenda(
                    $userId,
                    (string) $this->input('tanggal_mulai'),
                    (string) $this->input('tanggal_selesai'),
                    $this->abaikanAgendaId(),
                );

                if ($konflik !== null) {
                    $validator->errors()->add('tanggal_mulai', $konflik->pesan);
                }
            },
        ];
    }

    /**
     * Pegawai tidak boleh menentukan user_id selain akunnya sendiri.
     */
    protected function prepareForValidation(): void
    {
        if ($this->user()?->isPegawai()) {
            $this->merge(['user_id' => $this->user()->id]);
        }
    }

    /**
     * Agenda ID yang dikecualikan dari pengecekan bentrok.
     */
    protected function abaikanAgendaId(): ?int
    {
        return null;
    }
}
