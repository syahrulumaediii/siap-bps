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

class RekapDashboardAdminTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    private User $admin;

    private Tim $timA;

    private Tim $timB;

    private User $pegawaiA;

    private User $pegawaiB;

    private User $pegawaiNonaktif;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenis;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Dashboard A', '#2563EB');
        $this->timB = $this->buatTim('Tim Dashboard B', '#F97316');
        $this->pegawaiA = $this->buatPegawai('Pegawai Dashboard A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Dashboard B', $this->timB);
        $this->pegawaiNonaktif = $this->buatPegawai('Pegawai Nonaktif Dashboard', $this->timB, [
            'is_active' => false,
        ]);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Dashboard A', $this->timA);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Dashboard B', $this->timB);
        $this->jenis = $this->buatJenisKepentingan('Dalam Kota');
        $this->kecamatan = $this->buatKecamatan();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_dashboard_admin_menampilkan_enam_statistik_operasional_dengan_benar(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-05', '2026-10-07', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-25', '2026-10-25', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan lengkap.',
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2025-10-10', '2025-10-10', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);

        $this->buatCuti($this->pegawaiA, '2026-10-24', '2026-10-26');
        $this->buatCuti($this->pegawaiA, '2026-10-25', '2026-10-25');
        $this->buatCuti($this->pegawaiB, '2026-10-25', '2026-10-27');

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('employeeCount', 2)
            ->assertViewHas('agendaBulanIniCount', 3)
            ->assertViewHas('agendaHariIniCount', 1)
            ->assertViewHas('pegawaiCutiHariIniCount', 2)
            ->assertViewHas('agendaTanpaLaporanCount', 3)
            ->assertViewHas('totalHariKegiatanBulanIniCount', 7)
            ->assertSee('Total Pegawai Aktif')
            ->assertSee('Agenda Bulan Ini')
            ->assertSee('Agenda Hari Ini')
            ->assertSee('Pegawai Sedang Cuti Hari Ini')
            ->assertSee('Agenda Tanpa Laporan')
            ->assertSee('Total Hari Kegiatan');
    }

    public function test_total_hari_kegiatan_bulan_berjalan_dipotong_di_batas_bulan(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-30', '2026-11-03', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('totalHariKegiatanBulanIniCount', 5);
    }

    public function test_grafik_agenda_per_bulan_selalu_memiliki_dua_belas_data_dan_tim_tanpa_agenda_tampil_nol(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-01-10', '2026-01-10', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-02-10', '2026-02-10', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-02-11', '2026-02-11', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-12-01', '2026-12-01', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2025-03-01', '2025-03-01', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard', ['tahun' => 2026]));

        $response->assertOk()->assertViewHas('tahunGrafik', 2026);

        $grafikBulan = $response->viewData('grafikAgendaPerBulan');
        $grafikTim = collect($response->viewData('grafikAgendaPerTim'));

        $this->assertCount(12, $grafikBulan);
        $this->assertSame(1, $grafikBulan[0]['jumlah']);
        $this->assertSame(2, $grafikBulan[1]['jumlah']);
        $this->assertSame(0, $grafikBulan[2]['jumlah']);
        $this->assertSame(1, $grafikBulan[11]['jumlah']);
        $this->assertSame(0, $grafikTim->firstWhere('tim_id', $this->timB->id)['jumlah']);
        $this->assertSame(4, $grafikTim->firstWhere('tim_id', $this->timA->id)['jumlah']);
    }

    public function test_daftar_agenda_dan_cuti_terdekat_terurut_dan_agenda_tanpa_laporan_hanya_yang_kosong(): void
    {
        $agendaBerlangsung = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-20', '2026-10-26', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $agendaHariIni = $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-25', '2026-10-25', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $agendaDepan = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-28', '2026-10-29', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Sudah ada laporan.',
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-01', '2026-10-02', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $this->buatCuti($this->pegawaiA, '2026-10-24', '2026-10-25');
        $this->buatCuti($this->pegawaiB, '2026-10-23', '2026-10-26');
        $this->buatCuti($this->pegawaiA, '2026-10-20', '2026-10-21');

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('agendaTerdekat', function ($items) use ($agendaBerlangsung, $agendaHariIni, $agendaDepan): bool {
                return $items->pluck('id')->all() === [
                    $agendaBerlangsung->id,
                    $agendaHariIni->id,
                    $agendaDepan->id,
                ];
            })
            ->assertViewHas('cutiTerdekat', function ($items): bool {
                return $items->pluck('tanggal_mulai')->map->toDateString()->all() === [
                    '2026-10-23',
                    '2026-10-24',
                ];
            })
            ->assertViewHas('agendaTanpaLaporanTerbaru', function ($items): bool {
                return $items->count() === 3
                    && $items->every(fn ($agenda): bool => blank($agenda->laporan));
            })
            ->assertSee('5 agenda terdekat')
            ->assertSee('5 cuti terdekat')
            ->assertSee('5 agenda terbaru tanpa laporan');
    }

    public function test_daftar_agenda_tanpa_laporan_di_dashboard_dibatasi_lima(): void
    {
        foreach (range(1, 6) as $nomor) {
            $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT), '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT), [
                'jenis_kepentingan_id' => $this->jenis->id,
                'kecamatan_id' => $this->kecamatan->id,
                'laporan' => null,
            ]);
        }

        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $this->assertCount(5, $response->viewData('agendaTanpaLaporanTerbaru'));
    }
}
