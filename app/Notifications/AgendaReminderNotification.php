<?php

namespace App\Notifications;

use App\Models\Agenda;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgendaReminderNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Agenda $agenda,
        public readonly string $waktuReminder = 'besok',
    ) {}

    /**
     * Kategori modul notifikasi.
     */
    public function kategori(): string
    {
        return 'agenda';
    }

    /**
     * Representasi notifikasi internal (database).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Lapangan';
        $tanggalMulai = $this->agenda->tanggal_mulai?->format('d/m/Y');

        return [
            'tipe' => 'agenda_reminder',
            'agenda_id' => $this->agenda->id,
            'kegiatan' => $kegiatan,
            'tanggal_mulai' => $tanggalMulai,
            'lokasi' => $this->agenda->tujuanLabel(),
            'url' => route('agenda.show', $this->agenda),
            'pesan' => "Pengingat: Agenda '{$kegiatan}' akan dilaksanakan {$this->waktuReminder} ({$tanggalMulai}) di {$this->agenda->tujuanLabel()}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Lapangan';
        $tanggalMulai = $this->agenda->tanggal_mulai?->translatedFormat('d F Y');

        return (new MailMessage)
            ->subject("[SiKAT BPS] Pengingat Jadwal Kegiatan: {$kegiatan}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Ini adalah pengingat otomatis untuk agenda kegiatan Anda yang akan berlangsung **{$this->waktuReminder}**.")
            ->line("**Kegiatan:** {$kegiatan}")
            ->line("**Tanggal:** {$tanggalMulai}")
            ->line("**Tujuan:** {$this->agenda->tujuanLabel()}")
            ->action('Lihat Detail Agenda', route('agenda.show', $this->agenda))
            ->line('Semoga pelaksanaan kegiatan berjalan lancar dan sukses.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Lapangan';
        $url = route('agenda.show', $this->agenda);
        $tgl = $this->agenda->tanggal_mulai?->translatedFormat('d M Y');

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Pengingat: Agenda kegiatan *{$kegiatan}* akan dilaksanakan {$this->waktuReminder} ({$tgl}).\n";
        $msg .= "Tujuan: {$this->agenda->tujuanLabel()}\n";
        $msg .= "\nLihat jadwal: {$url}";

        return $msg;
    }
}
