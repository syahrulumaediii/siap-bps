<?php

namespace App\Notifications;

use App\Models\Cuti;
use App\Models\User;
use App\Notifications\Concerns\HasNotificationPreferences;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PengajuanCutiNotification extends Notification
{
    use HasNotificationPreferences, Queueable;

    public readonly int $cutiId;
    public readonly string $namaPegawai;
    public readonly string $jenisCuti;
    public readonly string $tanggalMulai;
    public readonly string $tanggalSelesai;
    public readonly ?string $keterangan;

    public function __construct(Cuti $cuti, User $pemohon)
    {
        $this->cutiId = (int) $cuti->id;
        $this->namaPegawai = $pemohon->name;
        $this->jenisCuti = (string) $cuti->jenis_cuti;
        $this->tanggalMulai = $cuti->tanggal_mulai?->translatedFormat('d F Y') ?? '';
        $this->tanggalSelesai = $cuti->tanggal_selesai?->translatedFormat('d F Y') ?? '';
        $this->keterangan = $cuti->keterangan;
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
            'tipe' => 'pengajuan_cuti',
            'cuti_id' => $this->cutiId,
            'nama_pegawai' => $this->namaPegawai,
            'jenis_cuti' => $this->jenisCuti,
            'tanggal_mulai' => $this->tanggalMulai,
            'tanggal_selesai' => $this->tanggalSelesai,
            'url' => route('persetujuan-cuti.index'),
            'pesan' => "{$this->namaPegawai} mengajukan {$this->jenisCuti} ({$this->tanggalMulai} s.d. {$this->tanggalSelesai}) dan menunggu persetujuan Anda.",
        ];
    }

    /**
     * Saluran email jika diaktifkan.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pengajuan Cuti Baru: {$this->namaPegawai}")
            ->greeting("Halo {$notifiable->name},")
            ->line("Anggota tim Anda, **{$this->namaPegawai}**, telah mengajukan permohonan cuti baru.")
            ->line("**Jenis Cuti:** {$this->jenisCuti}")
            ->line("**Rentang Tanggal:** {$this->tanggalMulai} s.d. {$this->tanggalSelesai}")
            ->line("**Alasan/Keterangan:** ".($this->keterangan ?: '—'))
            ->action('Tinjau Pengajuan Cuti', route('persetujuan-cuti.index'))
            ->line('Silakan tinjau dan lakukan persetujuan atau penolakan pengajuan cuti ini.');
    }
}

