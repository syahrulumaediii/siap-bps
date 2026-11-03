<?php

namespace Tests\Feature\Agenda;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use App\Services\JadwalKonflik;
use App\Services\JadwalService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalServiceTest extends TestCase
{
    use RefreshDatabase;

    private JadwalService $service;

    private User $pegawai;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(JadwalService::class);
        $tim = Tim::factory()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim->id,
        ]);
        $this->kegiatan = Kegiatan::factory()->create([
            'tim_id' => $tim->id,
            'periode_mulai' => '2026-10-01',
            'periode_selesai' => '2026-10-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create(['is_active' => true]);
        $this->kecamatan = Kecamatan::factory()->create();
    }

    public function test_cekbentrok_agenda_mendeteksi_semua_bentuk_irisan_dan_menerima_batas_berikutnya(): void
    {
        $agenda = $this->buatAgenda('2026-10-10', '2026-10-12');

        $this->assertNotNull($this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-10',
            '2026-10-10'
        ));
        $this->assertNotNull($this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-12',
            '2026-10-14'
        ));
        $this->assertNotNull($this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-09',
            '2026-10-11'
        ));
        $this->assertNotNull($this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-09',
            '2026-10-13'
        ));
        $this->assertNull($this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-13',
            '2026-10-15'
        ));
        $this->assertNotNull($agenda->id);
    }

    public function test_cekbentrok_agenda_mengabaikan_agenda_yang_sedang_diedit(): void
    {
        $agenda = $this->buatAgenda('2026-10-10', '2026-10-12');

        $konflik = $this->service->cekBentrokAgenda(
            $this->pegawai->id,
            '2026-10-10',
            '2026-10-12',
            $agenda->id
        );

        $this->assertNull($konflik);
    }

    public function test_cekbentrok_cuti_mendeteksi_cuti_dan_dapat_mengabaikan_cuti_yang_sedang_diedit(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
        ]);

        $konflik = $this->service->cekBentrokCuti(
            $this->pegawai->id,
            '2026-10-21',
            '2026-10-23'
        );

        $this->assertNotNull($konflik);
        $this->assertSame(JadwalKonflik::JENIS_CUTI, $konflik->jenis);
        $this->assertStringContainsString('jadwal cuti pegawai', $konflik->pesan);

        $this->assertNull($this->service->cekBentrokCuti(
            $this->pegawai->id,
            '2026-10-20',
            '2026-10-22',
            $cuti->id
        ));
    }

    public function test_cekbentrok_untuk_agenda_memeriksa_agenda_dan_cuti(): void
    {
        $this->buatAgenda('2026-10-10', '2026-10-12');

        $konflik = $this->service->cekBentrokUntukAgenda(
            $this->pegawai->id,
            '2026-10-11',
            '2026-10-13'
        );

        $this->assertSame(JadwalKonflik::JENIS_AGENDA, $konflik?->jenis);
        $this->assertSame($this->kegiatan->nama, $konflik?->agenda?->kegiatan?->nama);

        Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
        ]);

        $konflikCuti = $this->service->cekBentrokUntukAgenda(
            $this->pegawai->id,
            '2026-10-21',
            '2026-10-23'
        );

        $this->assertSame(JadwalKonflik::JENIS_CUTI, $konflikCuti?->jenis);
    }

    public function test_cekbentrok_untuk_cuti_memeriksa_agenda_dan_mengabaikan_cuti_sendiri(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
        ]);
        $this->buatAgenda('2026-10-10', '2026-10-12');

        $konflikAgenda = $this->service->cekBentrokUntukCuti(
            $this->pegawai->id,
            '2026-10-11',
            '2026-10-13',
            $cuti->id
        );

        $this->assertSame(JadwalKonflik::JENIS_AGENDA, $konflikAgenda?->jenis);
        $this->assertNull($this->service->cekBentrokUntukCuti(
            $this->pegawai->id,
            '2026-10-20',
            '2026-10-22',
            $cuti->id
        ));
    }

    public function test_di_luar_periode_kegiatan_mengembalikan_warning_tanpa_menolak(): void
    {
        $this->assertTrue($this->service->diLuarPeriodeKegiatan(
            $this->kegiatan,
            '2026-09-30',
            '2026-10-02'
        ));
        $this->assertTrue($this->service->diLuarPeriodeKegiatan(
            $this->kegiatan,
            '2026-10-30',
            '2026-11-02'
        ));
        $this->assertFalse($this->service->diLuarPeriodeKegiatan(
            $this->kegiatan,
            '2026-10-01',
            '2026-10-31'
        ));
        $this->assertFalse($this->service->diLuarPeriodeKegiatan(
            $this->kegiatan,
            Carbon::parse('2026-10-05'),
            Carbon::parse('2026-10-06')
        ));
    }

    private function buatAgenda(string $mulai, string $selesai): Agenda
    {
        return Agenda::factory()->create([
            'user_id' => $this->pegawai->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ]);
    }
}
