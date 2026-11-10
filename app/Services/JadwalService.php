<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\Kegiatan;
use Carbon\Carbon;

class JadwalService
{
    /**
     * Check whether an employee already has an overlapping agenda.
     */
    public function cekBentrokAgenda(
        int $userId,
        Carbon|string $tanggalMulai,
        Carbon|string $tanggalSelesai,
        ?int $abaikanAgendaId = null,
    ): ?JadwalKonflik {
        [$mulai, $selesai] = $this->normalisasiTanggal($tanggalMulai, $tanggalSelesai);

        $agenda = Agenda::query()
            ->where('user_id', $userId)
            ->whereDate('tanggal_mulai', '<=', $selesai->toDateString())
            ->whereDate('tanggal_selesai', '>=', $mulai->toDateString())
            ->when(
                $abaikanAgendaId !== null,
                fn ($query) => $query->whereKeyNot($abaikanAgendaId)
            )
            ->with('kegiatan')
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->first();

        return $agenda ? JadwalKonflik::dariAgenda($agenda) : null;
    }

    /**
     * Check whether an employee already has overlapping leave data.
     */
    public function cekBentrokCuti(
        int $userId,
        Carbon|string $tanggalMulai,
        Carbon|string $tanggalSelesai,
        ?int $abaikanCutiId = null,
    ): ?JadwalKonflik {
        [$mulai, $selesai] = $this->normalisasiTanggal($tanggalMulai, $tanggalSelesai);

        $cuti = Cuti::query()
            ->disetujui()
            ->where('user_id', $userId)
            ->whereDate('tanggal_mulai', '<=', $selesai->toDateString())
            ->whereDate('tanggal_selesai', '>=', $mulai->toDateString())
            ->when(
                $abaikanCutiId !== null,
                fn ($query) => $query->whereKeyNot($abaikanCutiId)
            )
            ->orderBy('tanggal_mulai')
            ->orderBy('id')
            ->first();

        return $cuti ? JadwalKonflik::dariCuti($cuti) : null;
    }

    /**
     * Check all conflicts relevant to a new or updated agenda.
     */
    public function cekBentrokUntukAgenda(
        int $userId,
        Carbon|string $tanggalMulai,
        Carbon|string $tanggalSelesai,
        ?int $abaikanAgendaId = null,
    ): ?JadwalKonflik {
        return $this->cekBentrokAgenda($userId, $tanggalMulai, $tanggalSelesai, $abaikanAgendaId)
            ?? $this->cekBentrokCuti($userId, $tanggalMulai, $tanggalSelesai);
    }

    /**
     * Check all conflicts relevant to a new or updated leave record.
     */
    public function cekBentrokUntukCuti(
        int $userId,
        Carbon|string $tanggalMulai,
        Carbon|string $tanggalSelesai,
        ?int $abaikanCutiId = null,
    ): ?JadwalKonflik {
        return $this->cekBentrokAgenda($userId, $tanggalMulai, $tanggalSelesai)
            ?? $this->cekBentrokCuti($userId, $tanggalMulai, $tanggalSelesai, $abaikanCutiId);
    }

    /**
     * Determine whether the agenda dates fall outside the activity period.
     */
    public function diLuarPeriodeKegiatan(
        Kegiatan $kegiatan,
        Carbon|string $tanggalMulai,
        Carbon|string $tanggalSelesai,
    ): bool {
        if ($kegiatan->periode_mulai === null || $kegiatan->periode_selesai === null) {
            return false;
        }

        [$mulai, $selesai] = $this->normalisasiTanggal($tanggalMulai, $tanggalSelesai);

        return $mulai->lt($kegiatan->periode_mulai->copy()->startOfDay())
            || $selesai->gt($kegiatan->periode_selesai->copy()->startOfDay());
    }

    /**
     * Normalize a date range into start-of-day Carbon instances.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function normalisasiTanggal(Carbon|string $tanggalMulai, Carbon|string $tanggalSelesai): array
    {
        return [
            Carbon::parse($tanggalMulai)->startOfDay(),
            Carbon::parse($tanggalSelesai)->startOfDay(),
        ];
    }
}
