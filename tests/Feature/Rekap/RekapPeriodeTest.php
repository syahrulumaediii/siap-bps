<?php

namespace Tests\Feature\Rekap;

use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RekapPeriodeTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    private User $admin;

    private Tim $timA;

    private Tim $timB;

    private User $pegawaiA;

    private User $pegawaiB;

    private User $pegawaiTanpaTim;

    private User $pegawaiNonaktif;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Matriks A', '#2563EB');
        $this->timB = $this->buatTim('Tim Matriks B', '#F97316');
        $this->pegawaiA = $this->buatPegawai('Pegawai Matriks A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Matriks B', $this->timB);
        $this->pegawaiTanpaTim = $this->buatPegawai('Pegawai Matriks Tanpa Tim', null);
        $this->pegawaiNonaktif = $this->buatPegawai('Pegawai Matriks Nonaktif', $this->timA, [
            'is_active' => false,
        ]);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Matriks A', $this->timA, [
            'kode' => 'SKR',
            'warna' => '#16A34A',
        ]);
        $this->kegiatanB = $this->buatKegiatan('Pendataan Usaha Mikro', $this->timB, [
            'kode' => null,
            'warna' => '#F97316',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_admin_dapat_membuka_rekap_periode_dengan_default_bulan_dan_tahun_berjalan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode'));

        $response
            ->assertOk()
            ->assertSee('Rekap Kalender Pegawai per Periode')
            ->assertViewHas('filter', function (array $filter): bool {
                return $filter['tahun'] === 2026 && $filter['bulan'] === 10;
            })
            ->assertViewHas('periode', function (array $periode): bool {
                return $periode['tahun'] === 2026
                    && $periode['bulan'] === 10
                    && $periode['label'] === 'Oktober 2026';
            });
    }

    public function test_matriks_memuat_seluruh_pegawai_aktif_dan_mengabaikan_pegawai_nonaktif(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $ids = collect($response->viewData('baris'))->pluck('pegawai.id')->all();

        $this->assertEqualsCanonicalizing(
            [$this->pegawaiA->id, $this->pegawaiB->id, $this->pegawaiTanpaTim->id],
            $ids
        );
        $this->assertNotContains($this->pegawaiNonaktif->id, $ids);
        $this->assertCount(31, $response->viewData('tanggal'));
    }

    public function test_filter_tim_dan_pegawai_pada_matriks_berjalan(): void
    {
        $this->actingAs($this->admin);

        $responseTim = $this->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
            'tim_id' => $this->timA->id,
        ]));

        $responseTim->assertOk();
        $this->assertSame(
            [$this->pegawaiA->id],
            collect($responseTim->viewData('baris'))->pluck('pegawai.id')->all()
        );

        $responsePegawai = $this->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
            'pegawai_id' => $this->pegawaiB->id,
        ]));

        $responsePegawai->assertOk();
        $this->assertSame(
            [$this->pegawaiB->id],
            collect($responsePegawai->viewData('baris'))->pluck('pegawai.id')->all()
        );
    }

    public function test_jumlah_kolom_mengikuti_jumlah_hari_termasuk_februari_kabisat(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.rekap.periode', ['tahun' => 2028, 'bulan' => 2]))
            ->assertOk()
            ->assertViewHas('tanggal', fn (array $tanggal): bool => count($tanggal) === 29);

        $this->get(route('admin.rekap.periode', ['tahun' => 2027, 'bulan' => 2]))
            ->assertOk()
            ->assertViewHas('tanggal', fn (array $tanggal): bool => count($tanggal) === 28);
    }

    public function test_sel_matriks_menampilkan_kode_agenda_singkatan_cuti_warna_dan_total_hari(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-05', '2026-10-06');
        $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-07', '2026-10-07');
        $this->buatCuti($this->pegawaiA, '2026-10-10', '2026-10-11');

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();

        $baris = collect($response->viewData('baris'));
        $barisA = $baris->firstWhere('pegawai.id', $this->pegawaiA->id);
        $barisB = $baris->firstWhere('pegawai.id', $this->pegawaiB->id);

        $this->assertSame('SKR', $barisA['sel']['2026-10-05']['label']);
        $this->assertSame('#16A34A', $barisA['sel']['2026-10-05']['warna']);
        $this->assertSame('CT', $barisA['sel']['2026-10-10']['label']);
        $this->assertSame('#9CA3AF', $barisA['sel']['2026-10-10']['warna']);
        $this->assertSame(2, $barisA['total_hari_agenda']);
        $this->assertSame(2, $barisA['total_hari_cuti']);
        $this->assertSame('Pendataa', $barisB['sel']['2026-10-07']['label']);
        $this->assertSame('#F97316', $barisB['sel']['2026-10-07']['warna']);

        $response
            ->assertSee('SKR')
            ->assertSee('Pendataa')
            ->assertSee('CT')
            ->assertSee('background-color: #16A34A', false)
            ->assertSee('background-color: #9CA3AF', false);
    }

    public function test_total_hari_dipotong_sesuai_batas_bulan_dan_agenda_lintas_bulan_tampil(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-09-28', '2026-10-03');
        $this->buatCuti($this->pegawaiA, '2026-09-29', '2026-10-01');

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
            'pegawai_id' => $this->pegawaiA->id,
        ]));

        $response->assertOk();

        $baris = collect($response->viewData('baris'))->first();
        $this->assertSame(3, $baris['total_hari_agenda']);
        $this->assertSame(1, $baris['total_hari_cuti']);
        $this->assertArrayHasKey('2026-10-01', $baris['agenda_per_tanggal']);
        $this->assertArrayHasKey('2026-10-01', $baris['cuti_per_tanggal']);
        $this->assertSame('!', $baris['sel']['2026-10-01']['label']);
        $this->assertTrue($baris['sel']['2026-10-01']['bentrok']);
    }

    public function test_matriks_memberi_kelas_akhir_pekan_dan_penanda_hari_ini(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response
            ->assertOk()
            ->assertSee('matriks-akhir-pekan', false)
            ->assertSee('matriks-hari-ini', false);

        $tanggal = collect($response->viewData('tanggal'));

        $this->assertTrue($tanggal->firstWhere('tanggal', '2026-10-03')['akhir_pekan']);
        $this->assertFalse($tanggal->firstWhere('tanggal', '2026-10-05')['akhir_pekan']);
        $this->assertTrue($tanggal->firstWhere('tanggal', '2026-10-25')['hari_ini']);
        $this->assertFalse($tanggal->firstWhere('tanggal', '2026-10-24')['hari_ini']);
    }

    public function test_matriks_tidak_melakukan_query_agenda_atau_cuti_per_sel(): void
    {
        $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-01', '2026-10-31');
        $this->buatCuti($this->pegawaiB, '2026-10-01', '2026-10-31');

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($this->admin)
            ->get(route('admin.rekap.periode', ['tahun' => 2026, 'bulan' => 10]))
            ->assertOk();

        $queries = collect(DB::getQueryLog())->pluck('query');

        $this->assertLessThanOrEqual(
            1,
            $queries->filter(fn (string $query): bool => str_contains($query, 'from `agenda`'))->count()
        );
        $this->assertLessThanOrEqual(
            1,
            $queries->filter(fn (string $query): bool => str_contains($query, 'from `cuti`'))->count()
        );
    }
}
