<?php

namespace Tests\Feature\Pengeluaran;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\BuktiPengeluaran;
use App\Models\Kuitansi;
use App\Models\PengaturanLaporan;
use App\Models\PengeluaranRiil;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\User;
use App\Services\KuitansiWordService;
use App\Services\PengeluaranRiilWordService;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use Tests\TestCase;

class PengeluaranRiilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
        Storage::fake('dokumentasi');
    }

    public function test_pegawai_dapat_mencatat_pengeluaran_riil_dan_mengunggah_bukti_pada_sppd_miliknya(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        $fileBukti = UploadedFile::fake()->create('nota_tiket.pdf', 300, 'application/pdf');

        $response = $this->actingAs($pegawai)->post(route('sppd.pengeluaran.store', $sppd), [
            'tanggal_pengeluaran' => '2026-10-20',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'Tiket bus antar kota Cirebon - Bandung',
            'nominal' => 250000,
            'lokasi' => 'Terminal Harjamukti',
            'bukti' => [$fileBukti],
        ]);

        $response->assertRedirect(route('sppd.pengeluaran.index', $sppd));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengeluaran_riil', [
            'sppd_id' => $sppd->id,
            'jenis_pengeluaran' => 'Transport',
            'nominal' => 250000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DRAFT,
            'created_by' => $pegawai->id,
        ]);

        $pengeluaran = PengeluaranRiil::where('sppd_id', $sppd->id)->first();
        $this->assertNotNull($pengeluaran);
        $this->assertCount(1, $pengeluaran->bukti);
        $this->assertEquals('nota_tiket.pdf', $pengeluaran->bukti->first()->nama_file);

        Storage::disk('dokumentasi')->assertExists($pengeluaran->bukti->first()->path);
    }

    public function test_pegawai_tidak_dapat_mengakses_atau_menambah_pengeluaran_pada_sppd_orang_lain(): void
    {
        $pegawaiA = User::factory()->create(['role' => Role::Pegawai]);
        $pegawaiB = User::factory()->create(['role' => Role::Pegawai]);

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $sppdA = Sppd::factory()->create([
            'agenda_id' => $agendaA->id,
            'user_id' => $pegawaiA->id,
            'created_by' => $pegawaiA->id,
        ]);

        $pengeluaranA = PengeluaranRiil::factory()->create([
            'sppd_id' => $sppdA->id,
            'created_by' => $pegawaiA->id,
        ]);

        // Pegawai B mencoba melihat daftar pengeluaran SPPD Pegawai A -> 403 Forbidden
        $this->actingAs($pegawaiB)
            ->get(route('sppd.pengeluaran.index', $sppdA))
            ->assertForbidden();

        // Pegawai B mencoba menambah pengeluaran pada SPPD Pegawai A -> 403 Forbidden
        $this->actingAs($pegawaiB)
            ->post(route('sppd.pengeluaran.store', $sppdA), [
                'tanggal_pengeluaran' => '2026-10-20',
                'jenis_pengeluaran' => 'Transport',
                'uraian' => 'Pengeluaran ilegal',
                'nominal' => 100000,
            ])
            ->assertForbidden();

        // Pegawai B mencoba mengubah pengeluaran Pegawai A -> 403 Forbidden
        $this->actingAs($pegawaiB)
            ->put(route('sppd.pengeluaran.update', [$sppdA, $pengeluaranA]), [
                'tanggal_pengeluaran' => '2026-10-20',
                'jenis_pengeluaran' => 'Transport',
                'uraian' => 'Ubah ilegal',
                'nominal' => 200000,
            ])
            ->assertForbidden();
    }

    public function test_validasi_nominal_harus_lebih_besar_dari_nol_dan_file_bukti_maksimal_5mb(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        // Uji nominal 0 atau negatif
        $responseNominalNol = $this->actingAs($pegawai)->post(route('sppd.pengeluaran.store', $sppd), [
            'tanggal_pengeluaran' => '2026-10-20',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'Biaya nol',
            'nominal' => 0,
        ]);
        $responseNominalNol->assertSessionHasErrors(['nominal']);

        // Uji file melebihi 5 MB (5120 KB)
        $fileTerlaluBesar = UploadedFile::fake()->create('berkas_raksasa.pdf', 6000, 'application/pdf');
        $responseFileBesar = $this->actingAs($pegawai)->post(route('sppd.pengeluaran.store', $sppd), [
            'tanggal_pengeluaran' => '2026-10-20',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'Biaya transport',
            'nominal' => 150000,
            'bukti' => [$fileTerlaluBesar],
        ]);
        $responseFileBesar->assertSessionHasErrors(['bukti.0']);

        // Uji tipe file tidak valid (.exe, .zip)
        $fileInvalid = UploadedFile::fake()->create('script.exe', 100, 'application/x-msdownload');
        $responseInvalid = $this->actingAs($pegawai)->post(route('sppd.pengeluaran.store', $sppd), [
            'tanggal_pengeluaran' => '2026-10-20',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'Biaya transport',
            'nominal' => 150000,
            'bukti' => [$fileInvalid],
        ]);
        $responseInvalid->assertSessionHasErrors(['bukti.0']);
    }

    public function test_total_pengeluaran_riil_dan_selisih_pagu_dihitung_dengan_benar(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        // Biaya estimasi SPPD: 1.000.000
        SppdBiaya::create([
            'sppd_id' => $sppd->id,
            'jenis_biaya' => 'Transport',
            'volume' => 1,
            'satuan' => 'PP',
            'tarif' => 1000000,
            'jumlah' => 1000000,
        ]);

        // Tambah 2 pengeluaran riil: 400.000 + 700.000 = 1.100.000 (melebihi pagu 1.000.000)
        PengeluaranRiil::factory()->create([
            'sppd_id' => $sppd->id,
            'nominal' => 400000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
        ]);

        PengeluaranRiil::factory()->create([
            'sppd_id' => $sppd->id,
            'nominal' => 700000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIAJUKAN,
        ]);

        $sppd->refresh();

        $this->assertEquals(1100000, $sppd->totalPengeluaranRiil());
        $this->assertEquals(400000, $sppd->totalPengeluaranDiverifikasi());
        $this->assertEquals(100000, $sppd->selisihPengeluaranTerhadapBiaya());
        $this->assertTrue($sppd->isMelebihiBiayaSppd());
        $this->assertNotNull($sppd->pesanPeringatanPengeluaranMelebihiPagu());

        // Halaman indeks pengeluaran menampilkan warning jika melebihi pagu
        $response = $this->actingAs($pegawai)->get(route('sppd.pengeluaran.index', $sppd));
        $response->assertOk();
        $response->assertSee('Peringatan: Pengeluaran Riil Melebihi Pagu Biaya SPPD!');
    }

    public function test_file_bukti_bersifat_privat_dan_hanya_dapat_diunduh_oleh_pihak_berwenang(): void
    {
        $pegawaiA = User::factory()->create(['role' => Role::Pegawai]);
        $pegawaiB = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $sppdA = Sppd::factory()->create([
            'agenda_id' => $agendaA->id,
            'user_id' => $pegawaiA->id,
            'created_by' => $pegawaiA->id,
        ]);

        $pengeluaranA = PengeluaranRiil::factory()->create([
            'sppd_id' => $sppdA->id,
            'created_by' => $pegawaiA->id,
        ]);

        $filePath = 'bukti_pengeluaran/'.$sppdA->id.'/bukti_rahasia.pdf';
        Storage::disk('dokumentasi')->put($filePath, 'konten file privat nota');

        $bukti = BuktiPengeluaran::create([
            'pengeluaran_riil_id' => $pengeluaranA->id,
            'nama_file' => 'bukti_rahasia.pdf',
            'path' => $filePath,
            'tipe_file' => 'application/pdf',
            'ukuran' => 1234,
        ]);

        // Pengguna tanpa login tidak dapat mengunduh -> redirect login
        $this->get(route('sppd.pengeluaran.bukti.download', [$sppdA, $pengeluaranA, $bukti]))
            ->assertRedirect(route('login'));

        // Pegawai B (orang lain) tidak dapat mengunduh -> 403 Forbidden
        $this->actingAs($pegawaiB)
            ->get(route('sppd.pengeluaran.bukti.download', [$sppdA, $pengeluaranA, $bukti]))
            ->assertForbidden();

        // Pegawai A (pemilik) dapat mengunduh
        $this->actingAs($pegawaiA)
            ->get(route('sppd.pengeluaran.bukti.download', [$sppdA, $pengeluaranA, $bukti]))
            ->assertOk();

        // Verifikator dapat mengunduh
        $this->actingAs($verifikator)
            ->get(route('sppd.pengeluaran.bukti.download', [$sppdA, $pengeluaranA, $bukti]))
            ->assertOk();
    }

    public function test_verifikator_dapat_memberikan_catatan_revisi_dan_pegawai_tidak_dapat_mengubah_data_yang_sudah_diverifikasi(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        $pengeluaran = PengeluaranRiil::factory()->create([
            'sppd_id' => $sppd->id,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIAJUKAN,
            'nominal' => 300000,
            'created_by' => $pegawai->id,
        ]);

        // 1. Verifikator meminta revisi
        $responseRevisi = $this->actingAs($verifikator)
            ->post(route('sppd.pengeluaran.verifikasi', [$sppd, $pengeluaran]), [
                'status_verifikasi' => PengeluaranRiil::STATUS_REVISI,
                'catatan_verifikator' => 'Lampirkan nota asli bertanda tangan toko',
            ]);

        $responseRevisi->assertRedirect();
        $pengeluaran->refresh();
        $this->assertEquals(PengeluaranRiil::STATUS_REVISI, $pengeluaran->status_verifikasi);
        $this->assertEquals('Lampirkan nota asli bertanda tangan toko', $pengeluaran->catatan_verifikator);

        // 2. Karena status adalah revisi, pegawai diizinkan mengedit
        $responseEdit = $this->actingAs($pegawai)
            ->put(route('sppd.pengeluaran.update', [$sppd, $pengeluaran]), [
                'tanggal_pengeluaran' => $pengeluaran->tanggal_pengeluaran->format('Y-m-d'),
                'jenis_pengeluaran' => $pengeluaran->jenis_pengeluaran,
                'uraian' => 'Uraian sudah diperbaiki',
                'nominal' => 350000,
            ]);
        $responseEdit->assertRedirect();
        $pengeluaran->refresh();
        $this->assertEquals(350000, (float) $pengeluaran->nominal);

        // 3. Verifikator menyetujui pengeluaran (diverifikasi)
        $this->actingAs($verifikator)
            ->post(route('sppd.pengeluaran.verifikasi', [$sppd, $pengeluaran]), [
                'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            ])
            ->assertRedirect();

        $pengeluaran->refresh();
        $this->assertEquals(PengeluaranRiil::STATUS_DIVERIFIKASI, $pengeluaran->status_verifikasi);

        // 4. Setelah diverifikasi, pegawai TIDAK boleh mengubahnya tanpa dikembalikan ke status revisi
        $this->actingAs($pegawai)
            ->put(route('sppd.pengeluaran.update', [$sppd, $pengeluaran]), [
                'tanggal_pengeluaran' => $pengeluaran->tanggal_pengeluaran->format('Y-m-d'),
                'jenis_pengeluaran' => $pengeluaran->jenis_pengeluaran,
                'uraian' => 'Mencoba ubah data yang sudah disetujui',
                'nominal' => 999999,
            ])
            ->assertForbidden();
    }

    public function test_audit_log_mencatat_setiap_aksi_pengeluaran_riil(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        // Catat pengeluaran baru
        $this->actingAs($pegawai)->post(route('sppd.pengeluaran.store', $sppd), [
            'tanggal_pengeluaran' => '2026-10-21',
            'jenis_pengeluaran' => 'Penginapan',
            'uraian' => 'Hotel 1 Malam',
            'nominal' => 500000,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'pengeluaran',
            'aksi' => 'tambah',
            'user_id' => $pegawai->id,
        ]);

        $pengeluaran = PengeluaranRiil::where('sppd_id', $sppd->id)->first();

        // Verifikasi pengeluaran
        $this->actingAs($verifikator)->post(route('sppd.pengeluaran.verifikasi', [$sppd, $pengeluaran]), [
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'pengeluaran',
            'aksi' => 'verifikasi',
            'user_id' => $verifikator->id,
        ]);
    }

    public function test_kuitansi_dan_daftar_pengeluaran_riil_word_berhasil_dibuat_dan_valid(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'name' => 'Budi Santoso',
            'nip' => '198501012010011001',
            'jabatan' => 'Statistisi Ahli Pertama',
        ]);
        $pejabat = User::factory()->create([
            'role' => Role::Pimpinan,
            'name' => 'Drs. Ahmad Dahlan, M.Si',
            'nip' => '197001011995011001',
            'jabatan' => 'Kepala BPS Kabupaten Cirebon',
        ]);

        PengaturanLaporan::create([
            'nama_penandatangan' => 'Drs. Ahmad Dahlan, M.Si',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Sumber, Cirebon',
        ]);

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'pejabat_pemberi_tugas_id' => $pejabat->id,
            'nomor_sppd' => '088/SPPD/BPS/10/2026',
            'nomor_surat_tugas' => '088/ST/BPS/10/2026',
            'kota_tujuan' => 'Bandung',
            'maksud_perjalanan' => 'Koordinasi Sensus Pertanian',
            'tanggal_berangkat' => '2026-10-20',
            'tanggal_kembali' => '2026-10-22',
            'created_by' => $pegawai->id,
        ]);

        PengeluaranRiil::factory()->create([
            'sppd_id' => $sppd->id,
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'BBM & Tol Cirebon-Bandung PP',
            'nominal' => 450000,
            'tanggal_pengeluaran' => '2026-10-20',
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
        ]);

        // Buat Kuitansi
        $kuitansi = Kuitansi::create([
            'sppd_id' => $sppd->id,
            'nomor_kuitansi' => '045/KUIT/10/2026',
            'tanggal' => '2026-10-22',
            'penerima' => 'Budi Santoso',
            'nominal' => 450000,
            'keterangan' => 'Biaya BBM & Tol Perjalanan Dinas Koordinasi Sensus Pertanian ke Bandung',
            'created_by' => $pegawai->id,
        ]);

        // 1. Uji unduh Word Kuitansi
        $responseKuitansiWord = $this->actingAs($pegawai)
            ->get(route('sppd.kuitansi.unduh-word', [$sppd, $kuitansi]));

        $responseKuitansiWord->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $responseKuitansiWord->headers->get('content-type')
        );

        // 2. Uji unduh Word Daftar Pengeluaran Riil
        $responsePengeluaranWord = $this->actingAs($pegawai)
            ->get(route('sppd.pengeluaran.unduh-word', $sppd));

        $responsePengeluaranWord->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $responsePengeluaranWord->headers->get('content-type')
        );

        // 3. Verifikasi kuitansi word service menghasilkan berkas valid
        $kuitansiService = app(KuitansiWordService::class);
        $tempKuitansi = $kuitansiService->generateKuitansi($kuitansi);
        $this->assertFileExists($tempKuitansi);
        $processor = new TemplateProcessor($tempKuitansi);
        $this->assertNotNull($processor);
        @unlink($tempKuitansi);

        // 4. Verifikasi pengeluaran riil word service menghasilkan berkas valid
        $pengeluaranService = app(PengeluaranRiilWordService::class);
        $tempPengeluaran = $pengeluaranService->generateDaftarPengeluaran($sppd);
        $this->assertFileExists($tempPengeluaran);
        $this->assertGreaterThan(0, filesize($tempPengeluaran));
        @unlink($tempPengeluaran);
    }

    public function test_pegawai_dapat_membuat_mengubah_dan_menghapus_kuitansi_pada_sppd_miliknya(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        // Buat Kuitansi
        $responseCreate = $this->actingAs($pegawai)->post(route('sppd.kuitansi.store', $sppd), [
            'nomor_kuitansi' => '101/KUIT/10/2026',
            'tanggal' => '2026-10-25',
            'penerima' => $pegawai->name,
            'nominal' => 850000,
            'keterangan' => 'Uang Harian & Transport',
        ]);
        $responseCreate->assertRedirect(route('sppd.pengeluaran.index', $sppd));

        $kuitansi = Kuitansi::where('sppd_id', $sppd->id)->first();
        $this->assertNotNull($kuitansi);
        $this->assertEquals(850000, (float) $kuitansi->nominal);
        $this->assertEquals('Delapan Ratus Lima Puluh Ribu Rupiah', $kuitansi->terbilang);

        // Ubah Kuitansi
        $responseUpdate = $this->actingAs($pegawai)->put(route('sppd.kuitansi.update', [$sppd, $kuitansi]), [
            'nomor_kuitansi' => '101-REV/KUIT/10/2026',
            'tanggal' => '2026-10-25',
            'penerima' => $pegawai->name,
            'nominal' => 900000,
            'keterangan' => 'Uang Harian & Transport revisi',
        ]);
        $responseUpdate->assertRedirect(route('sppd.pengeluaran.index', $sppd));
        $kuitansi->refresh();
        $this->assertEquals(900000, (float) $kuitansi->nominal);
        $this->assertEquals('Sembilan Ratus Ribu Rupiah', $kuitansi->terbilang);

        // Hapus Kuitansi
        $responseDelete = $this->actingAs($pegawai)->delete(route('sppd.kuitansi.destroy', [$sppd, $kuitansi]));
        $responseDelete->assertRedirect(route('sppd.pengeluaran.index', $sppd));
        $this->assertDatabaseMissing('kuitansi', ['id' => $kuitansi->id]);
    }

    public function test_halaman_panel_verifikasi_pengeluaran_dapat_diakses_oleh_verifikator_dan_admin_keuangan(): void
    {
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();
        $adminKeuangan = User::factory()->withRole(Role::AdminKeuangan)->create();
        $pegawaiBiasa = User::factory()->create(['role' => Role::Pegawai]);

        // Verifikator dapat mengakses
        $this->actingAs($verifikator)
            ->get(route('panel.pengeluaran.verifikasi'))
            ->assertOk();

        // Admin Keuangan dapat mengakses
        $this->actingAs($adminKeuangan)
            ->get(route('panel.pengeluaran.verifikasi'))
            ->assertOk();

        // Pegawai biasa dilarang (403)
        $this->actingAs($pegawaiBiasa)
            ->get(route('panel.pengeluaran.verifikasi'))
            ->assertForbidden();
    }
}
