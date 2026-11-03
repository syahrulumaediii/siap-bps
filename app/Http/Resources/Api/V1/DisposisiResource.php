<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Disposisi
 */
class DisposisiResource extends JsonResource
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
            'surat_id' => $this->surat_id,
            'surat' => $this->whenLoaded('surat', fn () => $this->surat ? [
                'id' => $this->surat->id,
                'nomor_surat' => $this->surat->nomor_surat,
                'perihal' => $this->surat->perihal,
                'pengirim' => $this->surat->pengirim,
                'tanggal_surat' => $this->surat->tanggal_surat?->format('Y-m-d'),
                'sifat' => $this->surat->sifat,
                'sifat_label' => $this->surat->sifatLabel(),
            ] : null),
            'dari_user' => $this->whenLoaded('pemberi', fn () => $this->pemberi ? [
                'id' => $this->pemberi->id,
                'name' => $this->pemberi->name,
                'jabatan' => $this->pemberi->jabatan,
            ] : null),
            'kepada_user' => $this->whenLoaded('penerima', fn () => $this->penerima ? [
                'id' => $this->penerima->id,
                'name' => $this->penerima->name,
                'jabatan' => $this->penerima->jabatan,
            ] : null),
            'instruksi' => $this->instruksi,
            'batas_waktu' => $this->batas_waktu?->format('Y-m-d'),
            'batas_waktu_label' => $this->formattedBatasWaktu(),
            'is_terlambat' => $this->isTerlambat(),
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'catatan_penyelesaian' => $this->catatan_penyelesaian,
            'dibaca_at' => $this->dibaca_at?->toISOString(),
            'selesai_at' => $this->selesai_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
