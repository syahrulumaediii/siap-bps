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

class RekapPegawaiTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    private User $admin;

    private Tim $timA;

    private User $pegawaiA;

    private User $pegawaiTanpaTim;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenisA;

    private JenisKepentingan $jenisB;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Pegawai A');
        $this->pegawaiA = $this->buatPegawai('Pegawai Rekap Utama', $this->timA);
        $this->pegawaiTanpaTim = $this->buatPegawai('Pegawai Tanpa Tim', null);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Pegawai A', $this->timA);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Pegawai B', $this->timA);
        $this->jenisA = $this->buatJenisKepentingan('Jenis Pegawai A');
        $this->jenisB = $this->buatJenisKepentingan('Jenis Pegawai B');
        $this->kecamatan = $this->buatKecamatan();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuka_rekap_pegawai(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai'));

        $response
            ->assertOk()
            ->assertSee('Rekap Agenda per Pegawai')
            ->assertViewHas('filter', fn (array $filter): bool => $filter['tahun'] === 2026);
    }

    public function test_rekap_pegawai_menghitung_ringkasan_dan_pegawai_dengan_agenda_terbanyak(): void
    {
        $this->buatDataDasar();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $ringkasan = $response->viewData('ringkasan');

        $this->assertSame(3, $ringkasan['total_agenda']);
        $this->assertSame(2, $ringkasan['total_pegawai']);
        $this->assertSame(6, $ringkasan['total_hari']);
        $this->assertSame('Pegawai Rekap Utama', $ringkasan['pegawai_terbanyak']['nama']);
        $this->assertSame(2, $ringkasan['pegawai_terbanyak']['jumlah']);
    }

    public function test_pegawai_tanpa_tim_ditampilkan_sebagai_belum_ditentukan(): void
    {
        $this->buatDataDasar();

        $this->actingAs($this->admin)
            ->get(route('admin.rekap.pegawai', ['tahun' => 2026, 'bulan' => 10]))
            ->assertOk()
            ->assertSee('Pegawai Tanpa Tim')
            ->assertSee('Belum ditentukan');
    }

    public function test_filter_rekap_pegawai_berdasarkan_tahun_bulan_pegawai_tim_kegiatan_dan_jenis(): void
    {
        $this->buatDataDasar();

        $this->actingAs($this->admin);

        $this->assertFilterPegawai(['bulan' => 10], 3);
        $this->assertFilterPegawai(['bulan' => 10, 'tim_id' => $this->timA->id], 2);
        $this->assertFilterPegawai(['bulan' => 10, 'pegawai_id' => $this->pegawaiTanpaTim->id], 1);
        $this->assertFilterPegawai(['bulan' => 10, 'kegiatan_id' => $this->kegiatanB->id], 1);
        $this->assertFilterPegawai(['bulan' => 10, 'jenis_kepentingan_id' => $this->jenisA->id], 2);
        $this->assertFilterPegawai(['tahun' => 2025], 0);
    }

    public function test_agenda_yang_beririsan_dengan_bulan_filter_tetap_tampil(): void
    {
        $agendaLintas = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $agenda = $response->viewData('daftarAgenda')->getCollection()->firstWhere('id', $agendaLintas->id);

        $this->assertNotNull($agenda);
        $this->assertSame(3, $agenda->durasi_efektif);
    }

    public function test_pagination_rekap_pegawai_mempertahankan_parameter_filter(): void
    {
        foreach (range(1, 16) as $nomor) {
            $this->buatAgenda(
                $this->pegawaiA,
                $this->kegiatanA,
                '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
                '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
                [
                    'jenis_kepentingan_id' => $this->jenisA->id,
                    'kecamatan_id' => $this->kecamatan->id,
                ]
            );
        }

        $parameter = [
            'tahun' => 2026,
            'bulan' => 10,
            'tim_id' => $this->timA->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatanA->id,
            'jenis_kepentingan_id' => $this->jenisA->id,
        ];

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai', $parameter));

        $response->assertOk();

        $paginator = $response->viewData('daftarAgenda');
        $this->assertSame(16, $paginator->total());
        $this->assertStringContainsString('bulan=10', $paginator->url(2));
        $this->assertStringContainsString('tim_id='.$this->timA->id, $paginator->url(2));
        $this->assertStringContainsString('pegawai_id='.$this->pegawaiA->id, $paginator->url(2));
        $this->assertStringContainsString('kegiatan_id='.$this->kegiatanA->id, $paginator->url(2));
        $this->assertStringContainsString('jenis_kepentingan_id='.$this->jenisA->id, $paginator->url(2));
    }

    private function buatDataDasar(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-10', '2026-10-11', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-12', '2026-10-12', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan sudah diisi.',
        ]);
        $this->buatAgenda($this->pegawaiTanpaTim, $this->kegiatanB, '2026-10-20', '2026-10-22', [
            'jenis_kepentingan_id' => $this->jenisB->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     */
    private function assertFilterPegawai(array $filter, int $jumlah): void
    {
        $response = $this->get(route('admin.rekap.pegawai', $filter));

        $response->assertOk();
        $this->assertSame($jumlah, $response->viewData('ringkasan')['total_agenda']);
    }
}
