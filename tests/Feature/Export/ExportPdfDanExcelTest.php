<?php

namespace Tests\Feature\Export;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Disposisi;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Kuitansi;
use App\Models\PengaturanLaporan;
use App\Models\PengeluaranRiil;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\Surat;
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

    protected User $pegawaiLain;

    protected Tim $tim;

    protected Kegiatan $kegiatan;

    protected Kecamatan $kecamatan;

    protected JenisKepentingan $jenisKepentingan;

    protected Agenda $agenda;

    protected Sppd $sppd;

    protected PengeluaranRiil $pengeluaran;

    protected Kuitansi $kuitansi;

    protected Spj $spj;

    protected Surat $suratKeluar;

    protected Surat $suratMasuk;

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

        $this->pegawaiLain = User::factory()->create([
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

        $this->sppd = Sppd::create([
            'agenda_id' => $this->agenda->id,
            'user_id' => $this->pegawai->id,
            'created_by' => $this->pegawai->id,
            'nomor_sppd' => '090/SPPD/BPS/2026',
            'nomor_surat_tugas' => '090/ST/BPS/2026',
            'kota_asal' => 'Sumber, Cirebon',
            'kota_tujuan' => 'Kecamatan Waled',
            'tanggal_berangkat' => $this->agenda->tanggal_mulai,
            'tanggal_kembali' => $this->agenda->tanggal_selesai,
            'maksud_perjalanan' => 'Pendataan lapangan Susenas',
            'alat_angkut' => 'Kendaraan Roda Dua',
            'tingkat_biaya' => 'Tingkat B',
            'status' => 'disetujui',
        ]);

        SppdBiaya::create([
            'sppd_id' => $this->sppd->id,
            'jenis_biaya' => 'Transport',
            'volume' => 3,
            'satuan' => 'OH',
            'tarif' => 150000,
            'jumlah' => 450000,
            'keterangan' => 'Transport lokal 3 hari',
        ]);

        $this->pengeluaran = PengeluaranRiil::create([
            'sppd_id' => $this->sppd->id,
            'tanggal_pengeluaran' => $this->agenda->tanggal_mulai,
            'jenis_pengeluaran' => 'BBM & Tol',
            'uraian' => 'Pengisian bahan bakar operasional motor',
            'nominal' => 100000,
            'lokasi' => 'SPBU Waled',
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'created_by' => $this->pegawai->id,
        ]);

        $this->kuitansi = Kuitansi::create([
            'sppd_id' => $this->sppd->id,
            'nomor_kuitansi' => 'KUIT/001/SPPD/2026',
            'tanggal' => Carbon::now()->toDateString(),
            'penerima' => $this->pegawai->name,
            'nominal' => 450000,
            'terbilang' => 'Empat ratus lima puluh ribu rupiah',
            'keterangan' => 'Pembayaran uang transport lokal perjalanan dinas',
            'status' => 'lunas',
            'created_by' => $this->pegawai->id,
        ]);

        $this->spj = Spj::create([
            'agenda_id' => $this->agenda->id,
            'sppd_id' => $this->sppd->id,
            'nomor_spj' => 'SPJ/001/SUSENAS/2026',
            'jenis_spj' => 'SPJ Perjalanan Dinas',
            'total_diajukan' => 450000,
            'total_disetujui' => 450000,
            'status' => Spj::STATUS_DISETUJUI,
            'tanggal_pengajuan' => Carbon::now()->toDateString(),
            'created_by' => $this->pegawai->id,
        ]);

        $this->suratKeluar = Surat::create([
            'jenis' => Surat::JENIS_KELUAR,
            'nomor_surat' => 'B-01/BPS/3209/2026',
            'tanggal_surat' => Carbon::now()->toDateString(),
            'pengirim' => 'Kepala BPS Kabupaten Cirebon',
            'penerima' => 'Camat Waled',
            'perihal' => 'Pemberitahuan Pendataan Lapangan',
            'ringkasan' => 'Pemberitahuan resmi pelaksanaan pendataan',
            'klasifikasi' => 'Umum',
            'sifat' => Surat::SIFAT_BIASA,
            'agenda_id' => $this->agenda->id,
            'status' => Surat::STATUS_SELESAI,
            'created_by' => $this->pegawai->id,
        ]);

        $this->suratMasuk = Surat::create([
            'jenis' => Surat::JENIS_MASUK,
            'nomor_surat' => '005/KEC-WLD/2026',
            'tanggal_surat' => Carbon::now()->subDays(2)->toDateString(),
            'tanggal_diterima' => Carbon::now()->toDateString(),
            'pengirim' => 'Kecamatan Waled',
            'penerima' => 'Kepala BPS Kabupaten Cirebon',
            'perihal' => 'Undangan Rapat Koordinasi Wilayah',
            'ringkasan' => 'Undangan rapat bersama Muspika',
            'klasifikasi' => 'Undangan',
            'sifat' => Surat::SIFAT_PENTING,
            'status' => Surat::STATUS_DIDISPOSISIKAN,
            'created_by' => $this->admin->id,
        ]);

        Disposisi::create([
            'surat_id' => $this->suratMasuk->id,
            'dari_user_id' => $this->admin->id,
            'kepada_user_id' => $this->pegawai->id,
            'instruksi' => 'Harap dihadiri dan disusun notulensi lengkap.',
            'status' => Disposisi::STATUS_BARU,
        ]);
    }

    /**
     * Test export PDF laporan kegiatan.
     */
    public function test_unduh_pdf_laporan_kegiatan(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-kegiatan.pdf', $this->agenda));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF laporan translok.
     */
    public function test_unduh_pdf_laporan_translok(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-translok.pdf', $this->agenda));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF SPPD resmi (A4 portrait).
     */
    public function test_unduh_pdf_sppd(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('sppd.unduh-pdf', $this->sppd));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF kuitansi pembayaran SPPD.
     */
    public function test_unduh_pdf_kuitansi(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('sppd.kuitansi.unduh-pdf', [$this->sppd, $this->kuitansi]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF daftar pengeluaran riil SPPD.
     */
    public function test_unduh_pdf_daftar_pengeluaran_riil(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('sppd.pengeluaran.unduh-pdf', $this->sppd));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF detail resume SPJ.
     */
    public function test_unduh_pdf_detail_spj(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('spj.unduh-pdf', $this->spj));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF draft Surat Keluar.
     */
    public function test_unduh_pdf_surat_keluar(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('surat.download-pdf', $this->suratKeluar));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF Lembar Disposisi Surat.
     */
    public function test_unduh_pdf_lembar_disposisi(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('surat.lembar-disposisi-pdf', $this->suratMasuk));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('Content-Disposition'));
    }

    /**
     * Test export PDF dan Excel rekap oleh admin (Kegiatan, Pegawai, Periode, Tujuan, Jenis).
     */
    public function test_admin_dapat_mengunduh_pdf_dan_excel_seluruh_rekap(): void
    {
        // Rekap Kegiatan
        $resKegPdf = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.pdf'));
        $resKegPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resKegPdf->headers->get('Content-Type'));

        $resKegExcel = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.excel'));
        $resKegExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resKegExcel->headers->get('Content-Disposition'));

        // Rekap Pegawai
        $resPegPdf = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.pdf'));
        $resPegPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPegPdf->headers->get('Content-Type'));

        $resPegExcel = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.excel'));
        $resPegExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPegExcel->headers->get('Content-Disposition'));

        // Rekap Periode (Landscape)
        $resPerPdf = $this->actingAs($this->admin)->get(route('admin.rekap.periode.pdf'));
        $resPerPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPerPdf->headers->get('Content-Type'));

        $resPerExcel = $this->actingAs($this->admin)->get(route('admin.rekap.periode.excel'));
        $resPerExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPerExcel->headers->get('Content-Disposition'));

        // Rekap Tujuan
        $resTujPdf = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan.pdf'));
        $resTujPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resTujPdf->headers->get('Content-Type'));

        $resTujExcel = $this->actingAs($this->admin)->get(route('admin.rekap.tujuan.excel'));
        $resTujExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resTujExcel->headers->get('Content-Disposition'));

        // Rekap Jenis Kepentingan
        $resJenPdf = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan.pdf'));
        $resJenPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resJenPdf->headers->get('Content-Type'));

        $resJenExcel = $this->actingAs($this->admin)->get(route('admin.rekap.jenis-kepentingan.excel'));
        $resJenExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resJenExcel->headers->get('Content-Disposition'));
    }

    /**
     * Test pegawai biasa tidak dapat mengunduh rekap admin (403 Forbidden).
     */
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

    /**
     * Test ekspor Excel SPPD, SPJ, Pengeluaran Riil, dan Surat.
     */
    public function test_ekspor_excel_daftar_sppd_spj_pengeluaran_surat(): void
    {
        // Ekspor Excel SPPD
        $resSppdExcel = $this->actingAs($this->pegawai)->get(route('sppd.export.excel', ['status' => 'disetujui']));
        $resSppdExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resSppdExcel->headers->get('Content-Disposition'));

        // Ekspor Excel Pengeluaran Riil SPPD
        $resPengExcel = $this->actingAs($this->pegawai)->get(route('sppd.pengeluaran.export-excel', $this->sppd));
        $resPengExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPengExcel->headers->get('Content-Disposition'));

        // Ekspor Excel SPJ
        $resSpjExcel = $this->actingAs($this->pegawai)->get(route('spj.export.excel', ['status' => Spj::STATUS_DISETUJUI]));
        $resSpjExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resSpjExcel->headers->get('Content-Disposition'));

        // Ekspor Excel Surat
        $resSuratExcel = $this->actingAs($this->pegawai)->get(route('surat.export.excel', ['jenis' => 'keluar']));
        $resSuratExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resSuratExcel->headers->get('Content-Disposition'));
    }

    /**
     * Test pegawai tidak dapat melihat atau mengunduh SPPD milik pegawai lain.
     */
    public function test_pegawai_dilarang_mengunduh_sppd_pegawai_lain(): void
    {
        $this->actingAs($this->pegawaiLain)
            ->get(route('sppd.unduh-pdf', $this->sppd))
            ->assertForbidden();

        $this->actingAs($this->pegawaiLain)
            ->get(route('sppd.pengeluaran.unduh-pdf', $this->sppd))
            ->assertForbidden();

        $this->actingAs($this->pegawaiLain)
            ->get(route('sppd.kuitansi.unduh-pdf', [$this->sppd, $this->kuitansi]))
            ->assertForbidden();
    }

    /**
     * Test ekspor PDF dan Excel tetap menghasilkan file valid saat data kosong.
     */
    public function test_ekspor_pdf_dan_excel_tetap_valid_saat_data_kosong(): void
    {
        // Filter tahun 2021 di mana belum ada agenda sama sekali
        $resPdf = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.pdf', ['tahun' => 2021]));
        $resPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPdf->headers->get('Content-Type'));

        $resExcel = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.excel', ['tahun' => 2021]));
        $resExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resExcel->headers->get('Content-Disposition'));

        // SPPD tanpa pengeluaran riil
        $agendaBaru = Agenda::factory()->create(['user_id' => $this->pegawai->id]);

        $sppdBaru = Sppd::create([
            'agenda_id' => $agendaBaru->id,
            'user_id' => $this->pegawai->id,
            'created_by' => $this->pegawai->id,
            'nomor_sppd' => '099/SPPD/BPS/2026',
            'nomor_surat_tugas' => '099/ST/BPS/2026',
            'kota_asal' => 'Sumber',
            'kota_tujuan' => 'Kecamatan Ciledug',
            'maksud_perjalanan' => 'Koordinasi pengawasan',
            'tanggal_berangkat' => Carbon::now()->toDateString(),
            'tanggal_kembali' => Carbon::now()->toDateString(),
            'status' => 'disetujui',
        ]);

        $resPengPdf = $this->actingAs($this->pegawai)->get(route('sppd.pengeluaran.unduh-pdf', $sppdBaru));
        $resPengPdf->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $resPengPdf->headers->get('Content-Type'));

        $resPengExcel = $this->actingAs($this->pegawai)->get(route('sppd.pengeluaran.export-excel', $sppdBaru));
        $resPengExcel->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resPengExcel->headers->get('Content-Disposition'));
    }

    /**
     * Test filter pencarian dan parameter aktif berfungsi pada ekspor Excel SPPD dan SPJ.
     */
    public function test_filter_berfungsi_pada_ekspor_excel(): void
    {
        // Filter SPPD dengan nomor yang tidak cocok harus tetap mengembalikan berkas Excel valid
        $resSppdNone = $this->actingAs($this->pegawai)->get(route('sppd.export.excel', ['search' => 'NOMOR_TIDAK_ADA']));
        $resSppdNone->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resSppdNone->headers->get('Content-Disposition'));

        // Filter SPJ dengan status pencarian
        $resSpjFilter = $this->actingAs($this->pegawai)->get(route('spj.export.excel', ['status' => Spj::STATUS_DRAFT]));
        $resSpjFilter->assertOk();
        $this->assertStringContainsString('.xlsx', (string) $resSpjFilter->headers->get('Content-Disposition'));
    }
}
