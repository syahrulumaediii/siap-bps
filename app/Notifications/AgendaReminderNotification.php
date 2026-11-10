<?php

namespace App\Notifications;

use App\Models\Agenda;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AgendaReminderNotification extends Notification
{
    use HasNotificationPreferences;

    /**
     * @param  string  $waktuReminder  'hari_ini' (Hari-H) atau 'besok' (H-1)
     */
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
        $tanggalMulai = $this->agenda->tanggal_mulai?->translatedFormat('d M Y');
        $lokasi = $this->agenda->tujuanLabel();
        $isHariH = $this->waktuReminder === 'hari_ini';

        $pesan = $isHariH
            ? "Pengingat Hari-H: Agenda \"{$kegiatan}\" dilaksanakan HARI INI ({$tanggalMulai}) di {$lokasi}. Jangan lupa dokumentasi & laporan kegiatan!"
            : "Pengingat H-1: Agenda \"{$kegiatan}\" akan dilaksanakan BESOK ({$tanggalMulai}) di {$lokasi}. Pastikan Surat Tugas & persiapan sudah lengkap!";

        return [
            'tipe' => 'agenda_reminder',
            'jenis_reminder' => $this->waktuReminder,
            'label_reminder' => $isHariH ? 'HARI-H (Hari Ini)' : 'H-1 (Besok)',
            'agenda_id' => $this->agenda->id,
            'kegiatan' => $kegiatan,
            'tanggal_mulai' => $this->agenda->tanggal_mulai?->format('Y-m-d'),
            'lokasi' => $lokasi,
            'url' => route('agenda.show', $this->agenda),
            'pesan' => $pesan,
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $kegiatan = $this->agenda->kegiatan?->nama ?: 'Kegiatan Lapangan';
        $tanggalMulai = $this->agenda->tanggal_mulai?->translatedFormat('d F Y');
        $labelWaktu = $this->waktuReminder === 'hari_ini' ? 'HARI INI (Hari-H)' : 'BESOK (H-1)';

        return (new MailMessage)
            ->subject("[SiKAT BPS] Pengingat {$labelWaktu}: {$kegiatan}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Ini adalah pengingat otomatis untuk agenda kegiatan Anda yang berlangsung **{$labelWaktu}**.")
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
        $labelWaktu = $this->waktuReminder === 'hari_ini' ? 'HARI INI (Hari-H)' : 'BESOK (H-1)';

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Pengingat {$labelWaktu}: Agenda kegiatan *{$kegiatan}* dilaksanakan pada {$tgl}.\n";
        $msg .= "Tujuan: {$this->agenda->tujuanLabel()}\n";
        $msg .= "\nLihat jadwal: {$url}";

        return $msg;
    }
}
