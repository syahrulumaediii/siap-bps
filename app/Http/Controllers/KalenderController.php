<?php

namespace App\Http\Controllers;

use App\Http\Requests\KalenderEventRequest;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KalenderController extends Controller
{
    /**
     * Display the authenticated employee's personal calendar.
     */
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.kalender.index');
        }

        return view('pegawai.kalender.index', [
            'eventsUrl' => route('api.kalender.events'),
            'agendaCreateUrl' => route('agenda.create'),
        ]);
    }

    /**
     * Build calendar events for the requested date range.
     */
    public function events(KalenderEventRequest $request): JsonResponse
    {
        $pengguna = $request->user();
        $adalahAdmin = $pengguna->isAdmin();
        [$tanggalMulai, $tanggalSelesaiEksklusif] = $this->rentangTanggal($request);
        $tanggalTerakhir = $tanggalSelesaiEksklusif->copy()->subDay()->toDateString();

        $queryAgenda = Agenda::query()
            ->with([
                'user:id,name,nip',
                'kegiatan:id,nama,kode,warna,tim_id',
                'kegiatan.tim:id,nama',
                'jenisKepentingan:id,nama',
                'kecamatan:id,nama',
            ])
            ->whereDate('tanggal_mulai', '<=', $tanggalTerakhir)
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai->toDateString());

        $queryCuti = Cuti::query()
            ->where(function (Builder $query): void {
                $query->whereIn('status', [Cuti::STATUS_MENUNGGU, Cuti::STATUS_DISETUJUI])
                    ->orWhereNull('status');
            })
            ->with('user:id,name,nip')
            ->whereDate('tanggal_mulai', '<=', $tanggalTerakhir)
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai->toDateString());

        if ($adalahAdmin) {
            $userId = $request->integer('user_id');
            $timId = $request->integer('tim_id');
            $kegiatanId = $request->integer('kegiatan_id');

            if ($userId > 0) {
                $queryAgenda->where('user_id', $userId);
                $queryCuti->where('user_id', $userId);
            }

            if ($timId > 0) {
                $queryAgenda->whereHas(
                    'kegiatan',
                    fn (Builder $query) => $query->where('tim_id', $timId)
                );
            }

            if ($kegiatanId > 0) {
                $queryAgenda->where('kegiatan_id', $kegiatanId);
            }
        } else {
            $queryAgenda->where('user_id', $pengguna->id);
            $queryCuti->where('user_id', $pengguna->id);
        }

        $agendasByDate = [];
        $cutisByDate = [];

        $startLimit = $tanggalMulai->copy()->startOfDay();
        $endLimit = $tanggalSelesaiEksklusif->copy()->startOfDay()->subDay();

        foreach ($queryAgenda->get() as $agenda) {
            $detailUrl = route(
                $adalahAdmin ? 'admin.agenda.show' : 'agenda.show',
                $agenda,
                false
            );

            $itemData = [
                'id' => 'agenda-'.$agenda->id,
                'agenda_id' => $agenda->id,
                'type' => 'agenda',
                'pegawai' => $agenda->user->name,
                'nip' => $agenda->user->nip,
                'kegiatan' => $agenda->kegiatan->nama,
                'kode_kegiatan' => $agenda->kegiatan->kode,
                'tim' => $agenda->kegiatan->tim?->nama ?? '—',
                'jenis_kepentingan' => $agenda->jenisKepentingan->nama,
                'tujuan' => $agenda->tujuanLabel(),
                'tanggal_mulai' => $agenda->tanggal_mulai->format('Y-m-d'),
                'tanggal_selesai' => $agenda->tanggal_selesai->format('Y-m-d'),
                'tanggal_mulai_label' => $agenda->tanggal_mulai->translatedFormat('d F Y'),
                'tanggal_selesai_label' => $agenda->tanggal_selesai->translatedFormat('d F Y'),
                'tanggal_label' => $agenda->tanggalLabel(),
                'durasi_hari' => $agenda->durasiHari(),
                'sudah_laporan' => $agenda->sudahAdaLaporan(),
                'keterangan' => $agenda->keterangan,
                'laporan' => $agenda->laporan,
                'warna' => filled($agenda->kegiatan->warna) ? $agenda->kegiatan->warna : '#2563EB',
                'detail_url' => $detailUrl,
            ];

            $mulai = $agenda->tanggal_mulai->copy()->startOfDay();
            $selesai = $agenda->tanggal_selesai->copy()->startOfDay();

            $loopStart = $mulai->lessThan($startLimit) ? $startLimit->copy() : $mulai->copy();
            $loopEnd = $selesai->greaterThan($endLimit) ? $endLimit->copy() : $selesai->copy();

            for ($cur = $loopStart->copy(); $cur->lessThanOrEqualTo($loopEnd); $cur->addDay()) {
                $d = $cur->format('Y-m-d');
                $agendasByDate[$d][] = $itemData;
            }
        }

        foreach ($queryCuti->get() as $cuti) {
            $menungguAcc = $cuti->isMenunggu();
            $itemData = [
                'id' => 'cuti-'.$cuti->id,
                'cuti_id' => $cuti->id,
                'type' => 'cuti',
                'pegawai' => $cuti->user->name,
                'nip' => $cuti->user->nip,
                'jenis_cuti' => $cuti->jenis_cuti,
                'status' => $cuti->status ?? Cuti::STATUS_DISETUJUI,
                'status_label' => $cuti->statusLabel(),
                'tanggal_mulai' => $cuti->tanggal_mulai->format('Y-m-d'),
                'tanggal_selesai' => $cuti->tanggal_selesai->format('Y-m-d'),
                'tanggal_mulai_label' => $cuti->tanggal_mulai->translatedFormat('d F Y'),
                'tanggal_selesai_label' => $cuti->tanggal_selesai->translatedFormat('d F Y'),
                'durasi_hari' => $cuti->durasiHari(),
                'keterangan' => $cuti->keterangan,
                'warna' => $menungguAcc ? '#DC2626' : '#16A34A',
            ];

            if ($adalahAdmin) {
                $itemData['edit_url'] = route('admin.cuti.edit', $cuti, false);
            }

            $mulai = $cuti->tanggal_mulai->copy()->startOfDay();
            $selesai = $cuti->tanggal_selesai->copy()->startOfDay();

            $loopStart = $mulai->lessThan($startLimit) ? $startLimit->copy() : $mulai->copy();
            $loopEnd = $selesai->greaterThan($endLimit) ? $endLimit->copy() : $selesai->copy();

            for ($cur = $loopStart->copy(); $cur->lessThanOrEqualTo($loopEnd); $cur->addDay()) {
                $d = $cur->format('Y-m-d');
                $cutisByDate[$d][] = $itemData;
            }
        }

        $events = [];

        // Hasilkan tepat 1 badge ringkasan agenda (DL) per tanggal
        foreach ($agendasByDate as $d => $items) {
            $count = count($items);
            $nextDateStr = Carbon::parse($d)->addDay()->format('Y-m-d');
            $title = $count > 1 ? "DL (+".($count - 1).")" : "DL";
            $warna = $items[0]['warna'] ?? '#2563EB';

            $events[] = [
                'id' => 'dl-'.$d,
                'title' => $title,
                'start' => $d,
                'end' => $nextDateStr,
                'allDay' => true,
                'color' => $warna,
                'textColor' => '#FFFFFF',
                'type' => 'agenda',
                'extendedProps' => [
                    'type' => 'agenda',
                    'is_summary' => true,
                    'count' => $count,
                    'items' => $items,
                    'date_str' => $d,
                ],
            ];
        }

        // Hasilkan tepat 1 badge ringkasan cuti (CT) per tanggal
        foreach ($cutisByDate as $d => $items) {
            $count = count($items);
            $nextDateStr = Carbon::parse($d)->addDay()->format('Y-m-d');
            $title = $count > 1 ? "CT (+".($count - 1).")" : "CT";
            $adaMenungguAcc = collect($items)->contains(
                fn (array $item): bool => ($item['status'] ?? null) === Cuti::STATUS_MENUNGGU
            );
            $warnaCuti = $adaMenungguAcc ? '#DC2626' : '#16A34A';

            $events[] = [
                'id' => 'ct-'.$d,
                'title' => $title,
                'start' => $d,
                'end' => $nextDateStr,
                'allDay' => true,
                'color' => $warnaCuti,
                'textColor' => '#FFFFFF',
                'type' => 'cuti',
                'extendedProps' => [
                    'type' => 'cuti',
                    'is_summary' => true,
                    'count' => $count,
                    'items' => $items,
                    'date_str' => $d,
                ],
            ];
        }

        usort($events, function (array $a, array $b): int {
            $cmp = strcmp($a['start'], $b['start']);
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcmp($a['type'], $b['type']);
        });

        return response()->json($events);
    }

    /**
     * Normalize the exclusive FullCalendar range into application dates.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    private function rentangTanggal(KalenderEventRequest $request): array
    {
        $tanggalMulai = Carbon::parse($request->validated('start'))
            ->setTimezone((string) config('app.timezone'))
            ->startOfDay();
        $tanggalSelesai = Carbon::parse($request->validated('end'))
            ->setTimezone((string) config('app.timezone'))
            ->startOfDay();

        return [$tanggalMulai, $tanggalSelesai];
    }

    /**
     * Format an agenda into single-day FullCalendar event badges (Mode B - matrix dot / per-hari).
     *
     * @return array<int, array<string, mixed>>
     */
    private function agendaDailyEvents(Agenda $agenda, bool $adalahAdmin, Carbon $rangeStart, Carbon $rangeEndExclusive): array
    {
        $detailUrl = route(
            $adalahAdmin ? 'admin.agenda.show' : 'agenda.show',
            $agenda,
            false
        );

        $mulai = $agenda->tanggal_mulai->copy()->startOfDay();
        $selesai = $agenda->tanggal_selesai->copy()->startOfDay();

        $startLoop = $mulai->lessThan($rangeStart) ? $rangeStart->copy() : $mulai->copy();
        $endExclusive = $rangeEndExclusive->copy()->startOfDay();
        $endLoop = $selesai->greaterThanOrEqualTo($endExclusive) ? $endExclusive->copy()->subDay() : $selesai->copy();

        if ($startLoop->greaterThan($endLoop)) {
            return [];
        }

        $events = [];
        $cur = $startLoop->copy();

        while ($cur->lessThanOrEqualTo($endLoop)) {
            $dateStr = $cur->format('Y-m-d');
            $nextDateStr = $cur->copy()->addDay()->format('Y-m-d');

            $events[] = [
                'id' => 'agenda-'.$agenda->id.'-'.$dateStr,
                'title' => 'DL',
                'start' => $dateStr,
                'end' => $nextDateStr,
                'allDay' => true,
                'color' => filled($agenda->kegiatan->warna) ? $agenda->kegiatan->warna : '#2563EB',
                'textColor' => '#FFFFFF',
                'type' => 'agenda',
                'url' => $detailUrl,
                'extendedProps' => [
                    'type' => 'agenda',
                    'agenda_id' => $agenda->id,
                    'pegawai' => $agenda->user->name,
                    'nip' => $agenda->user->nip,
                    'kegiatan' => $agenda->kegiatan->nama,
                    'kode_kegiatan' => $agenda->kegiatan->kode,
                    'tim' => $agenda->kegiatan->tim?->nama ?? '—',
                    'jenis_kepentingan' => $agenda->jenisKepentingan->nama,
                    'tujuan' => $agenda->tujuanLabel(),
                    'tanggal_mulai' => $agenda->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $agenda->tanggal_selesai->format('Y-m-d'),
                    'tanggal_mulai_label' => $agenda->tanggal_mulai->translatedFormat('d F Y'),
                    'tanggal_selesai_label' => $agenda->tanggal_selesai->translatedFormat('d F Y'),
                    'tanggal_label' => $agenda->tanggalLabel(),
                    'durasi_hari' => $agenda->durasiHari(),
                    'sudah_laporan' => $agenda->sudahAdaLaporan(),
                    'keterangan' => $agenda->keterangan,
                    'laporan' => $agenda->laporan,
                    'warna' => filled($agenda->kegiatan->warna) ? $agenda->kegiatan->warna : '#2563EB',
                    'detail_url' => $detailUrl,
                ],
            ];

            $cur->addDay();
        }

        return $events;
    }

    /**
     * Format leave data into single-day FullCalendar event badges (Mode B - matrix dot / per-hari).
     *
     * @return array<int, array<string, mixed>>
     */
    private function cutiDailyEvents(Cuti $cuti, bool $adalahAdmin, Carbon $rangeStart, Carbon $rangeEndExclusive): array
    {
        $extendedProps = [
            'type' => 'cuti',
            'cuti_id' => $cuti->id,
            'pegawai' => $cuti->user->name,
            'nip' => $cuti->user->nip,
            'jenis_cuti' => $cuti->jenis_cuti,
            'tanggal_mulai' => $cuti->tanggal_mulai->format('Y-m-d'),
            'tanggal_selesai' => $cuti->tanggal_selesai->format('Y-m-d'),
            'tanggal_mulai_label' => $cuti->tanggal_mulai->translatedFormat('d F Y'),
            'tanggal_selesai_label' => $cuti->tanggal_selesai->translatedFormat('d F Y'),
            'durasi_hari' => $cuti->durasiHari(),
            'keterangan' => $cuti->keterangan,
        ];

        if ($adalahAdmin) {
            $extendedProps['edit_url'] = route('admin.cuti.edit', $cuti, false);
        }

        $mulai = $cuti->tanggal_mulai->copy()->startOfDay();
        $selesai = $cuti->tanggal_selesai->copy()->startOfDay();

        $startLoop = $mulai->lessThan($rangeStart) ? $rangeStart->copy() : $mulai->copy();
        $endExclusive = $rangeEndExclusive->copy()->startOfDay();
        $endLoop = $selesai->greaterThanOrEqualTo($endExclusive) ? $endExclusive->copy()->subDay() : $selesai->copy();

        if ($startLoop->greaterThan($endLoop)) {
            return [];
        }

        $events = [];
        $cur = $startLoop->copy();

        while ($cur->lessThanOrEqualTo($endLoop)) {
            $dateStr = $cur->format('Y-m-d');
            $nextDateStr = $cur->copy()->addDay()->format('Y-m-d');

            $events[] = [
                'id' => 'cuti-'.$cuti->id.'-'.$dateStr,
                'title' => 'CT',
                'start' => $dateStr,
                'end' => $nextDateStr,
                'allDay' => true,
                'color' => '#9CA3AF',
                'textColor' => '#FFFFFF',
                'type' => 'cuti',
                'extendedProps' => $extendedProps,
            ];

            $cur->addDay();
        }

        return $events;
    }

    /**
     * Build a compact activity label for the calendar.
     */
    private function labelKegiatan(Kegiatan $kegiatan): string
    {
        if (filled($kegiatan->kode)) {
            return (string) $kegiatan->kode;
        }

        return mb_substr($kegiatan->nama, 0, 20);
    }
}
