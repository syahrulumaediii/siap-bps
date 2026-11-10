<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\User;
use App\Notifications\AgendaReminderNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class AgendaReminderService
{
    /**
     * Pastikan pegawai menerima notifikasi pengingat untuk agenda Hari-H (hari ini) dan H-1 (besok),
     * serta kembalikan daftar agenda Hari-H & H-1 untuk ditampilkan pada pemberitahuan.
     *
     * @return array{hari_ini: Collection<int, Agenda>, besok: Collection<int, Agenda>}
     */
    public static function sinkronkanNotifikasiPegawai(User $user): array
    {
        $hariIni = Carbon::today()->toDateString();
        $besok = Carbon::tomorrow()->toDateString();

        // Agenda Hari-H (sedang berlangsung hari ini: tanggal_mulai <= hari_ini dan tanggal_selesai >= hari_ini)
        $agendaHariIni = Agenda::query()
            ->with(['kegiatan', 'kecamatan'])
            ->where('user_id', $user->id)
            ->whereDate('tanggal_mulai', '<=', $hariIni)
            ->whereDate('tanggal_selesai', '>=', $hariIni)
            ->orderBy('tanggal_mulai')
            ->get();

        // Agenda H-1 (mulai besok)
        $agendaBesok = Agenda::query()
            ->with(['kegiatan', 'kecamatan'])
            ->where('user_id', $user->id)
            ->whereDate('tanggal_mulai', $besok)
            ->orderBy('tanggal_mulai')
            ->get();

        if ($user->hasRole(Role::Pegawai) || $agendaHariIni->isNotEmpty() || $agendaBesok->isNotEmpty()) {
            // Ambil notifikasi pengingat agenda yang sudah dikirim hari ini agar tidak duplikat
            $notifHariIni = $user->notifications()
                ->whereDate('created_at', $hariIni)
                ->where('type', AgendaReminderNotification::class)
                ->get();

            foreach ($agendaHariIni as $agenda) {
                $sudahAda = $notifHariIni->contains(function ($n) use ($agenda): bool {
                    return (int) ($n->data['agenda_id'] ?? 0) === (int) $agenda->id
                        && ($n->data['jenis_reminder'] ?? '') === 'hari_ini';
                });

                if (! $sudahAda) {
                    $user->notify(new AgendaReminderNotification($agenda, 'hari_ini'));
                }
            }

            foreach ($agendaBesok as $agenda) {
                $sudahAda = $notifHariIni->contains(function ($n) use ($agenda): bool {
                    return (int) ($n->data['agenda_id'] ?? 0) === (int) $agenda->id
                        && ($n->data['jenis_reminder'] ?? '') === 'besok';
                });

                if (! $sudahAda) {
                    $user->notify(new AgendaReminderNotification($agenda, 'besok'));
                }
            }
        }

        return [
            'hari_ini' => $agendaHariIni,
            'besok' => $agendaBesok,
        ];
    }
}

