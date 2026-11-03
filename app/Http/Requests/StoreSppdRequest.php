<?php

namespace App\Http\Requests;

use App\Models\Agenda;
use App\Models\Sppd;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreSppdRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $agendaId = $this->input('agenda_id');
        $agenda = $agendaId ? Agenda::query()->find($agendaId) : null;

        return $this->user()->can('create', [Sppd::class, $agenda]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'agenda_id' => ['required', 'integer', 'exists:agenda,id', 'unique:sppd,agenda_id'],
            'nomor_sppd' => ['nullable', 'string', 'max:100', 'unique:sppd,nomor_sppd'],
            'nomor_surat_tugas' => ['nullable', 'string', 'max:100'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'pejabat_pemberi_tugas_id' => ['nullable', 'integer', 'exists:users,id'],
            'kota_asal' => ['required', 'string', 'max:150'],
            'kota_tujuan' => ['required', 'string', 'max:150'],
            'tanggal_berangkat' => ['required', 'date'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_berangkat'],
            'alat_angkut' => ['nullable', 'string', 'max:100'],
            'maksud_perjalanan' => ['required', 'string', 'max:2000'],
            'tingkat_biaya' => ['nullable', 'string', 'max:50'],
            'biaya' => ['nullable', 'array'],
            'biaya.*.jenis_biaya' => ['required_with:biaya', 'string', 'max:50'],
            'biaya.*.volume' => ['required_with:biaya', 'numeric', 'min:0.01'],
            'biaya.*.satuan' => ['nullable', 'string', 'max:50'],
            'biaya.*.tarif' => ['required_with:biaya', 'numeric', 'min:0'],
            'biaya.*.keterangan' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'agenda_id.unique' => 'Agenda ini sudah memiliki SPPD. Satu agenda hanya dapat memiliki maksimal satu SPPD utama.',
            'nomor_sppd.unique' => 'Nomor SPPD sudah terdaftar.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama dengan atau setelah tanggal berangkat.',
        ];
    }

    /**
     * Additional validation logic.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $user = $this->user();
                $agenda = Agenda::query()->find($this->input('agenda_id'));

                if (! $agenda) {
                    return;
                }

                if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all')) {
                    if ($agenda->user_id !== $user->id && $agenda->created_by !== $user->id) {
                        $validator->errors()->add('agenda_id', 'Pegawai hanya dapat membuat SPPD dari agenda miliknya sendiri.');
                    }

                    if ((int) $this->input('user_id') !== $user->id) {
                        $validator->errors()->add('user_id', 'Pegawai hanya dapat membuat SPPD untuk diri sendiri.');
                    }
                }
            },
        ];
    }
}
