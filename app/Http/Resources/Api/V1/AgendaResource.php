<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Agenda
 */
class AgendaResource extends JsonResource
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
            'user_id' => $this->user_id,
            'pegawai' => $this->whenLoaded('user', fn () => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'nip' => $this->user->nip,
            ] : null),
            'kegiatan_id' => $this->kegiatan_id,
            'kegiatan' => $this->whenLoaded('kegiatan', fn () => $this->kegiatan ? [
                'id' => $this->kegiatan->id,
                'nama' => $this->kegiatan->nama,
                'kode' => $this->kegiatan->kode,
                'warna' => $this->kegiatan->warna ?: '#2563EB',
            ] : null),
            'jenis_kepentingan_id' => $this->jenis_kepentingan_id,
            'jenis_kepentingan' => $this->whenLoaded('jenisKepentingan', fn () => $this->jenisKepentingan ? [
                'id' => $this->jenisKepentingan->id,
                'nama' => $this->jenisKepentingan->nama,
            ] : null),
            'kecamatan_id' => $this->kecamatan_id,
            'kecamatan' => $this->whenLoaded('kecamatan', fn () => $this->kecamatan ? [
                'id' => $this->kecamatan->id,
                'nama' => $this->kecamatan->nama,
            ] : null),
            'tujuan_lain' => $this->tujuan_lain,
            'tujuan_label' => $this->tujuanLabel(),
            'tanggal_mulai' => $this->tanggal_mulai?->format('Y-m-d'),
            'tanggal_selesai' => $this->tanggal_selesai?->format('Y-m-d'),
            'tanggal_label' => $this->tanggalLabel(),
            'durasi_hari' => $this->durasiHari(),
            'no_surat_tugas' => $this->no_surat_tugas,
            'keterangan' => $this->keterangan,
            'laporan' => $this->laporan,
            'sudah_lapor' => $this->sudahAdaLaporan(),
            'dokumentasi_count' => isset($this->dokumentasi_count)
                ? (int) $this->dokumentasi_count
                : ($this->relationLoaded('dokumentasi') ? $this->dokumentasi->count() : 0),
            'dokumentasi' => DokumentasiResource::collection($this->whenLoaded('dokumentasi')),
            'sppd_id' => $this->whenLoaded('sppd', fn () => $this->sppd?->id),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
