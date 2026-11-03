<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Agenda;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateAgendaApiRequest extends StoreAgendaApiRequest
{
    public function authorize(): bool
    {
        $agenda = $this->resolveRouteAgenda();

        return $agenda !== null && $this->user()?->can('update', $agenda) === true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $agenda = $this->resolveRouteAgenda();

        if ($agenda !== null) {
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

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        $agenda = $this->resolveRouteAgenda();

        if (! $user) {
            return;
        }

        if (! $user->isAdmin() || ! $this->filled('user_id')) {
            $this->merge(['user_id' => $agenda ? $agenda->user_id : $user->id]);
        }
    }

    protected function abaikanAgendaId(): ?int
    {
        return $this->resolveRouteAgenda()?->getKey();
    }

    private function resolveRouteAgenda(): ?Agenda
    {
        $routeParam = $this->route('agenda');
        if ($routeParam instanceof Agenda) {
            return $routeParam;
        }

        if (is_numeric($routeParam)) {
            return Agenda::query()->find((int) $routeParam);
        }

        return null;
    }
}
