<?php

namespace App\Http\Requests\Api\V1;

use App\Http\Requests\StoreAgendaRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class StoreAgendaApiRequest extends StoreAgendaRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();

        // Izinkan pemilik agenda sendiri atau pegawai aktif jika admin menentukan user_id
        $rules['user_id'] = [
            'required',
            'integer',
            Rule::exists('users', 'id')->where(
                fn ($query) => $query
                    ->where('is_active', true)
                    ->whereNull('deleted_at')
            ),
        ];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return array_merge(parent::messages(), [
            'kegiatan_id.required' => 'Kegiatan wajib dipilih.',
            'jenis_kepentingan_id.required' => 'Jenis kepentingan wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
        ]);
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        if (! $user) {
            return;
        }

        if (! $user->isAdmin() || ! $this->filled('user_id')) {
            $this->merge(['user_id' => $user->id]);
        }
    }
}
