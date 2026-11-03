<?php

namespace App\Notifications;

use App\Models\Sppd;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SppdStatusNotification extends Notification implements ShouldQueue
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Sppd $sppd,
        public readonly string $statusBaru,
        public readonly ?string $catatan = null,
    ) {
    }

    /**
     * Kategori modul notifikasi untuk preferensi pengguna.
     */
    public function kategori(): string
    {
        return 'sppd';
    }

    /**
     * Representasi notifikasi database (internal).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $nomor = $this->sppd->nomor_sppd ?: 'SPPD #'.$this->sppd->id;

        return [
            'tipe' => 'sppd_status',
            'sppd_id' => $this->sppd->id,
            'nomor_sppd' => $nomor,
            'status_baru' => $this->statusBaru,
            'label_status' => $this->sppd->statusLabel(),
            'catatan' => $this->catatan,
            'tujuan' => $this->sppd->kota_tujuan,
            'tanggal_berangkat' => $this->sppd->tanggal_berangkat?->format('d/m/Y'),
            'tanggal_kembali' => $this->sppd->tanggal_kembali?->format('d/m/Y'),
            'url' => route('sppd.show', $this->sppd),
            'pesan' => "Status {$nomor} diperbarui menjadi: {$this->sppd->statusLabel()}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $nomor = $this->sppd->nomor_sppd ?: 'SPPD #'.$this->sppd->id;

        $mail = (new MailMessage)
            ->subject("[SiKAT BPS] Status {$nomor}: {$this->sppd->statusLabel()}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Dokumen Surat Perintah Perjalanan Dinas (SPPD) Anda telah diperbarui statusnya.")
            ->line("**Nomor SPPD:** {$nomor}")
            ->line("**Kota Tujuan:** {$this->sppd->kota_tujuan}")
            ->line("**Pelaksanaan:** {$this->sppd->tanggal_berangkat?->translatedFormat('d F Y')} s.d. {$this->sppd->tanggal_kembali?->translatedFormat('d F Y')}")
            ->line("**Status Saat Ini:** {$this->sppd->statusLabel()}");

        if (! empty($this->catatan)) {
            $mail->line("**Catatan / Keterangan:** {$this->catatan}");
        }

        return $mail
            ->action('Buka Dokumen SPPD', route('sppd.show', $this->sppd))
            ->line('Terima kasih atas kerja sama dan kedisiplinan administrasi perjalanan dinas Anda.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $nomor = $this->sppd->nomor_sppd ?: 'SPPD #'.$this->sppd->id;
        $url = route('sppd.show', $this->sppd);

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Status dokumen {$nomor} Anda diperbarui menjadi: *{$this->sppd->statusLabel()}*.\n";
        $msg .= "Tujuan: {$this->sppd->kota_tujuan}\n";

        if (! empty($this->catatan)) {
            $msg .= "Catatan: {$this->catatan}\n";
        }

        $msg .= "\nLihat rincian: {$url}";

        return $msg;
    }
}
