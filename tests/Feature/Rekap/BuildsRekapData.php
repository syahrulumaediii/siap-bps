<?php

namespace Tests\Feature\Rekap;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;

trait BuildsRekapData
{
    protected function buatTim(string $nama = 'Tim Rekap', string $warna = '#2563EB'): Tim
    {
        return Tim::factory()->create([
            'nama' => $nama,
            'warna' => $warna,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function buatPegawai(string $nama, ?Tim $tim = null, array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'name' => $nama,
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim?->id,
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function buatKegiatan(string $nama, Tim $tim, array $overrides = []): Kegiatan
    {
        return Kegiatan::factory()->create(array_merge([
            'nama' => $nama,
            'tim_id' => $tim->id,
            'tahun' => 2026,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ], $overrides));
    }

    protected function buatJenisKepentingan(
        string $nama = 'Dalam Kota',
        bool $isActive = true
    ): JenisKepentingan {
        return JenisKepentingan::factory()->create([
            'nama' => $nama,
            'is_active' => $isActive,
        ]);
    }

    protected function buatKecamatan(string $nama = 'Sumber', string $kode = '010'): Kecamatan
    {
        return Kecamatan::factory()->create([
            'nama' => $nama,
            'kode' => $kode,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function buatAgenda(
        User $pegawai,
        Kegiatan $kegiatan,
        string $mulai,
        string $selesai,
        array $overrides = []
    ): Agenda {
        return Agenda::factory()->create(array_merge([
            'user_id' => $pegawai->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => JenisKepentingan::factory(),
            'kecamatan_id' => Kecamatan::factory(),
            'tujuan_lain' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'laporan' => null,
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function buatCuti(
        User $pegawai,
        string $mulai,
        string $selesai,
        array $overrides = []
    ): Cuti {
        return Cuti::factory()->create(array_merge([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => null,
        ], $overrides));
    }
}
