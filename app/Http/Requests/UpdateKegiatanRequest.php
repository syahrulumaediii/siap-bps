<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateKegiatanRequest extends StoreKegiatanRequest
{
    /**
     * Keep the current team leader selectable even when the account is inactive.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $kegiatan = $this->route('kegiatan');

        if ($kegiatan?->ketua_tim_id !== null) {
            $rules['ketua_tim_id'] = [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(
                    fn ($query) => $query
                        ->where('role', 'pegawai')
                        ->whereNull('deleted_at')
                        ->where(function ($query) use ($kegiatan): void {
                            $query->where('is_active', true)
                                ->orWhere('id', $kegiatan->ketua_tim_id);
                        })
                ),
            ];
        }

        return $rules;
    }
}
