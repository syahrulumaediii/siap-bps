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

class RekapJenisKepentinganTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    private User $admin;

    private Tim $timA;

    private Tim $timB;

    private User $pegawaiA;

    private User $pegawaiB;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenisA;

    private JenisKepentingan $jenisB;

    private JenisKepentingan $jenisTanpaAgenda;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Jenis A');
        $this->timB = $this->buatTim('Tim Jenis B');
        $this->pegawaiA = $this->buatPegawai('Pegawai Jenis A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Jenis B', $this->timB);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Jenis A', $this->timA);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Jenis B', $this->timB);
        $this->jenisA = $this->buatJenisKepentingan('Dalam Kota', true);
        $this->jenisB = $this->buatJenisKepentingan('Luar Kota Historis', false);
        $this->jenisTanpaAgenda = $this->buatJenisKepentingan('Tanpa Agenda', true);
        $this->kecamatan = $this->buatKecamatan();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuka_rekap_jenis_kepentingan_dan_tahun_default_adalah_tahun_berjalan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan'));

        $response
            ->assertOk()
            ->assertSee('Rekap Berdasarkan Jenis Kepentingan')
            ->assertViewHas('filter', fn (array $filter): bool => $filter['tahun'] === 2026);
    }

    public function test_jenis_kepentingan_dikelompokkan_termasuk_jenis_nonaktif_yang_memiliki_agenda(): void
    {
        $this->buatDataJenis();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarJenisKepentingan')->items());

        $this->assertSame(
            ['Dalam Kota', 'Luar Kota Historis'],
            $daftar->pluck('nama')->all()
        );

        $jenisA = $daftar->firstWhere('nama', 'Dalam Kota');
        $jenisB = $daftar->firstWhere('nama', 'Luar Kota Historis');

        $this->assertTrue($jenisA['status_aktif']);
        $this->assertFalse($jenisB['status_aktif']);
        $this->assertStringContainsString('jenis_kepentingan_id='.$this->jenisA->id, $jenisA['lihat_url']);

        $response
            ->assertSee('Luar Kota Historis')
            ->assertSee('Nonaktif');
    }

    public function test_jumlah_agenda_pegawai_unik_hari_dan_persentase_jenis_dihitung_benar(): void
    {
        $this->buatDataJenis();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarJenisKepentingan')->items());
        $jenisA = $daftar->firstWhere('nama', 'Dalam Kota');
        $jenisB = $daftar->firstWhere('nama', 'Luar Kota Historis');

        $this->assertSame(3, $jenisA['jumlah_agenda']);
        $this->assertSame(2, $jenisA['jumlah_pegawai']);
        $this->assertSame(4, $jenisA['total_hari']);
        $this->assertSame(75.0, $jenisA['persentase']);
        $this->assertSame('75,0%', $jenisA['persentase_label']);

        $this->assertSame(1, $jenisB['jumlah_agenda']);
        $this->assertSame(1, $jenisB['jumlah_pegawai']);
        $this->assertSame(2, $jenisB['total_hari']);
        $this->assertSame(25.0, $jenisB['persentase']);

        $ringkasan = $response->viewData('ringkasan');

        $this->assertSame(2, $ringkasan['total_jenis']);
        $this->assertSame(4, $ringkasan['total_agenda']);
        $this->assertSame(2, $ringkasan['total_pegawai']);
        $this->assertSame('Dalam Kota', $ringkasan['jenis_terbanyak']['nama']);
        $this->assertSame(3, $ringkasan['jenis_terbanyak']['jumlah']);
    }

    public function test_hasil_jenis_kepentingan_diurutkan_dari_jumlah_agenda_terbanyak(): void
    {
        $this->buatDataJenis();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarJenisKepentingan')->items());

        $this->assertSame(['Dalam Kota', 'Luar Kota Historis'], $daftar->pluck('nama')->all());
    }

    public function test_filter_jenis_kepentingan_berdasarkan_tahun_bulan_tim_kegiatan_dan_pegawai(): void
    {
        $this->buatDataJenis();

        $this->actingAs($this->admin);

        $this->assertFilterJenis(['tahun' => 2026, 'bulan' => 10], 4);
        $this->assertFilterJenis(['bulan' => 10, 'tim_id' => $this->timA->id], 3);
        $this->assertFilterJenis(['bulan' => 10, 'kegiatan_id' => $this->kegiatanB->id], 1);
        $this->assertFilterJenis(['bulan' => 10, 'pegawai_id' => $this->pegawaiB->id], 1);
        $this->assertFilterJenis(['bulan' => 11], 0);
        $this->assertFilterJenis(['tahun' => 2025], 0);
    }

    public function test_tanpa_agenda_menghasilkan_ringkasan_nol_tanpa_error(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan', [
            'tahun' => 2025,
        ]));

        $response->assertOk();

        $ringkasan = $response->viewData('ringkasan');

        $this->assertSame(0, $ringkasan['total_jenis']);
        $this->assertSame(0, $ringkasan['total_agenda']);
        $this->assertSame(0, $ringkasan['total_pegawai']);
        $this->assertNull($ringkasan['jenis_terbanyak']);
        $this->assertTrue($response->viewData('daftarJenisKepentingan')->isEmpty());
    }

    private function buatDataJenis(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-05', '2026-10-06', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanA, '2026-10-07', '2026-10-07', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanB, '2026-10-10', '2026-10-11', [
            'jenis_kepentingan_id' => $this->jenisB->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-12', '2026-10-12', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     */
    private function assertFilterJenis(array $filter, int $jumlah): void
    {
        $response = $this->get(route('admin.rekap.jenis-kepentingan', $filter));

        $response->assertOk();
        $this->assertSame($jumlah, $response->viewData('ringkasan')['total_agenda']);
    }
}
