<?php

namespace Tests\Feature\Export;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\PengaturanLaporan;
use App\Models\Tim;
use App\Models\User;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ExportPdfDanExcelTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $pegawai;

    protected Tim $tim;

    protected Kegiatan $kegiatan;

    protected Kecamatan $kecamatan;

    protected JenisKepentingan $jenisKepentingan;

    protected Agenda $agenda;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);

        PengaturanLaporan::factory()->create();

        $this->tim = Tim::factory()->create(['nama' => 'Tim Integrasi Pengolahan']);
        $this->kecamatan = Kecamatan::factory()->create(['nama' => 'Waled']);
        $this->jenisKepentingan = JenisKepentingan::factory()->create(['nama' => 'Rapat Koordinasi']);

        $this->admin = User::factory()->create([
            'role' => Role::Admin,
            'tim_id' => $this->tim->id,
            'is_active' => true,
        ]);

        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'tim_id' => $this->tim->id,
            'is_active' => true,
        ]);

        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Survei Sosial Ekonomi Nasional',
            'tim_id' => $this->tim->id,
        ]);

        $this->agenda = Agenda::factory()->create([
            'user_id' => $this->pegawai->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => Carbon::now()->startOfMonth()->toDateString(),
            'tanggal_selesai' => Carbon::now()->startOfMonth()->addDays(2)->toDateString(),
            'no_surat_tugas' => '090/ST/BPS/2026',
            'keterangan' => 'Pelaksanaan pendataan lapangan Susenas 2026',
            'laporan' => 'Kegiatan berjalan lancar tanpa kendala.',
        ]);
    }

    public function test_unduh_pdf_laporan_kegiatan(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-kegiatan.pdf', $this->agenda));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_unduh_pdf_laporan_translok(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-translok.pdf', $this->agenda));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    public function test_admin_dapat_mengunduh_pdf_dan_excel_seluruh_rekap(): void
    {
        $resKegPdf = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.pdf'));
        $resKegPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resKegPdf->headers->get('Content-Type'));

        $resKegExcel = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.excel'));
        $resKegExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resKegExcel->headers->get('Content-Disposition'));

        $resPegPdf = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.pdf'));
        $resPegPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPegPdf->headers->get('Content-Type'));

        $resPegExcel = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.excel'));
        $resPegExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPegExcel->headers->get('Content-Disposition'));

        $resPerPdf = $this->actingAs($this->admin)->get(route('admin.rekap.periode.pdf'));
        $resPerPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPerPdf->headers->get('Content-Type'));

        $resPerExcel = $this->actingAs($this->admin)->get(route('admin.rekap.periode.excel'));
        $resPerExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPerExcel->headers->get('Content-Disposition'));

        $resTujPdf = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan.pdf'));
        $resTujPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resTujPdf->headers->get('Content-Type'));

        $resTujExcel = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan.excel'));
        $resTujExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resTujExcel->headers->get('Content-Disposition'));

        $resJenPdf = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan.pdf'));
        $resJenPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resJenPdf->headers->get('Content-Type'));

        $resJenExcel = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan.excel'));
        $resJenExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resJenExcel->headers->get('Content-Disposition'));
    }

    public function test_pegawai_biasa_dilarang_mengunduh_rekap_admin(): void
    {
        $this->actingAs($this->pegawai)
            ->get(route('admin.rekap.kegiatan.pdf'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('admin.rekap.kegiatan.excel'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('admin.rekap.periode.pdf'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('admin.rekap.periode.excel'))
            ->assertForbidden();
    }

    public function test_ekspor_pdf_dan_excel_tetap_valid_saat_data_kosong(): void
    {
        $resPdf = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.pdf', ['tahun' => 2021]));
        $resPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPdf->headers->get('Content-Type'));

        $resExcel = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.excel', ['tahun' => 2021]));
        $resExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resExcel->headers->get('Content-Disposition'));
    }
}
