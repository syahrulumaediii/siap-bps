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

class RekapTujuanTest extends TestCase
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

    private Kecamatan $sumber;

    private Kecamatan $waled;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Tujuan A');
        $this->timB = $this->buatTim('Tim Tujuan B');
        $this->pegawaiA = $this->buatPegawai('Pegawai Tujuan A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Tujuan B', $this->timB);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Tujuan A', $this->timA);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Tujuan B', $this->timB);
        $this->jenisA = $this->buatJenisKepentingan('Jenis Tujuan A');
        $this->jenisB = $this->buatJenisKepentingan('Jenis Tujuan B');
        $this->sumber = $this->buatKecamatan('Sumber', '010');
        $this->waled = $this->buatKecamatan('Waled', '020');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuka_rekap_tujuan_dan_tahun_default_adalah_tahun_berjalan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan'));

        $response
            ->assertOk()
            ->assertSee('Rekap Agenda Berdasarkan Tujuan')
            ->assertViewHas('filter', fn (array $filter): bool => $filter['tahun'] === 2026);
    }

    public function test_tujuan_dikelompokkan_berdasarkan_kecamatan_luar_kabupaten_dan_tujuan_tidak_diketahui(): void
    {
        $this->buatDataTujuan();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarTujuan')->items());
        $namaTujuan = $daftar->pluck('nama_tujuan')->all();

        $this->assertContains('Sumber', $namaTujuan);
        $this->assertContains('Waled', $namaTujuan);
        $this->assertContains('Luar Kabupaten - Jakarta', $namaTujuan);
        $this->assertContains('Tujuan Tidak Diketahui', $namaTujuan);

        $sumber = $daftar->firstWhere('nama_tujuan', 'Sumber');
        $luar = $daftar->firstWhere('nama_tujuan', 'Luar Kabupaten - Jakarta');
        $tidakDiketahui = $daftar->firstWhere('nama_tujuan', 'Tujuan Tidak Diketahui');

        $this->assertSame('010', $sumber['kode_kecamatan']);
        $this->assertSame('-', $luar['kode_kecamatan']);
        $this->assertStringContainsString('tujuan_kecamatan_id='.$this->sumber->id, $sumber['lihat_url']);
        $this->assertStringContainsString('tujuan_lain=Jakarta', $luar['lihat_url']);
        $this->assertStringContainsString('tanpa_tujuan=1', $tidakDiketahui['lihat_url']);

        $this->actingAs($this->admin)
            ->get($sumber['lihat_url'])
            ->assertOk()
            ->assertViewHas('labelFilterTujuan', 'Sumber')
            ->assertViewHas('ringkasan', fn (array $ringkasan): bool => $ringkasan['total_agenda'] === 3);

        $response
            ->assertSee('Luar Kabupaten - Jakarta')
            ->assertSee('Tujuan Tidak Diketahui');
    }

    public function test_jumlah_agenda_pegawai_unik_hari_dan_persentase_tujuan_dihitung_benar(): void
    {
        $this->buatDataTujuan();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarTujuan')->items());
        $sumber = $daftar->firstWhere('nama_tujuan', 'Sumber');

        $this->assertSame(3, $sumber['jumlah_agenda']);
        $this->assertSame(2, $sumber['jumlah_pegawai']);
        $this->assertSame(4, $sumber['total_hari']);
        $this->assertSame(42.9, $sumber['persentase']);
        $this->assertSame('42,9%', $sumber['persentase_label']);

        $ringkasan = $response->viewData('ringkasan');

        $this->assertSame(4, $ringkasan['total_tujuan']);
        $this->assertSame(7, $ringkasan['total_agenda']);
        $this->assertSame(2, $ringkasan['total_pegawai']);
        $this->assertSame('Sumber', $ringkasan['tujuan_terbanyak']['nama']);
        $this->assertSame(3, $ringkasan['tujuan_terbanyak']['jumlah']);
    }

    public function test_tujuan_diurutkan_berdasarkan_jumlah_agenda_terbanyak(): void
    {
        $this->buatDataTujuan();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarTujuan')->items());

        $this->assertSame('Sumber', $daftar[0]['nama_tujuan']);
        $this->assertSame('Luar Kabupaten - Jakarta', $daftar[1]['nama_tujuan']);
        $this->assertSame('Tujuan Tidak Diketahui', $daftar[2]['nama_tujuan']);
        $this->assertSame('Waled', $daftar[3]['nama_tujuan']);
    }

    public function test_filter_tujuan_berdasarkan_tahun_bulan_tim_kegiatan_dan_jenis_kepentingan(): void
    {
        $this->buatDataTujuan();

        $this->actingAs($this->admin);

        $this->assertFilterTujuan(['tahun' => 2026, 'bulan' => 10], 7);
        $this->assertFilterTujuan(['bulan' => 10, 'tim_id' => $this->timA->id], 6);
        $this->assertFilterTujuan(['bulan' => 10, 'kegiatan_id' => $this->kegiatanB->id], 1);
        $this->assertFilterTujuan(['bulan' => 10, 'jenis_kepentingan_id' => $this->jenisB->id], 1);
        $this->assertFilterTujuan(['bulan' => 11], 0);
        $this->assertFilterTujuan(['tahun' => 2025], 0);
    }

    public function test_total_hari_tujuan_dipotong_sesuai_periode_bulan(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->sumber->id,
            'tujuan_lain' => null,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $daftar = collect($response->viewData('daftarTujuan')->items());

        $this->assertSame(3, $daftar->firstWhere('nama_tujuan', 'Sumber')['total_hari']);
    }

    private function buatDataTujuan(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-05', '2026-10-06', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->sumber->id,
            'tujuan_lain' => null,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-07', '2026-10-07', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->sumber->id,
            'tujuan_lain' => null,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanA, '2026-10-08', '2026-10-08', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->sumber->id,
            'tujuan_lain' => null,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-10', '2026-10-11', [
            'jenis_kepentingan_id' => $this->jenisB->id,
            'kecamatan_id' => $this->waled->id,
            'tujuan_lain' => null,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-12', '2026-10-12', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => null,
            'tujuan_lain' => 'Jakarta',
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanA, '2026-10-13', '2026-10-13', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => null,
            'tujuan_lain' => 'Jakarta',
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-14', '2026-10-14', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => null,
            'tujuan_lain' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     */
    private function assertFilterTujuan(array $filter, int $jumlah): void
    {
        $response = $this->get(route('admin.rekap.tujuan', $filter));

        $response->assertOk();
        $this->assertSame($jumlah, $response->viewData('ringkasan')['total_agenda']);
    }
}
