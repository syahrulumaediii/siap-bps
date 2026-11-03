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

class RekapKegiatanTest extends TestCase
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

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Rekap A', '#2563EB');
        $this->timB = $this->buatTim('Tim Rekap B', '#F97316');
        $this->pegawaiA = $this->buatPegawai('Pegawai Rekap A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Rekap B', $this->timB);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Rekap A', $this->timA);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Rekap B', $this->timB);
        $this->jenisA = $this->buatJenisKepentingan('Jenis Rekap A');
        $this->jenisB = $this->buatJenisKepentingan('Jenis Rekap B');
        $this->kecamatan = $this->buatKecamatan();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuka_rekap_kegiatan_dan_tahun_default_adalah_tahun_berjalan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan'));

        $response
            ->assertOk()
            ->assertSee('Rekap Agenda per Kegiatan')
            ->assertViewHas('filter', fn (array $filter): bool => $filter['tahun'] === 2026)
            ->assertViewHas('periode', fn (array $periode): bool => $periode['label'] === 'Tahun 2026');
    }

    public function test_filter_tahun_bulan_tim_kegiatan_pegawai_dan_jenis_kepentingan_berjalan(): void
    {
        $this->buatDataRekap();

        $this->actingAs($this->admin);

        $this->assertFilterKegiatan(['tahun' => 2026, 'bulan' => 10], 3);
        $this->assertFilterKegiatan(['bulan' => 10, 'tim_id' => $this->timA->id], 2);
        $this->assertFilterKegiatan(['bulan' => 10, 'kegiatan_id' => $this->kegiatanA->id], 2);
        $this->assertFilterKegiatan(['bulan' => 10, 'pegawai_id' => $this->pegawaiA->id], 2);
        $this->assertFilterKegiatan(['bulan' => 10, 'jenis_kepentingan_id' => $this->jenisA->id], 2);
        $this->assertFilterKegiatan(['bulan' => 11], 1);
        $this->assertFilterKegiatan(['tahun' => 2025], 0);
    }

    public function test_agenda_lintas_bulan_tetap_tampil_dan_durasi_dipotong_sesuai_bulan(): void
    {
        $agendaLintas = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $agenda = $response->viewData('daftarAgenda')->getCollection()->firstWhere('id', $agendaLintas->id);

        $this->assertNotNull($agenda);
        $this->assertSame(3, $agenda->durasi_efektif);
        $this->assertSame(3, $response->viewData('ringkasan')['total_hari']);
    }

    public function test_ringkasan_rekap_kegiatan_menghitung_agenda_pegawai_hari_dan_laporan(): void
    {
        $this->buatDataRekap();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $ringkasan = $response->viewData('ringkasan');

        $this->assertSame(3, $ringkasan['total_agenda']);
        $this->assertSame(2, $ringkasan['total_pegawai']);
        $this->assertSame(8, $ringkasan['total_hari']);
        $this->assertSame(1, $ringkasan['sudah_laporan']);
        $this->assertSame(2, $ringkasan['belum_laporan']);
    }

    public function test_pagination_mempertahankan_filter_dan_tautan_detail_mengarah_ke_admin(): void
    {
        $agendaPertama = null;

        foreach (range(1, 16) as $nomor) {
            $agenda = $this->buatAgenda(
                $this->pegawaiA,
                $this->kegiatanA,
                '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
                '2026-10-'.str_pad((string) $nomor, 2, '0', STR_PAD_LEFT),
                [
                    'jenis_kepentingan_id' => $this->jenisA->id,
                    'kecamatan_id' => $this->kecamatan->id,
                ]
            );
            $agendaPertama ??= $agenda;
        }

        $parameter = [
            'tahun' => 2026,
            'bulan' => 10,
            'tim_id' => $this->timA->id,
            'pegawai_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatanA->id,
            'jenis_kepentingan_id' => $this->jenisA->id,
        ];

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan', $parameter));

        $response
            ->assertOk()
            ->assertSee(route('admin.agenda.show', $agendaPertama), false);

        $paginator = $response->viewData('daftarAgenda');

        $this->assertSame(16, $paginator->total());
        $this->assertSame(15, $paginator->perPage());
        $this->assertStringContainsString('bulan=10', $paginator->url(2));
        $this->assertStringContainsString('tim_id='.$this->timA->id, $paginator->url(2));
        $this->assertStringContainsString('pegawai_id='.$this->pegawaiA->id, $paginator->url(2));
        $this->assertStringContainsString('kegiatan_id='.$this->kegiatanA->id, $paginator->url(2));
        $this->assertStringContainsString('jenis_kepentingan_id='.$this->jenisA->id, $paginator->url(2));

        $halamanDua = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan', [...$parameter, 'page' => 2]));

        $halamanDua->assertOk();
        $this->assertCount(1, $halamanDua->viewData('daftarAgenda'));
    }

    private function buatDataRekap(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-10', '2026-10-12', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-20', '2026-10-21', [
            'jenis_kepentingan_id' => $this->jenisB->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan lengkap.',
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-11-05', '2026-11-06', [
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filter
     */
    private function assertFilterKegiatan(array $filter, int $jumlah): void
    {
        $response = $this->get(route('admin.rekap.kegiatan', $filter));

        $response->assertOk();
        $this->assertSame($jumlah, $response->viewData('ringkasan')['total_agenda']);
    }
}
