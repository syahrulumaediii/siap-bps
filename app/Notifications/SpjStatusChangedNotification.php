<?php

namespace App\Notifications;

use App\Models\Spj;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SpjStatusChangedNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Spj $spj,
        public readonly string $statusBaru,
        public readonly ?string $catatan = null,
    ) {}

    /**
     * Kategori modul notifikasi.
     */
    public function kategori(): string
    {
        return 'spj';
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $nomor = $this->spj->nomor_spj ?: 'SPJ #'.$this->spj->id;

        return [
            'tipe' => 'spj_status',
            'spj_id' => $this->spj->id,
            'nomor_spj' => $nomor,
            'status_lama' => $this->spj->getOriginal('status'),
            'status_baru' => $this->statusBaru,
            'label_status_baru' => $this->spj->labelStatus(),
            'catatan' => $this->catatan,
            'waktu_perubahan' => now()->translatedFormat('d F Y, H:i'),
            'url' => route('spj.show', $this->spj),
            'pesan' => "Status SPJ {$nomor} diperbarui menjadi: {$this->spj->labelStatus()}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $nomor = $this->spj->nomor_spj ?: 'SPJ #'.$this->spj->id;

        $mail = (new MailMessage)
            ->subject("[SiKAT BPS] Status SPJ {$nomor}: {$this->spj->labelStatus()}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Status dokumen pertanggungjawaban SPJ Anda telah diperbarui.")
            ->line("**Nomor SPJ:** {$nomor}")
            ->line("**Jenis SPJ:** {$this->spj->jenis_spj}")
            ->line("**Status Saat Ini:** {$this->spj->labelStatus()}");

        if ($this->spj->total_diajukan) {
            $mail->line("**Total Diajukan:** Rp ".number_format((float) $this->spj->total_diajukan, 0, ',', '.'));
        }

        if (! empty($this->catatan)) {
            $mail->line("**Catatan Petugas:** {$this->catatan}");
        }

        return $mail
            ->action('Lihat Detail SPJ', route('spj.show', $this->spj))
            ->line('Terima kasih atas kerja samanya dalam administrasi keuangan BPS Kabupaten Cirebon.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $nomor = $this->spj->nomor_spj ?: 'SPJ #'.$this->spj->id;
        $url = route('spj.show', $this->spj);

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Status dokumen {$nomor} telah diperbarui menjadi: *{$this->spj->labelStatus()}*.\n";

        if (! empty($this->catatan)) {
            $msg .= "Catatan: {$this->catatan}\n";
        }

        $msg .= "\nLihat rincian: {$url}";

        return $msg;
    }
}
