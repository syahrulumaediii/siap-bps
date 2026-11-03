<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSuratRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $suratId = $this->route('surat') instanceof \App\Models\Surat
            ? $this->route('surat')->id
            : $this->route('surat');

        return [
            'jenis' => ['required', 'in:masuk,keluar'],
            'nomor_surat' => ['nullable', 'string', 'max:100', Rule::unique('surat', 'nomor_surat')->ignore($suratId)],
            'tanggal_surat' => ['required', 'date'],
            'tanggal_diterima' => ['nullable', 'date'],
            'pengirim' => ['nullable', 'string', 'max:255'],
            'penerima' => ['nullable', 'string', 'max:255'],
            'perihal' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string'],
            'klasifikasi' => ['nullable', 'string', 'max:100'],
            'sifat' => ['required', 'in:biasa,penting,segera,rahasia'],
            'agenda_id' => ['nullable', 'exists:agenda,id'],
            'status' => ['nullable', 'in:draft,diajukan,diterima,didisposisikan,diproses,selesai,diarsipkan,ditolak'],
            'file_surat' => ['nullable', 'file', 'mimes:pdf,docx,doc', 'max:10240'],
            'lampiran' => ['nullable', 'array'],
            'lampiran.*' => ['file', 'mimes:pdf,docx,doc,jpg,jpeg,png', 'max:10240'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'jenis' => 'jenis surat',
            'nomor_surat' => 'nomor surat',
            'tanggal_surat' => 'tanggal surat',
            'tanggal_diterima' => 'tanggal diterima',
            'pengirim' => 'pengirim',
            'penerima' => 'penerima',
            'perihal' => 'perihal',
            'ringkasan' => 'ringkasan isi surat',
            'klasifikasi' => 'kode klasifikasi',
            'sifat' => 'sifat surat',
            'agenda_id' => 'agenda terkait',
            'file_surat' => 'berkas surat utama',
            'lampiran.*' => 'berkas lampiran',
        ];
    }
}
