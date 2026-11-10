<?php

namespace App\Console\Commands;

use App\Models\Agenda;
use App\Notifications\AgendaReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class KirimNotifikasiPengingatCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sikat:kirim-pengingat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim notifikasi pengingat H-1 dan Hari-H agenda kegiatan.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hariIni = Carbon::today()->toDateString();
        $besok = Carbon::tomorrow()->toDateString();

        // 1a. Pengingat Agenda Hari-H (hari ini)
        $agendasHariIni = Agenda::query()
            ->with(['user', 'kegiatan', 'kecamatan'])
            ->whereDate('tanggal_mulai', '<=', $hariIni)
            ->whereDate('tanggal_selesai', '>=', $hariIni)
            ->get();

        $countAgenda = 0;
        foreach ($agendasHariIni as $agenda) {
            if ($agenda->user) {
                $agenda->user->notify(new AgendaReminderNotification($agenda, 'hari_ini'));
                $countAgenda++;
            }
        }

        // 1b. Pengingat Agenda H-1 (besok)
        $agendas = Agenda::query()
            ->with(['user', 'kegiatan', 'kecamatan'])
            ->whereDate('tanggal_mulai', $besok)
            ->get();

        foreach ($agendas as $agenda) {
            if ($agenda->user) {
                $agenda->user->notify(new AgendaReminderNotification($agenda, 'besok'));
                $countAgenda++;
            }
        }

        $this->info("Pengingat terkirim: {$countAgenda} agenda.");

        return self::SUCCESS;
    }
}
