<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StageThreeDashboardTest extends TestCase
{
    use RefreshDatabase;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-10-25 10:00:00'));

        $this->tim = Tim::factory()->create();
        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Dashboard',
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create(['is_active' => true]);
        $this->kecamatan = Kecamatan::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_dashboard_admin_menampilkan_statistik_agenda_dan_cuti_hari_ini(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawaiA = $this->buatPegawai('Pegawai Dashboard A');
        $pegawaiB = $this->buatPegawai('Pegawai Dashboard B');
        $pegawaiC = $this->buatPegawai('Pegawai Dashboard C');

        $agendaHariIni = $this->buatAgenda($pegawaiA, '2026-10-25', '2026-10-25', [
            'laporan' => null,
            'no_surat_tugas' => 'ST/HARI-INI/2026',
        ]);
        $this->buatAgenda($pegawaiB, '2026-10-05', '2026-10-06', [
            'laporan' => 'Laporan sudah diisi.',
            'no_surat_tugas' => 'ST/BULAN-INI/2026',
        ]);
        $agendaBulanDepan = $this->buatAgenda($pegawaiC, '2026-11-02', '2026-11-03', [
            'laporan' => null,
            'no_surat_tugas' => 'ST/BULAN-DEPAN/2026',
        ]);

        $cutiHariIni = Cuti::factory()->create([
            'user_id' => $pegawaiA->id,
            'tanggal_mulai' => '2026-10-24',
            'tanggal_selesai' => '2026-10-26',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);
        Cuti::factory()->create([
            'user_id' => $pegawaiB->id,
            'tanggal_mulai' => '2026-11-10',
            'tanggal_selesai' => '2026-11-11',
            'jenis_cuti' => 'Cuti Sakit',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 2)
            ->assertViewHas('agendaHariIniCount', 1)
            ->assertViewHas('pegawaiCutiHariIniCount', 1)
            ->assertViewHas('agendaTanpaLaporanCount', 2)
            ->assertViewHas('agendaTerdekat', function ($items) use ($agendaHariIni, $agendaBulanDepan): bool {
                return $items->pluck('id')->all() === [$agendaHariIni->id, $agendaBulanDepan->id];
            })
            ->assertViewHas('cutiTerdekat', function ($items) use ($cutiHariIni): bool {
                return $items->contains('id', $cutiHariIni->id);
            })
            ->assertSee('Agenda Bulan Ini')
            ->assertSee('Agenda Hari Ini')
            ->assertSee('Cuti Hari Ini')
            ->assertSee('Agenda Tanpa Laporan')
            ->assertSee('5 agenda terdekat')
            ->assertSee('5 cuti terdekat');
    }

    public function test_dashboard_pegawai_hanya_menghitung_agenda_dan_cuti_milik_pengguna_login(): void
    {
        $pegawai = $this->buatPegawai('Pegawai Dashboard Sendiri');
        $pegawaiLain = $this->buatPegawai('Pegawai Dashboard Lain');

        $agendaTigaHari = $this->buatAgenda($pegawai, '2026-10-05', '2026-10-07', [
            'laporan' => null,
            'no_surat_tugas' => 'ST/SENDIRI-1',
        ]);
        $agendaDuaHari = $this->buatAgenda($pegawai, '2026-10-27', '2026-10-28', [
            'laporan' => 'Laporan sudah diisi.',
            'no_surat_tugas' => 'ST/SENDIRI-2',
        ]);
        $this->buatAgenda($pegawai, '2026-09-01', '2026-09-02', [
            'no_surat_tugas' => 'ST/BULAN-LALU',
            'laporan' => 'Laporan bulan lalu sudah diisi.',
        ]);
        $this->buatAgenda($pegawaiLain, '2026-10-10', '2026-10-12', [
            'laporan' => null,
            'no_surat_tugas' => 'ST/ORANG-LAIN',
        ]);

        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-03',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);
        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2025-12-30',
            'tanggal_selesai' => '2025-12-31',
            'jenis_cuti' => 'Cuti Sakit',
        ]);
        Cuti::factory()->create([
            'user_id' => $pegawaiLain->id,
            'tanggal_mulai' => '2026-04-01',
            'tanggal_selesai' => '2026-04-05',
            'jenis_cuti' => 'Cuti Alasan Penting',
        ]);

        $response = $this->actingAs($pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 2)
            ->assertViewHas('hariKegiatanBulanIniCount', 5)
            ->assertViewHas('hariCutiTahunIniCount', 3)
            ->assertViewHas('agendaTanpaLaporanCount', 1)
            ->assertViewHas('agendaTerdekat', function ($items) use ($agendaDuaHari, $agendaTigaHari): bool {
                return $items->pluck('id')->all() === [$agendaDuaHari->id]
                    && ! $items->contains('id', $agendaTigaHari->id);
            })
            ->assertSee('Agenda Bulan Ini')
            ->assertSee('Hari Kegiatan Bulan Ini')
            ->assertSee('Hari Cuti Tahun Ini')
            ->assertSee('Agenda Belum Laporan')
            ->assertSee('Agenda terdekat');
    }

    public function test_dashboard_pegawai_menampilkan_empty_state_agenda(): void
    {
        $pegawai = $this->buatPegawai('Pegawai Tanpa Agenda');

        $response = $this->actingAs($pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaBulanIniCount', 0)
            ->assertViewHas('hariKegiatanBulanIniCount', 0)
            ->assertViewHas('hariCutiTahunIniCount', 0)
            ->assertViewHas('agendaTanpaLaporanCount', 0)
            ->assertSee('Belum ada agenda kegiatan. Tambahkan agenda untuk mencatat jadwal kegiatan atau perjalanan dinas Anda.');
    }

    public function test_daftar_agenda_dan_cuti_terdekat_di_dashboard_admin_dibatasi_lima(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 6) as $nomor) {
            $pegawai = $this->buatPegawai('Pegawai Terdekat '.$nomor);
            $this->buatAgenda($pegawai, '2026-10-30', '2026-10-30');
            Cuti::factory()->create([
                'user_id' => $pegawai->id,
                'tanggal_mulai' => '2026-10-30',
                'tanggal_selesai' => '2026-10-30',
                'jenis_cuti' => 'Cuti Tahunan',
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();

        $this->assertCount(5, $response->viewData('agendaTerdekat'));
        $this->assertCount(5, $response->viewData('cutiTerdekat'));
    }

    private function buatPegawai(string $nama): User
    {
        return User::factory()->create([
            'name' => $nama,
            'tim_id' => $this->tim->id,
            'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function buatAgenda(User $user, string $mulai, string $selesai, array $overrides = []): Agenda
    {
        return Agenda::factory()->create(array_merge([
            'user_id' => $user->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ], $overrides));
    }
}
