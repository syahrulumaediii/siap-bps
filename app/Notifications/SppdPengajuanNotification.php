<?php

namespace App\Notifications;

use App\Models\Sppd;
use App\Models\User;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SppdPengajuanNotification extends Notification
{
    use HasNotificationPreferences, Queueable;

    public function __construct(
        public readonly Sppd $sppd,
        public readonly User $pengaju,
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
        $nomor = $this->sppd->nomor_surat_tugas ?: ($this->sppd->agenda?->no_surat_tugas ?: 'SPPD #'.$this->sppd->id);
        $namaPengaju = $this->pengaju->name ?? 'Pegawai';
        $tujuan = $this->sppd->kota_tujuan ?? 'Tujuan dinas';

        return [
            'tipe' => 'sppd_pengajuan',
            'sppd_id' => $this->sppd->id,
            'nomor_sppd' => $nomor,
            'pengaju_id' => $this->pengaju->id,
            'pengaju_nama' => $namaPengaju,
            'status_baru' => 'diajukan',
            'label_status' => 'Diajukan',
            'catatan' => $this->catatan,
            'tujuan' => $tujuan,
            'tanggal_berangkat' => $this->sppd->tanggal_berangkat?->format('d/m/Y'),
            'tanggal_kembali' => $this->sppd->tanggal_kembali?->format('d/m/Y'),
            'url' => route('sppd.show', $this->sppd),
            'pesan' => "Pengajuan SPPD baru oleh {$namaPengaju} tujuan {$tujuan} ({$nomor}) menunggu verifikasi Anda.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $nomor = $this->sppd->nomor_surat_tugas ?: ($this->sppd->agenda?->no_surat_tugas ?: 'SPPD #'.$this->sppd->id);
        $namaPengaju = $this->pengaju->name ?? 'Pegawai';

        $mail = (new MailMessage)
            ->subject("[SiKAT BPS] Pengajuan SPPD Baru: {$nomor} ({$namaPengaju})")
            ->greeting("Yth. {$notifiable->name},")
            ->line('Ada pengajuan dokumen SPPD baru dari pegawai yang membutuhkan verifikasi Anda.')
            ->line("**Pegawai Pelaksana:** {$namaPengaju}")
            ->line("**Nomor SPPD / ST:** {$nomor}")
            ->line("**Kota Tujuan:** {$this->sppd->kota_tujuan}")
            ->line("**Pelaksanaan:** {$this->sppd->tanggal_berangkat?->translatedFormat('d F Y')} s.d. {$this->sppd->tanggal_kembali?->translatedFormat('d F Y')}");

        if (! empty($this->catatan)) {
            $mail->line("**Catatan Pengajuan:** {$this->catatan}");
        }

        return $mail
            ->action('Verifikasi SPPD', route('sppd.show', $this->sppd))
            ->line('Silakan periksa kelengkapan administrasi dan rincian pagu biaya SPPD tersebut.');
    }
}

