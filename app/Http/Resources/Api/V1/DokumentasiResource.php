<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Dokumentasi
 */
class DokumentasiResource extends JsonResource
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
            'agenda_id' => $this->agenda_id,
            'nama_file' => $this->nama_file,
            'tipe_file' => $this->tipe_file,
            'ukuran' => (int) $this->ukuran,
            'ukuran_label' => $this->ukuranLabel(),
            'is_image' => str_starts_with((string) $this->tipe_file, 'image/'),
            'download_url' => route('api.v1.dokumentasi.unduh', $this->id),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
