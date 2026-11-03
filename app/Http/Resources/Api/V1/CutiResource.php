<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Cuti
 */
class CutiResource extends JsonResource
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
            'jenis_cuti' => $this->jenis_cuti,
            'tanggal_mulai' => $this->tanggal_mulai?->format('Y-m-d'),
            'tanggal_selesai' => $this->tanggal_selesai?->format('Y-m-d'),
            'tanggal_mulai_label' => $this->tanggal_mulai?->translatedFormat('d F Y'),
            'tanggal_selesai_label' => $this->tanggal_selesai?->translatedFormat('d F Y'),
            'durasi_hari' => $this->durasiHari(),
            'keterangan' => $this->keterangan,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
