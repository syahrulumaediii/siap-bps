<?php

namespace App\Notifications;

use App\Models\Disposisi;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiBatasWaktuNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Disposisi $disposisi,
    ) {}

    /**
     * Kategori modul notifikasi.
     */
    public function kategori(): string
    {
        return 'surat';
    }

    /**
     * Representasi notifikasi database.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $surat = $this->disposisi->surat;
        $tglBatas = $this->disposisi->formattedBatasWaktu();

        return [
            'tipe' => 'disposisi_batas_waktu',
            'disposisi_id' => $this->disposisi->id,
            'surat_id' => $surat?->id,
            'perihal' => $surat?->perihal,
            'batas_waktu' => $tglBatas,
            'url' => route('disposisi.saya'),
            'pesan' => "Peringatan: Batas waktu disposisi surat '{$surat?->perihal}' jatuh pada {$tglBatas}. Segera lakukan tindak lanjut.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $surat = $this->disposisi->surat;
        $tglBatas = $this->disposisi->formattedBatasWaktu();

        return (new MailMessage)
            ->subject("[SiKAT BPS] Peringatan Batas Waktu Disposisi: {$surat?->perihal}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Disposisi surat yang ditugaskan kepada Anda mendekati batas waktu penyelesaian.")
            ->line("**Perihal Surat:** {$surat?->perihal}")
            ->line("**Nomor Surat:** ".($surat?->nomor_surat ?: '-'))
            ->line("**Instruksi:** {$this->disposisi->instruksi}")
            ->line("**Batas Waktu:** {$tglBatas}")
            ->action('Buka Disposisi Saya', route('disposisi.saya'))
            ->line('Mohon segera menyelesaikan dan memperbarui status disposisi sebelum batas waktu.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $surat = $this->disposisi->surat;
        $tglBatas = $this->disposisi->formattedBatasWaktu();
        $url = route('disposisi.saya');

        $msg = "*SiKAT BPS Kabupaten Cirebon - Peringatan Batas Waktu*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Disposisi surat *{$surat?->perihal}* mendekati batas waktu (*{$tglBatas}*).\n";
        $msg .= "Instruksi: {$this->disposisi->instruksi}\n";
        $msg .= "\nTindak lanjuti: {$url}";

        return $msg;
    }
}
