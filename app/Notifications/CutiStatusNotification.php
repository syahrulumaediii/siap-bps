<?php

namespace App\Notifications;

use App\Models\Cuti;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CutiStatusNotification extends Notification
{
    use HasNotificationPreferences, Queueable;

    public readonly ?int $cutiId;

    public readonly string $jenisCuti;

    public readonly ?string $tanggalMulai;

    public readonly ?string $tanggalSelesai;

    public readonly ?string $keterangan;

    public function __construct(
        Cuti $cuti,
        public readonly string $aksi, // 'dibuat', 'diubah', 'dihapus', 'disetujui', 'ditolak'
        public readonly ?string $catatan = null,
    ) {
        $this->cutiId = $cuti->id;
        $this->jenisCuti = (string) $cuti->jenis_cuti;
        $this->tanggalMulai = $cuti->tanggal_mulai?->format('d/m/Y');
        $this->tanggalSelesai = $cuti->tanggal_selesai?->format('d/m/Y');
        $this->keterangan = $catatan ?: $cuti->keterangan;
    }

    /**
     * Kategori modul notifikasi.
     */
    public function kategori(): string
    {
        return 'cuti';
    }

    /**
     * Representasi notifikasi internal (database).
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'tipe' => 'cuti_status',
            'cuti_id' => $this->cutiId,
            'jenis_cuti' => $this->jenisCuti,
            'aksi' => $this->aksi,
            'tanggal_mulai' => $this->tanggalMulai,
            'tanggal_selesai' => $this->tanggalSelesai,
            'url' => route('cuti-saya.index'),
            'pesan' => "Data cuti ({$this->jenisCuti}) Anda periode {$this->tanggalMulai} s.d. {$this->tanggalSelesai} telah {$this->aksi}.",
        ];
    }

    /**
     * Representasi notifikasi email.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("[SiKAT BPS] Data Cuti Pegawai Telah {$this->aksi}")
            ->greeting("Yth. {$notifiable->name},")
            ->line("Informasi pengajuan/pencatatan cuti Anda telah **{$this->aksi}**.")
            ->line("**Jenis Cuti:** {$this->jenisCuti}")
            ->line("**Rentang Waktu:** {$this->tanggalMulai} s.d. {$this->tanggalSelesai}")
            ->line('**Keterangan:** '.($this->keterangan ?: '-'))
            ->action('Lihat Daftar Cuti Saya', route('cuti-saya.index'))
            ->line('Terima kasih atas pemenuhan tata tertib administrasi kepegawaian BPS Kabupaten Cirebon.');
    }

    /**
     * Representasi pesan WhatsApp.
     */
    public function toWhatsApp(object $notifiable): string
    {
        $url = route('cuti-saya.index');

        $msg = "*SiKAT BPS Kabupaten Cirebon*\n";
        $msg .= "Yth. {$notifiable->name},\n\n";
        $msg .= "Data cuti *{$this->jenisCuti}* Anda telah {$this->aksi}.\n";
        $msg .= "Periode: {$this->tanggalMulai} s.d. {$this->tanggalSelesai}\n";
        $msg .= "\nLihat detail cuti: {$url}";

        return $msg;
    }
}
