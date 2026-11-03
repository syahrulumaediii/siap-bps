<?php

namespace App\Console\Commands;

use App\Models\Agenda;
use App\Models\Disposisi;
use App\Models\Spj;
use App\Notifications\AgendaReminderNotification;
use App\Notifications\DisposisiBatasWaktuNotification;
use App\Notifications\SpjStatusChangedNotification;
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
    protected $description = 'Kirim notifikasi pengingat H-1 agenda, batas waktu disposisi surat, dan SPJ yang memerlukan tindak lanjut.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $besok = Carbon::tomorrow()->toDateString();

        // 1. Pengingat Agenda H-1
        $agendas = Agenda::query()
            ->with(['user', 'kegiatan', 'kecamatan'])
            ->whereDate('tanggal_mulai', $besok)
            ->get();

        $countAgenda = 0;
        foreach ($agendas as $agenda) {
            if ($agenda->user) {
                $agenda->user->notify(new AgendaReminderNotification($agenda, 'besok'));
                $countAgenda++;
            }
        }

        // 2. Pengingat Disposisi Mendekati Batas Waktu (dalam 2 hari ke depan dan belum selesai)
        $duaHariLagi = Carbon::now()->addDays(2)->endOfDay();
        $disposisis = Disposisi::query()
            ->with(['penerima', 'surat'])
            ->whereNotIn('status', [Disposisi::STATUS_SELESAI, Disposisi::STATUS_DITOLAK])
            ->whereNotNull('batas_waktu')
            ->whereDate('batas_waktu', '<=', $duaHariLagi)
            ->get();

        $countDisposisi = 0;
        foreach ($disposisis as $disposisi) {
            if ($disposisi->penerima) {
                $disposisi->penerima->notify(new DisposisiBatasWaktuNotification($disposisi));
                $countDisposisi++;
            }
        }

        // 3. Pengingat SPJ yang belum selesai (perlu revisi atau tertahan > 3 hari)
        $batasSpj = Carbon::now()->subDays(3);
        $spjList = Spj::query()
            ->with(['pembuat', 'currentHandler'])
            ->whereIn('status', [
                Spj::STATUS_PERLU_REVISI,
                Spj::STATUS_DIAJUKAN,
                Spj::STATUS_DOKUMEN_DIPERIKSA,
                Spj::STATUS_PROSES_PENCAIRAN,
            ])
            ->where('updated_at', '<=', $batasSpj)
            ->get();

        $countSpj = 0;
        foreach ($spjList as $spj) {
            $targetUser = $spj->status === Spj::STATUS_PERLU_REVISI
                ? $spj->pembuat
                : ($spj->currentHandler ?? $spj->pembuat);

            if ($targetUser) {
                $targetUser->notify(new SpjStatusChangedNotification(
                    $spj,
                    $spj->status,
                    'Pengingat otomatis: Dokumen SPJ menunggu tindak lanjut penyelesaian.'
                ));
                $countSpj++;
            }
        }

        $this->info("Pengingat terkirim: {$countAgenda} agenda, {$countDisposisi} disposisi, dan {$countSpj} SPJ.");

        return self::SUCCESS;
    }
}
