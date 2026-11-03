<?php

namespace Tests\Feature\Rekap;

use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapDashboardPegawaiTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenis;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->tim = $this->buatTim('Tim Dashboard Pegawai');
        $this->pegawai = $this->buatPegawai('Pegawai Dashboard Sendiri', $this->tim);
        $this->pegawaiLain = $this->buatPegawai('Pegawai Dashboard Orang Lain', $this->tim);
        $this->kegiatan = $this->buatKegiatan('Kegiatan Dashboard Pegawai', $this->tim);
        $this->jenis = $this->buatJenisKepentingan();
        $this->kecamatan = $this->buatKecamatan();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_dashboard_pegawai_hanya_menampilkan_data_milik_pengguna_login(): void
    {
        $agendaTigaHari = $this->buatAgenda($this->pegawai, $this->kegiatan, '2026-10-05', '2026-10-07', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $agendaDuaHari = $this->buatAgenda($this->pegawai, $this->kegiatan, '2026-10-27', '2026-10-28', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan sudah diisi.',
        ]);
        $this->buatAgenda($this->pegawai, $this->kegiatan, '2026-09-01', '2026-09-02', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan bulan lalu.',
        ]);
        $agendaLain = $this->buatAgenda($this->pegawaiLain, $this->kegiatan, '2026-10-26', '2026-10-27', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);

        $this->buatCuti($this->pegawai, '2026-03-01', '2026-03-03');
        $cutiSendiri = $this->buatCuti($this->pegawai, '2026-11-02', '2026-11-03');
        $cutiLain = $this->buatCuti($this->pegawaiLain, '2026-10-26', '2026-10-28');

        $response = $this->actingAs($this->pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 2)
            ->assertViewHas('hariKegiatanBulanIniCount', 5)
            ->assertViewHas('hariCutiTahunIniCount', 5)
            ->assertViewHas('agendaTanpaLaporanCount', 1)
            ->assertViewHas('agendaTerdekat', function ($items) use ($agendaDuaHari, $agendaTigaHari): bool {
                return $items->pluck('id')->all() === [$agendaDuaHari->id]
                    && ! $items->contains('id', $agendaTigaHari->id);
            })
            ->assertViewHas('cutiTerdekat', function ($items) use ($cutiSendiri, $cutiLain): bool {
                return $items->pluck('id')->all() === [$cutiSendiri->id]
                    && ! $items->contains('id', $cutiLain->id);
            })
            ->assertDontSee($agendaLain->no_surat_tugas ?? 'TIDAK-ADA');
    }

    public function test_jumlah_hari_kegiatan_bulan_berjalan_dipotong_di_batas_bulan(): void
    {
        $this->buatAgenda($this->pegawai, $this->kegiatan, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawai, $this->kegiatan, '2026-10-30', '2026-11-03', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $response = $this->actingAs($this->pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 2)
            ->assertViewHas('hariKegiatanBulanIniCount', 5);
    }

    public function test_dashboard_pegawai_menyediakan_tombol_cepat_dan_empty_state_yang_benar(): void
    {
        $response = $this->actingAs($this->pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 0)
            ->assertViewHas('hariKegiatanBulanIniCount', 0)
            ->assertViewHas('hariCutiTahunIniCount', 0)
            ->assertViewHas('agendaTanpaLaporanCount', 0)
            ->assertSee('Tambah agenda')
            ->assertSee('Buka Kalender Saya')
            ->assertSee('Lihat Semua Agenda')
            ->assertSee(route('agenda.create'), false)
            ->assertSee(route('kalender.index'), false)
            ->assertSee(route('agenda.index'), false)
            ->assertSee('Belum ada agenda kegiatan. Tambahkan agenda untuk mencatat jadwal kegiatan atau perjalanan dinas Anda.');
    }
}
