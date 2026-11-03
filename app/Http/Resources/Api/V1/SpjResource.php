<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Spj
 */
class SpjResource extends JsonResource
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
            'sppd_id' => $this->sppd_id,
            'agenda_id' => $this->agenda_id,
            'nomor_spj' => $this->nomor_spj,
            'jenis_spj' => $this->jenis_spj,
            'total_diajukan' => (float) $this->total_diajukan,
            'total_diajukan_formatted' => $this->nominalDiajukanFormatted(),
            'total_disetujui' => $this->total_disetujui !== null ? (float) $this->total_disetujui : null,
            'total_disetujui_formatted' => $this->nominalDisetujuiFormatted(),
            'status' => $this->status,
            'status_label' => $this->labelStatus(),
            'tanggal_pengajuan' => $this->tanggal_pengajuan?->format('Y-m-d'),
            'tanggal_pencairan' => $this->tanggal_pencairan?->format('Y-m-d'),
            'pembuat' => $this->whenLoaded('pembuat', fn () => $this->pembuat ? [
                'id' => $this->pembuat->id,
                'name' => $this->pembuat->name,
                'nip' => $this->pembuat->nip,
            ] : null),
            'agenda' => $this->whenLoaded('agenda', fn () => $this->agenda ? [
                'id' => $this->agenda->id,
                'kegiatan_nama' => $this->agenda->kegiatan?->nama,
                'tanggal_mulai' => $this->agenda->tanggal_mulai?->format('Y-m-d'),
                'tanggal_selesai' => $this->agenda->tanggal_selesai?->format('Y-m-d'),
            ] : null),
            'dokumen' => $this->whenLoaded('dokumen', fn () => $this->dokumen->map(fn ($d) => [
                'id' => $d->id,
                'jenis_dokumen' => $d->jenis_dokumen,
                'nama_file' => $d->nama_file,
                'tipe_file' => $d->tipe_file,
                'ukuran' => $d->ukuran ? (int) $d->ukuran : null,
                'ukuran_formatted' => $d->ukuranFormatted(),
                'is_required' => (bool) $d->is_required,
                'is_uploaded' => $d->isUploaded(),
            ])->all()),
            'histories' => $this->whenLoaded('histories', fn () => $this->histories->map(fn ($h) => [
                'id' => $h->id,
                'status' => $h->status,
                'status_label' => $h->labelStatus(),
                'catatan' => $h->catatan,
                'diproses_oleh' => $h->prosesor?->name ?? 'Sistem',
                'processed_at' => $h->processed_at?->toISOString(),
                'processed_at_label' => $h->processed_at?->translatedFormat('d M Y, H:i'),
            ])->all()),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
