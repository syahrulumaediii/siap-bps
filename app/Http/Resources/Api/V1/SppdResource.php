<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\ApprovalStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Sppd
 */
class SppdResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $statusVal = $this->status instanceof ApprovalStatus
            ? $this->status->value
            : (string) $this->status;

        $latestTtd = $this->relationLoaded('tandaTanganDigital')
            ? $this->tandaTanganDigital->sortByDesc('id')->first()
            : null;

        return [
            'id' => $this->id,
            'agenda_id' => $this->agenda_id,
            'nomor_sppd' => $this->nomor_sppd,
            'nomor_surat_tugas' => $this->nomor_surat_tugas,
            'user_id' => $this->user_id,
            'pegawai' => $this->whenLoaded('user', fn () => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'nip' => $this->user->nip,
            ] : null),
            'agenda' => $this->whenLoaded('agenda', fn () => $this->agenda ? [
                'id' => $this->agenda->id,
                'kegiatan_nama' => $this->agenda->kegiatan?->nama,
                'tanggal_mulai' => $this->agenda->tanggal_mulai?->format('Y-m-d'),
                'tanggal_selesai' => $this->agenda->tanggal_selesai?->format('Y-m-d'),
            ] : null),
            'kota_asal' => $this->kota_asal,
            'kota_tujuan' => $this->kota_tujuan,
            'tujuan_label' => $this->tujuanLabel(),
            'tanggal_berangkat' => $this->tanggal_berangkat?->format('Y-m-d'),
            'tanggal_kembali' => $this->tanggal_kembali?->format('Y-m-d'),
            'tanggal_berangkat_label' => $this->tanggal_berangkat?->translatedFormat('d F Y'),
            'tanggal_kembali_label' => $this->tanggal_kembali?->translatedFormat('d F Y'),
            'durasi_hari' => $this->durasiHari(),
            'alat_angkut' => $this->alat_angkut,
            'maksud_perjalanan' => $this->maksud_perjalanan,
            'tingkat_biaya' => $this->tingkat_biaya,
            'status' => $statusVal,
            'status_label' => $this->statusLabel(),
            'total_biaya' => $this->totalBiaya(),
            'total_biaya_formatted' => $this->totalBiayaFormatted(),
            'biaya' => $this->whenLoaded('biaya', fn () => $this->biaya->map(fn ($b) => [
                'id' => $b->id,
                'jenis_biaya' => $b->jenis_biaya,
                'volume' => (float) $b->volume,
                'satuan' => $b->satuan,
                'tarif' => (float) $b->tarif,
                'jumlah' => (float) $b->jumlah,
                'keterangan' => $b->keterangan,
            ])->all()),
            'tanda_tangan' => $latestTtd ? [
                'nama_penandatangan' => $latestTtd->nama_penandatangan,
                'jabatan_penandatangan' => $latestTtd->jabatan_penandatangan,
                'signed_at' => $latestTtd->signed_at?->toISOString(),
                'verification_code' => $latestTtd->verification_code,
                'is_valid' => $latestTtd->isValid(),
                'status_badge' => $latestTtd->statusBadgeText(),
            ] : null,
            'submitted_at' => $this->submitted_at?->toISOString(),
            'approved_at' => $this->approved_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
