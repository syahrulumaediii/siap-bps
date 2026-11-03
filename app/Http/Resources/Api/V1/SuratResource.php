<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Surat
 */
class SuratResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jenis' => $this->jenis,
            'jenis_label' => $this->jenisLabel(),
            'nomor_surat' => $this->nomor_surat,
            'tanggal_surat' => $this->tanggal_surat?->format('Y-m-d'),
            'tanggal_surat_label' => $this->formattedTanggalSurat(),
            'tanggal_diterima' => $this->tanggal_diterima?->format('Y-m-d'),
            'tanggal_diterima_label' => $this->formattedTanggalDiterima(),
            'pengirim' => $this->pengirim,
            'penerima' => $this->penerima,
            'perihal' => $this->perihal,
            'ringkasan' => $this->ringkasan,
            'klasifikasi' => $this->klasifikasi,
            'sifat' => $this->sifat,
            'sifat_label' => $this->sifatLabel(),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'has_file' => filled($this->file_surat_path),
            'pembuat' => $this->whenLoaded('pembuat', fn () => $this->pembuat ? [
                'id' => $this->pembuat->id,
                'name' => $this->pembuat->name,
            ] : null),
            'disposisi_count' => isset($this->disposisi_count)
                ? (int) $this->disposisi_count
                : ($this->relationLoaded('disposisi') ? $this->disposisi->count() : 0),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
