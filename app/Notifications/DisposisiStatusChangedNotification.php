<?php

namespace App\Notifications;

use App\Models\Disposisi;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DisposisiStatusChangedNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Disposisi $disposisi,
        public readonly string $statusBaru,
        public readonly ?string $catatan = null,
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
        $penerima = $this->disposisi->penerima;

        return [
            'tipe' => 'disposisi_status_changed',
            'disposisi_id' => $this->disposisi->id,
            'surat_id' => $surat?->id,
            'nomor_surat' => $surat?->nomor_surat ?: 'Tanpa Nomor',
            'perihal' => $surat?->perihal,
            'penerima_nama' => $penerima?->name,
            'status_baru' => $this->statusBaru,
            'label_status_baru' => $this->disposisi->statusLabel(),
            'catatan' => $this->catatan,
            'waktu' => now()->translatedFormat('d F Y, H:i'),
            'url' => route('surat.show', $surat?->id ?? 1),
            'pesan' => "Disposisi kepada {$penerima?->name} untuk surat '{$surat?->perihal}' berstatus: {$this->disposisi->statusLabel()}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $surat = $this->disposisi->surat;
        $penerima = $this->disposisi->penerima;

        $mail = (new MailMessage)
            ->subject("[SiKAT BPS] Status Disposisi: {$this->disposisi->statusLabel()}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Progres disposisi surat telah diperbarui oleh {$penerima?->name}.")
            ->line("**Perihal Surat:** {$surat?->perihal}")
            ->line("**Status Baru:** {$this->disposisi->statusLabel()}");

        if (! empty($this->catatan)) {
            $mail->line("**Catatan Tambahan:** {$this->catatan}");
        }

        return $mail
            ->action('Lihat Detail Surat', route('surat.show', $surat?->id ?? 1))
            ->line('Terima kasih atas pemantauan tindak lanjut surat dinas ini.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $surat = $this->disposisi->surat;
        $penerima = $this->disposisi->penerima;
        $url = route('surat.show', $surat?->id ?? 1);

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Status disposisi kepada {$penerima?->name} untuk surat '{$surat?->perihal}' telah berstatus: *{$this->disposisi->statusLabel()}*.\n";

        if (! empty($this->catatan)) {
            $msg .= "Catatan: {$this->catatan}\n";
        }

        $msg .= "\nLihat rincian: {$url}";

        return $msg;
    }
}
