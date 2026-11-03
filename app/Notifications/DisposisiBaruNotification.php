<?php

namespace App\Notifications;

use App\Models\Disposisi;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiBaruNotification extends Notification implements ShouldQueue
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
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $surat = $this->disposisi->surat;
        $pemberi = $this->disposisi->pemberi;

        return [
            'tipe' => 'disposisi_baru',
            'disposisi_id' => $this->disposisi->id,
            'surat_id' => $surat?->id,
            'nomor_surat' => $surat?->nomor_surat ?: 'Tanpa Nomor',
            'perihal' => $surat?->perihal,
            'pemberi_nama' => $pemberi?->name,
            'instruksi' => $this->disposisi->instruksi,
            'batas_waktu' => $this->disposisi->formattedBatasWaktu(),
            'waktu' => now()->translatedFormat('d F Y, H:i'),
            'url' => route('disposisi.saya'),
            'pesan' => "Anda menerima disposisi baru dari {$pemberi?->name} untuk surat: {$surat?->perihal}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $surat = $this->disposisi->surat;
        $pemberi = $this->disposisi->pemberi;

        $mail = (new MailMessage)
            ->subject("[SiKAT BPS] Disposisi Baru dari {$pemberi?->name}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Anda telah menerima lembar disposisi surat dinas baru.")
            ->line("**Dari:** {$pemberi?->name}")
            ->line("**Perihal Surat:** {$surat?->perihal}")
            ->line("**Nomor Surat:** ".($surat?->nomor_surat ?: 'Tanpa Nomor'))
            ->line("**Instruksi:** {$this->disposisi->instruksi}");

        if ($this->disposisi->batas_waktu) {
            $mail->line("**Batas Waktu:** {$this->disposisi->formattedBatasWaktu()}");
        }

        return $mail
            ->action('Buka Disposisi Saya', route('disposisi.saya'))
            ->line('Mohon segera ditindaklanjuti sesuai instruksi yang diberikan.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $surat = $this->disposisi->surat;
        $pemberi = $this->disposisi->pemberi;
        $url = route('disposisi.saya');

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Anda menerima *Disposisi Baru* dari {$pemberi?->name}.\n";
        $msg .= "Perihal: {$surat?->perihal}\n";
        $msg .= "Instruksi: {$this->disposisi->instruksi}\n";

        if ($this->disposisi->batas_waktu) {
            $msg .= "Batas Waktu: {$this->disposisi->formattedBatasWaktu()}\n";
        }

        $msg .= "\nTindak lanjuti: {$url}";

        return $msg;
    }
}
