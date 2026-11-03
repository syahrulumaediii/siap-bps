<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateAgendaRequest extends StoreAgendaRequest
{
    /**
     * Determine whether the user may update the agenda.
     */
    public function authorize(): bool
    {
        $agenda = $this->route('agenda');

        return $agenda !== null
            && $this->user()?->can('update', $agenda) === true;
    }

    /**
     * Keep the current owner selectable even when the account is inactive.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $agenda = $this->route('agenda');

        if ($agenda !== null) {
            $rules['user_id'] = [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', 'pegawai')
                        ->whereNull('deleted_at')
                        ->where(function ($query) use ($agenda): void {
                            $query->where('is_active', true)
                                ->orWhere('id', $agenda->user_id);
                        })
                ),
            ];

            $rules['kegiatan_id'] = [
                'required',
                'integer',
                Rule::exists('kegiatan', 'id')->where(
                    fn ($query) => $query
                        ->whereNull('deleted_at')
                        ->where(function ($query) use ($agenda): void {
                            $query->where('is_active', true)
                                ->orWhere('id', $agenda->kegiatan_id);
                        })
                ),
            ];

            $rules['jenis_kepentingan_id'] = [
                'required',
                'integer',
                Rule::exists('jenis_kepentingan', 'id')->where(
                    fn ($query) => $query
                        ->where('is_active', true)
                        ->orWhere('id', $agenda->jenis_kepentingan_id)
                ),
            ];
        }

        return $rules;
    }

    /**
     * Agenda yang sedang diedit tidak dihitung sebagai bentrok.
     */
    protected function abaikanAgendaId(): ?int
    {
        return $this->route('agenda')?->getKey();
    }
}
