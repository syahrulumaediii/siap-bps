<?php

namespace Tests\Feature\Surat;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\Disposisi;
use App\Models\Surat;
use App\Models\SuratLampiran;
use App\Models\User;
use App\Notifications\DisposisiBaruNotification;
use App\Notifications\DisposisiStatusChangedNotification;
use App\Services\SuratWordService;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SuratDanDisposisiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
        Storage::fake('private');
    }

    public function test_pegawai_hanya_melihat_surat_dan_disposisi_yang_menjadi_haknya(): void
    {
        $pegawaiA = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);
        $pegawaiB = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);
        $pimpinan = User::factory()->create(['role' => Role::Pimpinan, 'is_active' => true]);

        // Surat milik A
        $suratA = Surat::factory()->masuk()->create([
            'nomor_surat' => '001/MASUK/A',
            'perihal' => 'Undangan Khusus Pegawai A',
            'created_by' => $pegawaiA->id,
        ]);

        // Surat milik B
        $suratB = Surat::factory()->masuk()->create([
            'nomor_surat' => '002/MASUK/B',
            'perihal' => 'Undangan Khusus Pegawai B',
            'created_by' => $pegawaiB->id,
        ]);

        // Pegawai A buka daftar surat masuk: hanya melihat surat A
        $responseA = $this->actingAs($pegawaiA)->get(route('surat.masuk'));
        $responseA->assertOk();
        $responseA->assertSee('001/MASUK/A');
        $responseA->assertDontSee('002/MASUK/B');

        // Pegawai A mencoba akses detail surat B: harus 403 Forbidden
        $responseDetailB = $this->actingAs($pegawaiA)->get(route('surat.show', $suratB));
        $responseDetailB->assertForbidden();

        // Pimpinan dapat melihat seluruh surat
        $responsePimpinan = $this->actingAs($pimpinan)->get(route('surat.masuk'));
        $responsePimpinan->assertOk();
        $responsePimpinan->assertSee('001/MASUK/A');
        $responsePimpinan->assertSee('002/MASUK/B');
    }

    public function test_surat_masuk_dapat_dibuat_dan_didisposisikan(): void
    {
        Notification::fake();

        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $pegawai = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);

        $fileMock = UploadedFile::fake()->create('surat_dinas.pdf', 500, 'application/pdf');

        // 1. Admin mencatat surat masuk
        $responseStore = $this->actingAs($admin)->post(route('surat.store'), [
            'jenis' => 'masuk',
            'nomor_surat' => 'B-101/BPS/3209/2026',
            'tanggal_surat' => '2026-10-27',
            'tanggal_diterima' => '2026-10-27',
            'pengirim' => 'BPS Provinsi Jawa Barat',
            'penerima' => 'Kepala BPS Kabupaten Cirebon',
            'perihal' => 'Surat Koordinasi Pelaksanaan Survei',
            'ringkasan' => 'Pelaksanaan survei lapangan terpadu tahun 2026.',
            'sifat' => 'penting',
            'file_surat' => $fileMock,
        ]);

        $responseStore->assertRedirect();
        $this->assertDatabaseHas('surat', [
            'nomor_surat' => 'B-101/BPS/3209/2026',
            'perihal' => 'Surat Koordinasi Pelaksanaan Survei',
            'status' => Surat::STATUS_DITERIMA,
        ]);

        $surat = Surat::where('nomor_surat', 'B-101/BPS/3209/2026')->firstOrFail();
        $this->assertNotNull($surat->file_surat_path);
        Storage::disk('private')->assertExists($surat->file_surat_path);

        // 2. Admin membuat disposisi kepada pegawai
        $responseDisposisi = $this->actingAs($admin)->post(route('disposisi.store', $surat), [
            'kepada_user_ids' => [$pegawai->id],
            'instruksi' => 'Harap berkoordinasi dengan tim teknis.',
            'batas_waktu' => '2026-11-05',
        ]);

        $responseDisposisi->assertRedirect();
        $this->assertDatabaseHas('disposisi', [
            'surat_id' => $surat->id,
            'dari_user_id' => $admin->id,
            'kepada_user_id' => $pegawai->id,
            'instruksi' => 'Harap berkoordinasi dengan tim teknis.',
            'status' => Disposisi::STATUS_BARU,
        ]);

        // Status surat berubah menjadi didisposisikan
        $this->assertEquals(Surat::STATUS_DIDISPOSISIKAN, $surat->fresh()->status);

        // Notifikasi diterima oleh pegawai
        Notification::assertSentTo(
            $pegawai,
            DisposisiBaruNotification::class
        );
    }

    public function test_penerima_disposisi_dapat_memperbarui_status_miliknya(): void
    {
        Notification::fake();

        $pemberi = User::factory()->create(['role' => Role::Pimpinan, 'is_active' => true]);
        $penerima = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);

        $surat = Surat::factory()->masuk()->create([
            'status' => Surat::STATUS_DIDISPOSISIKAN,
            'created_by' => $pemberi->id,
        ]);

        $disposisi = Disposisi::factory()->create([
            'surat_id' => $surat->id,
            'dari_user_id' => $pemberi->id,
            'kepada_user_id' => $penerima->id,
            'status' => Disposisi::STATUS_BARU,
        ]);

        // 1. Penerima menandai dibaca
        $this->actingAs($penerima)
            ->patch(route('disposisi.update-status', $disposisi), ['status' => 'dibaca'])
            ->assertRedirect();

        $this->assertEquals(Disposisi::STATUS_DIBACA, $disposisi->fresh()->status);
        $this->assertNotNull($disposisi->fresh()->dibaca_at);

        // 2. Penerima memulai proses
        $this->actingAs($penerima)
            ->patch(route('disposisi.update-status', $disposisi), ['status' => 'diproses'])
            ->assertRedirect();

        $this->assertEquals(Disposisi::STATUS_DIPROSES, $disposisi->fresh()->status);

        // 3. Penerima menyelesaikan disposisi dengan catatan
        $this->actingAs($penerima)
            ->patch(route('disposisi.update-status', $disposisi), [
                'status' => 'selesai',
                'catatan' => 'Pekerjaan telah diselesaikan sesuai arahan.',
            ])
            ->assertRedirect();

        $this->assertEquals(Disposisi::STATUS_SELESAI, $disposisi->fresh()->status);
        $this->assertNotNull($disposisi->fresh()->selesai_at);
        $this->assertEquals('Pekerjaan telah diselesaikan sesuai arahan.', $disposisi->fresh()->catatan_penyelesaian);

        // Status surat ikut terupdate menjadi selesai
        $this->assertEquals(Surat::STATUS_SELESAI, $surat->fresh()->status);

        // Pemberi disposisi menerima notifikasi perubahan status
        Notification::assertSentTo(
            $pemberi,
            DisposisiStatusChangedNotification::class
        );
    }

    public function test_pegawai_tidak_dapat_melihat_atau_mengunduh_lampiran_surat_privat_milik_pihak_lain(): void
    {
        $pemilik = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);
        $pihakLain = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);

        $surat = Surat::factory()->masuk()->create([
            'created_by' => $pemilik->id,
            'sifat' => Surat::SIFAT_RAHASIA,
        ]);

        $filePath = 'surat-lampiran/lampiran_rahasia.pdf';
        Storage::disk('private')->put($filePath, 'konten privat');

        $lampiran = $surat->lampiran()->create([
            'nama_file' => 'lampiran_rahasia.pdf',
            'path' => $filePath,
            'tipe_file' => 'application/pdf',
            'ukuran' => 1024,
        ]);

        // Pihak lain mencoba mengunduh lampiran surat rahasia pihak lain
        $response = $this->actingAs($pihakLain)->get(route('surat.lampiran.download', $lampiran));
        $response->assertForbidden();

        // Pemilik dapat mengunduh lampirannya
        $responsePemilik = $this->actingAs($pemilik)->get(route('surat.lampiran.download', $lampiran));
        $responsePemilik->assertOk();
    }

    public function test_riwayat_disposisi_dan_audit_log_tercatat(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $pegawai = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);

        $surat = Surat::factory()->masuk()->create(['created_by' => $admin->id]);

        $this->actingAs($admin)->post(route('disposisi.store', $surat), [
            'kepada_user_ids' => [$pegawai->id],
            'instruksi' => 'Instruksi audit test.',
        ]);

        // Cek pencatatan audit log disposisi
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'disposisi',
            'aksi' => 'create',
            'user_id' => $admin->id,
        ]);

        // Cek pencatatan perubahan status surat ke didisposisikan
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'surat',
            'aksi' => 'didisposisikan',
            'user_id' => $admin->id,
        ]);
    }

    public function test_template_surat_word_menghasilkan_docx_valid(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin, 'is_active' => true]);
        $pegawai = User::factory()->create(['role' => Role::Pegawai, 'is_active' => true]);

        $suratKeluar = Surat::factory()->keluar()->create([
            'nomor_surat' => 'B-999/3209/HM.210/2026',
            'tanggal_surat' => '2026-10-27',
            'penerima' => 'Kepala Dinas Kominfo Kabupaten Cirebon',
            'perihal' => 'Permohonan Narasumber Workshop Statistik',
            'ringkasan' => 'Bersama ini kami mohon kesediaan Bapak/Ibu menjadi narasumber.',
            'sifat' => Surat::SIFAT_PENTING,
            'created_by' => $admin->id,
        ]);

        $wordService = app(SuratWordService::class);

        // 1. Uji Word Surat Keluar
        $pathSuratKeluar = $wordService->generateSuratKeluar($suratKeluar);
        $this->assertFileExists($pathSuratKeluar);
        $this->assertGreaterThan(1000, filesize($pathSuratKeluar));

        // 2. Uji Word Lembar Disposisi
        $disposisi = Disposisi::factory()->create([
            'surat_id' => $suratKeluar->id,
            'dari_user_id' => $admin->id,
            'kepada_user_id' => $pegawai->id,
            'instruksi' => 'Tindaklanjuti dan siapkan materi workshop.',
        ]);

        $pathLembarDisposisi = $wordService->generateLembarDisposisi($suratKeluar);
        $this->assertFileExists($pathLembarDisposisi);
        $this->assertGreaterThan(1000, filesize($pathLembarDisposisi));

        // Bersihkan file temporary
        File::delete([$pathSuratKeluar, $pathLembarDisposisi]);
    }
}
