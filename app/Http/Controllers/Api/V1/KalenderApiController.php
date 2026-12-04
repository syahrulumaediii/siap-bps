<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Cuti;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KalenderApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/kalender/events
     */
    public function events(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($request->filled('start') && $request->filled('end')) {
            $tanggalMulai = Carbon::parse((string) $request->query('start'))->startOfDay();
            $tanggalSelesai = Carbon::parse((string) $request->query('end'))->endOfDay();
        } else {
            $bulan = $request->integer('bulan', (int) now()->month);
            $tahun = $request->integer('tahun', (int) now()->year);
            $tanggalMulai = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();
            $tanggalSelesai = $tanggalMulai->copy()->endOfMonth();
        }

        $queryAgenda = Agenda::query()
            ->with([
                'user:id,name,nip',
                'kegiatan:id,nama,kode,warna,tim_id',
                'jenisKepentingan:id,nama',
                'kecamatan:id,nama',
            ])
            ->whereDate('tanggal_mulai', '<=', $tanggalSelesai->toDateString())
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai->toDateString());

        $queryCuti = Cuti::query()
            ->where(function ($query): void {
                $query->whereIn('status', [Cuti::STATUS_MENUNGGU, Cuti::STATUS_DISETUJUI])
                    ->orWhereNull('status');
            })
            ->with('user:id,name,nip')
            ->whereDate('tanggal_mulai', '<=', $tanggalSelesai->toDateString())
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai->toDateString());

        if (! $user->isAdmin() || $request->boolean('mine', true)) {
            $queryAgenda->where('user_id', $user->id);
            $queryCuti->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $queryAgenda->where('user_id', $request->integer('user_id'));
            $queryCuti->where('user_id', $request->integer('user_id'));
        }

        $agendaEvents = $queryAgenda->get()->map(function (Agenda $agenda): array {
            $kodeAtauNama = filled($agenda->kegiatan?->kode)
                ? (string) $agenda->kegiatan->kode
                : mb_substr((string) ($agenda->kegiatan?->nama ?? 'Agenda'), 0, 20);

            return [
                'id' => 'agenda-'.$agenda->id,
                'reference_id' => $agenda->id,
                'type' => 'agenda',
                'title' => $kodeAtauNama,
                'start' => $agenda->tanggal_mulai->format('Y-m-d'),
                'end' => $agenda->tanggal_selesai->format('Y-m-d'),
                'color' => filled($agenda->kegiatan?->warna) ? $agenda->kegiatan->warna : '#2563EB',
                'kegiatan_nama' => $agenda->kegiatan?->nama,
                'kode_kegiatan' => $agenda->kegiatan?->kode,
                'jenis_kepentingan' => $agenda->jenisKepentingan?->nama,
                'tujuan' => $agenda->tujuanLabel(),
                'tanggal_label' => $agenda->tanggalLabel(),
                'sudah_lapor' => $agenda->sudahAdaLaporan(),
            ];
        });

        $cutiEvents = $queryCuti->get()->map(function (Cuti $cuti): array {
            return [
                'id' => 'cuti-'.$cuti->id,
                'reference_id' => $cuti->id,
                'type' => 'cuti',
                'title' => 'CT',
                'start' => $cuti->tanggal_mulai->format('Y-m-d'),
                'end' => $cuti->tanggal_selesai->format('Y-m-d'),
                'color' => $cuti->isMenunggu() ? '#DC2626' : '#16A34A',
                'status' => $cuti->status ?? Cuti::STATUS_DISETUJUI,
                'status_label' => $cuti->statusLabel(),
                'jenis_cuti' => $cuti->jenis_cuti,
                'durasi_hari' => $cuti->durasiHari(),
                'keterangan' => $cuti->keterangan,
                'tanggal_mulai_label' => $cuti->tanggal_mulai->translatedFormat('d F Y'),
                'tanggal_selesai_label' => $cuti->tanggal_selesai->translatedFormat('d F Y'),
            ];
        });

        $events = $agendaEvents
            ->concat($cutiEvents)
            ->sortBy([
                ['start', 'asc'],
                ['id', 'asc'],
            ])
            ->values()
            ->all();

        return $this->successResponse($events, 'Data event kalender berhasil dimuat.');
    }
}
