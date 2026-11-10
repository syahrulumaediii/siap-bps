<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Cuti;
use Carbon\Carbon;

final readonly class JadwalKonflik
{
    public const JENIS_AGENDA = 'agenda';

    public const JENIS_CUTI = 'cuti';

    /**
     * @param  'agenda'|'cuti'  $jenis
     */
    public function __construct(
        public string $jenis,
        public ?Agenda $agenda,
        public ?Cuti $cuti,
        public Carbon $tanggalMulai,
        public Carbon $tanggalSelesai,
        public string $pesan,
    ) {
        //
    }

    /**
     * Magic getter for property aliases like deskripsi.
     */
    public function __get(string $name): mixed
    {
        if ($name === 'deskripsi') {
            return $this->pesan;
        }

        return null;
    }

    /**
     * Build a conflict object from an existing agenda.
     */
    public static function dariAgenda(Agenda $agenda): self
    {
        $agenda->loadMissing('kegiatan');

        $tanggalMulai = Carbon::parse($agenda->tanggal_mulai)->startOfDay();
        $tanggalSelesai = Carbon::parse($agenda->tanggal_selesai)->startOfDay();
        $rentang = self::formatRentangTanggal($tanggalMulai, $tanggalSelesai);

        return new self(
            self::JENIS_AGENDA,
            $agenda,
            null,
            $tanggalMulai,
            $tanggalSelesai,
            "{$rentang} sudah digunakan untuk kegiatan {$agenda->kegiatan->nama}.",
        );
    }

    /**
     * Build a conflict object from existing leave data.
     */
    public static function dariCuti(Cuti $cuti): self
    {
        $tanggalMulai = Carbon::parse($cuti->tanggal_mulai)->startOfDay();
        $tanggalSelesai = Carbon::parse($cuti->tanggal_selesai)->startOfDay();
        $rentang = self::formatRentangTanggal($tanggalMulai, $tanggalSelesai);

        return new self(
            self::JENIS_CUTI,
            null,
            $cuti,
            $tanggalMulai,
            $tanggalSelesai,
            "{$rentang} merupakan jadwal cuti pegawai.",
        );
    }

    /**
     * Format a conflict date range in Indonesian.
     */
    private static function formatRentangTanggal(Carbon $tanggalMulai, Carbon $tanggalSelesai): string
    {
        if ($tanggalMulai->isSameDay($tanggalSelesai)) {
            return 'Tanggal '.$tanggalMulai->translatedFormat('j F Y');
        }

        return 'Tanggal '.$tanggalMulai->translatedFormat('j F Y')
            .' sampai '
            .$tanggalSelesai->translatedFormat('j F Y');
    }
}
