<?php

namespace Tests\Feature\DigitalSignature;

use App\Contracts\DigitalSignatureProviderInterface;
use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Disposisi;
use App\Models\Kuitansi;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
use App\Models\TandaTanganDigital;
use App\Models\User;
use App\Services\DigitalSignature\FakeDigitalSignatureProvider;
use App\Services\DigitalSignatureService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DigitalSignatureTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pimpinan;

    private User $pegawai;

    private User $pegawaiLain;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'password' => bcrypt('password123'),
        ]);

        $this->pimpinan = User::factory()->create([
            'role' => Role::Pimpinan,
            'is_active' => true,
            'password' => bcrypt('password123'),
            'jabatan' => 'Kepala BPS Kabupaten Cirebon',
        ]);

        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'password' => bcrypt('password123'),
            'jabatan' => 'Pranata Komputer Pertama',
        ]);

        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'password' => bcrypt('password123'),
        ]);
    }

    /**
     * Test pengguna tanpa permission/wewenang tidak dapat menandatangani dokumen.
     */
    public function test_pengguna_tanpa_permission_tidak_dapat_menandatangani(): void
    {
        $sppd = Sppd::factory()->create([
            'user_id' => $this->pegawai->id,
            'status' => ApprovalStatus::Disetujui->value,
        ]);

        // Pegawai biasa tanpa permission sppd.sign
        $response = $this->actingAs($this->pegawai)->post(route('tanda-tangan.sign', ['sppd', $sppd->id]), [
            'password' => 'password123',
            'jabatan' => 'Staf',
        ]);

        $response->assertSessionHasErrors('signature');
        $this->assertDatabaseCount('tanda_tangan_digital', 0);
    }

    /**
     * Test password salah menolak proses penandatanganan.
     */
    public function test_password_salah_menolak_proses_tanda_tangan(): void
    {
        $sppd = Sppd::factory()->create([
            'user_id' => $this->pegawai->id,
            'status' => ApprovalStatus::Disetujui->value,
        ]);

        $response = $this->actingAs($this->pimpinan)->post(route('tanda-tangan.sign', ['sppd', $sppd->id]), [
            'password' => 'wrong_password',
            'jabatan' => 'Kepala BPS Kabupaten Cirebon',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertDatabaseCount('tanda_tangan_digital', 0);
    }

    /**
     * Test tanda tangan berhasil membuat record tanda tangan, audit log, dan riwayat approval.
     */
    public function test_tanda_tangan_berhasil_membuat_record_audit_log_dan_riwayat_approval(): void
    {
        $sppd = Sppd::factory()->create([
            'user_id' => $this->pegawai->id,
            'status' => ApprovalStatus::Disetujui->value,
            'nomor_sppd' => '001/SPPD/BPS/2026',
        ]);

        $response = $this->actingAs($this->pimpinan)->post(route('tanda-tangan.sign', ['sppd', $sppd->id]), [
            'password' => 'password123',
            'jabatan' => 'Kepala BPS Kabupaten Cirebon',
            'peran' => 'Pimpinan',
            'catatan' => 'Disetujui dan ditandatangani untuk penugasan lapangan.',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        // 1. Cek tabel tanda_tangan_digital
        $this->assertDatabaseHas('tanda_tangan_digital', [
            'reference_type' => 'sppd',
            'reference_id' => $sppd->id,
            'user_id' => $this->pimpinan->id,
            'nama_penandatangan' => $this->pimpinan->name,
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'metode' => 'internal',
        ]);

        $ttd = TandaTanganDigital::query()->firstOrFail();
        $this->assertNotNull($ttd->signature_hash);
        $this->assertStringStartsWith('SIG-', $ttd->verification_code);

        // 2. Cek tabel audit_logs
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'tanda_tangan',
            'aksi' => 'tandatangani',
            'user_id' => $this->pimpinan->id,
        ]);

        // 3. Cek tabel approval_histories
        $this->assertDatabaseHas('approval_histories', [
            'modul' => 'sppd',
            'reference_type' => 'sppd',
            'reference_id' => $sppd->id,
            'status' => ApprovalStatus::Disetujui->value,
            'acted_by' => $this->pimpinan->id,
        ]);
    }

    /**
     * Test verification code unik untuk tiap tanda tangan.
     */
    public function test_verification_code_unik(): void
    {
        $sppd1 = Sppd::factory()->create(['status' => ApprovalStatus::Disetujui->value]);
        $sppd2 = Sppd::factory()->create(['status' => ApprovalStatus::Disetujui->value]);

        $service = app(DigitalSignatureService::class);

        $ttd1 = $service->sign($sppd1, $this->pimpinan, 'password123');
        $ttd2 = $service->sign($sppd2, $this->pimpinan, 'password123');

        $this->assertNotEquals($ttd1->verification_code, $ttd2->verification_code);
        $this->assertNotEquals($ttd1->signature_hash, $ttd2->signature_hash);
    }

    /**
     * Test dokumen yang berubah setelah ditandatangani status keabsahannya menjadi tidak valid.
     */
    public function test_dokumen_yang_berubah_setelah_ditandatangani_menjadi_tidak_valid(): void
    {
        $sppd = Sppd::factory()->create([
            'user_id' => $this->pegawai->id,
            'status' => ApprovalStatus::Disetujui->value,
            'kota_tujuan' => 'Kecamatan Talun',
        ]);

        $service = app(DigitalSignatureService::class);
        $ttd = $service->sign($sppd, $this->pimpinan, 'password123');

        // Sebelum dokumen berubah: valid
        $this->assertTrue($ttd->isValid());
        $this->assertSame('Ditandatangani Internal', $ttd->statusBadgeText());

        // Ubah isi dokumen SPPD (misal: tujuan perjalanan diubah)
        $sppd->update(['kota_tujuan' => 'Kecamatan Gegesik']);

        // Setelah dokumen berubah: tidak valid!
        $this->assertFalse($ttd->isValid());
        $this->assertSame('Tidak Valid karena Dokumen Berubah', $ttd->statusBadgeText());
    }

    /**
     * Test dokumen yang statusnya dibatalkan/dikembalikan ke revisi menjadi tidak valid.
     */
    public function test_dokumen_yang_statusnya_kembali_ke_revisi_menjadi_tidak_valid(): void
    {
        $sppd = Sppd::factory()->create([
            'user_id' => $this->pegawai->id,
            'status' => ApprovalStatus::Disetujui->value,
        ]);

        $service = app(DigitalSignatureService::class);
        $ttd = $service->sign($sppd, $this->pimpinan, 'password123');

        $this->assertTrue($ttd->isValid());

        // Ubah status ke Revisi
        $sppd->update(['status' => ApprovalStatus::Revisi->value]);

        $this->assertFalse($ttd->isValid());
    }

    /**
     * Test tanda tangan digital internal tidak boleh diedit (immutable).
     */
    public function test_tanda_tangan_digital_tidak_dapat_diedit(): void
    {
        $sppd = Sppd::factory()->create(['status' => ApprovalStatus::Disetujui->value]);
        $service = app(DigitalSignatureService::class);
        $ttd = $service->sign($sppd, $this->pimpinan, 'password123');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Tanda tangan digital tidak boleh diedit setelah dibuat.');

        $ttd->update(['nama_penandatangan' => 'Nama Yang Diubah']);
    }

    /**
     * Test pegawai biasa tidak dapat menandatangani dokumen yang bukan kewenangannya.
     */
    public function test_pegawai_tidak_dapat_menandatangani_dokumen_bukan_kewenangannya(): void
    {
        $surat = Surat::factory()->create([
            'jenis' => Surat::JENIS_KELUAR,
            'status' => Surat::STATUS_DIPROSES,
        ]);

        $response = $this->actingAs($this->pegawai)->post(route('tanda-tangan.sign', ['surat', $surat->id]), [
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('signature');
        $this->assertDatabaseCount('tanda_tangan_digital', 0);
    }

    /**
     * Test tanda tangan digital pada Surat Keluar, SPJ, dan Kuitansi.
     */
    public function test_tanda_tangan_pada_surat_keluar_spj_dan_kuitansi(): void
    {
        // 1. Surat Keluar
        $surat = Surat::factory()->create([
            'jenis' => Surat::JENIS_KELUAR,
            'status' => Surat::STATUS_DIPROSES,
            'nomor_surat' => '045/BPS/3209/2026',
        ]);

        $service = app(DigitalSignatureService::class);
        $ttdSurat = $service->sign($surat, $this->pimpinan, 'password123');
        $this->assertSame('surat', $ttdSurat->reference_type);
        $this->assertTrue($ttdSurat->isValid());

        // 2. SPJ
        $spj = Spj::factory()->create([
            'status' => Spj::STATUS_DISETUJUI,
            'nomor_spj' => 'SPJ/001/2026',
        ]);

        $ttdSpj = $service->sign($spj, $this->pimpinan, 'password123');
        $this->assertSame('spj', $ttdSpj->reference_type);
        $this->assertTrue($ttdSpj->isValid());

        // 3. Kuitansi
        $kuitansi = Kuitansi::factory()->create([
            'status' => Kuitansi::STATUS_DISETUJUI,
            'nomor_kuitansi' => 'KUIT/001/2026',
        ]);

        $adminKeuangan = User::factory()->create([
            'role' => Role::AdminKeuangan,
            'password' => bcrypt('password123'),
        ]);

        $ttdKuitansi = $service->sign($kuitansi, $adminKeuangan, 'password123');
        $this->assertSame('kuitansi', $ttdKuitansi->reference_type);
        $this->assertTrue($ttdKuitansi->isValid());
    }

    /**
     * Test halaman verifikasi publik dapat diakses tanpa login dan tidak membocorkan data dokumen privat.
     */
    public function test_halaman_verifikasi_publik_bisa_diakses_tanpa_login_dan_aman(): void
    {
        $sppd = Sppd::factory()->create([
            'status' => ApprovalStatus::Disetujui->value,
            'nomor_sppd' => '009/SPPD/BPS/2026',
            'maksud_perjalanan' => 'Koordinasi Survei Sosial Ekonomi Nasional',
        ]);

        $service = app(DigitalSignatureService::class);
        $ttd = $service->sign($sppd, $this->pimpinan, 'password123');

        // Akses sebagai tamu (guest) tanpa login
        $response = $this->get(route('tanda-tangan.verifikasi', $ttd->verification_code));

        $response->assertOk();
        $response->assertSee($ttd->verification_code);
        $response->assertSee($this->pimpinan->name);
        $response->assertSee('Kepala BPS Kabupaten Cirebon');
        $response->assertSee('Ditandatangani Internal');
        $response->assertSee('Tanda Tangan Digital Terverifikasi Sah');

        // Pastikan kode yang salah menghasilkan 404
        $this->get(route('tanda-tangan.verifikasi', 'KODE-PALSU-TIDAK-ADA'))
            ->assertNotFound();
    }

    /**
     * Test provider fake dapat digunakan untuk simulasi integrasi provider resmi.
     */
    public function test_provider_fake_dapat_digunakan_untuk_simulasi_provider_resmi(): void
    {
        $fakeProvider = new FakeDigitalSignatureProvider();
        $this->app->instance(DigitalSignatureProviderInterface::class, $fakeProvider);

        $sppd = Sppd::factory()->create([
            'status' => ApprovalStatus::Disetujui->value,
            'nomor_sppd' => '077/SPPD/BSRE/2026',
        ]);

        $service = app(DigitalSignatureService::class);
        $ttd = $service->sign($sppd, $this->pimpinan, 'password123');

        $this->assertSame('provider', $ttd->metode);
        $this->assertStringStartsWith('BSRE-', $ttd->verification_code);
        $this->assertSame('Ditandatangani Provider Resmi', $ttd->statusBadgeText());
        $this->assertTrue($ttd->isProvider());
        $this->assertCount(1, $fakeProvider->signedDocuments);
    }
}
