<?php

namespace App\Notifications;

use App\Models\Agenda;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgendaChangedNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Agenda $agenda,
        public readonly string $aksi, // 'dibuat' atau 'diubah'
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
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Baru';
        $tanggalMulai = $this->agenda->tanggal_mulai?->format('d/m/Y');
        $tanggalSelesai = $this->agenda->tanggal_selesai?->format('d/m/Y');

        return [
            'tipe' => 'agenda_changed',
            'agenda_id' => $this->agenda->id,
            'kegiatan' => $kegiatan,
            'aksi' => $this->aksi,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'lokasi' => $this->agenda->tujuanLabel(),
            'url' => route('agenda.show', $this->agenda),
            'pesan' => "Agenda kegiatan '{$kegiatan}' telah {$this->aksi} oleh Administrator untuk jadwal {$tanggalMulai} s.d. {$tanggalSelesai}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Baru';
        $tanggalMulai = $this->agenda->tanggal_mulai?->translatedFormat('d F Y');
        $tanggalSelesai = $this->agenda->tanggal_selesai?->translatedFormat('d F Y');

        return (new MailMessage)
            ->subject("[SiKAT BPS] Agenda Kegiatan {$this->aksi}: {$kegiatan}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Administrator telah **{$this->aksi}** jadwal agenda kegiatan untuk Anda.")
            ->line("**Kegiatan:** {$kegiatan}")
            ->line("**Jadwal Pelaksanaan:** {$tanggalMulai} s.d. {$tanggalSelesai}")
            ->line("**Lokasi / Tujuan:** {$this->agenda->tujuanLabel()}")
            ->action('Buka Kalender / Detail Agenda', route('agenda.show', $this->agenda))
            ->line('Silakan periksa detail agenda dan sesuaikan persiapan penugasan Anda.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Baru';
        $url = route('agenda.show', $this->agenda);
        $tgl = $this->agenda->tanggal_mulai?->translatedFormat('d M Y');

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Agenda kegiatan *{$kegiatan}* telah {$this->aksi} untuk Anda.\n";
        $msg .= "Tanggal: {$tgl}\n";
        $msg .= "Tujuan: {$this->agenda->tujuanLabel()}\n";
        $msg .= "\nLihat detail: {$url}";

        return $msg;
    }
}
