<?php

namespace Tests\Feature\FinalQa;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\Disposisi;
use App\Models\RoleDefinition;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
use App\Models\User;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class SikatFullSystemVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
    }

    public function test_seluruh_enam_role_resmi_dan_permission_tersedia(): void
    {
        $expectedRoles = [
            Role::Pegawai->value,
            Role::OperatorTim->value,
            Role::AdminUmum->value,
            Role::Verifikator->value,
            Role::AdminKeuangan->value,
            Role::Pimpinan->value,
        ];

        foreach ($expectedRoles as $roleName) {
            $roleDef = RoleDefinition::where('name', $roleName)->first();
            $this->assertNotNull($roleDef, "RoleDefinition {$roleName} harus tersedia.");
            $this->assertNotEmpty($roleDef->permissions, "RoleDefinition {$roleName} harus memiliki daftar permission.");
        }
    }

    public function test_command_pengingat_dan_pemeliharaan_harian_berjalan_sesuai_sop(): void
    {
        $pegawai = User::factory()->create([
            'nip' => '199201012020121001',
            'role' => Role::Pegawai,
        ]);
        $pimpinan = User::factory()->withRole(Role::Pimpinan)->create([
            'nip' => '198001012005011001',
        ]);

        // 1. Agenda besok (H-1)
        $agendaBesok = Agenda::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => now()->addDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
            'keterangan' => 'Agenda H-1',
        ]);

        // 2. Disposisi mendekati batas waktu
        $surat = Surat::create([
            'jenis' => 'masuk',
            'nomor_surat' => 'B-900/32090/2026',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_diterima' => now()->toDateString(),
            'pengirim' => 'BPS Provinsi Jawa Barat',
            'perihal' => 'Undangan Rekonsiliasi',
            'sifat' => 'penting',
            'status' => 'didisposisikan',
            'created_by' => $pimpinan->id,
        ]);

        Disposisi::create([
            'surat_id' => $surat->id,
            'dari_user_id' => $pimpinan->id,
            'kepada_user_id' => $pegawai->id,
            'instruksi' => 'Segera siapkan bahan paparan',
            'batas_waktu' => now()->addDay()->toDateString(),
            'status' => Disposisi::STATUS_BARU,
        ]);

        // 3. SPJ perlu revisi yang tertahan > 3 hari
        $spj = Spj::factory()->create([
            'agenda_id' => $agendaBesok->id,
            'nomor_spj' => 'SPJ-TEST-900',
            'jenis_spj' => 'Perjalanan Dinas Dalam Kabupaten',
            'total_diajukan' => 150000,
            'status' => Spj::STATUS_PERLU_REVISI,
            'created_by' => $pegawai->id,
        ]);
        Spj::whereKey($spj->id)->update(['updated_at' => now()->subDays(4)]);

        $this->artisan('sikat:kirim-pengingat')
            ->expectsOutputToContain('1 agenda, 1 disposisi, dan 1 SPJ')
            ->assertExitCode(0);

        $this->assertGreaterThanOrEqual(3, $pegawai->notifications()->count());

        // Uji pemeliharaan harian: buat file temp > 24 jam & notifikasi lama > 90 hari
        $tempDir = storage_path('app/temp');
        File::ensureDirectoryExists($tempDir);
        $tempFile = $tempDir.'/temp_qa_test.tmp';
        File::put($tempFile, 'temporary content');
        touch($tempFile, now()->subHours(30)->getTimestamp());

        $oldNotifId = (string) Str::uuid();
        DatabaseNotification::create([
            'id' => $oldNotifId,
            'type' => 'App\\Notifications\\AgendaReminderNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $pegawai->id,
            'data' => ['pesan' => 'Notifikasi lama'],
            'read_at' => now()->subDays(100),
        ]);

        $this->artisan('sikat:pemeliharaan-harian --clean-notifications')
            ->assertExitCode(0);

        $this->assertFileDoesNotExist($tempFile);
        $this->assertNull(DatabaseNotification::find($oldNotifId));
    }

    public function test_end_to_end_workflow_uat_lintas_role_dan_kelengkapan_dokumentasi(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();
        $adminKeuangan = User::factory()->withRole(Role::AdminKeuangan)->create();
        $pimpinan = User::factory()->withRole(Role::Pimpinan)->create();

        $agenda = Agenda::factory()->create([
            'user_id' => $pegawai->id,
            'laporan' => 'Pelaksanaan supervisi berjalan lancar sesuai SOP.',
        ]);

        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'status' => \App\Enums\ApprovalStatus::Disetujui,
            'created_by' => $pegawai->id,
        ]);

        $spj = Spj::factory()->create([
            'sppd_id' => $sppd->id,
            'agenda_id' => $agenda->id,
            'nomor_spj' => 'SPJ-2026-888',
            'jenis_spj' => 'Perjalanan Dinas',
            'total_diajukan' => 300000,
            'status' => Spj::STATUS_DRAFT,
            'created_by' => $pegawai->id,
        ]);

        // 1. Pegawai mengajukan SPJ
        $this->actingAs($pegawai)
            ->post(route('spj.ajukan', $spj))
            ->assertRedirect();
        $this->assertSame(Spj::STATUS_DIAJUKAN, $spj->fresh()->status);

        // 2. Verifikator memeriksa & memverifikasi SPJ
        $this->actingAs($verifikator)
            ->post(route('spj.update-status', $spj), [
                'status' => Spj::STATUS_DOKUMEN_DIPERIKSA,
                'catatan' => 'Berkas lengkap sedang diperiksa.',
            ])
            ->assertRedirect();

        $this->actingAs($verifikator)
            ->post(route('spj.update-status', $spj), [
                'status' => Spj::STATUS_DIVERIFIKASI,
                'catatan' => 'Nominal dan bukti sesuai.',
            ])
            ->assertRedirect();
        $this->assertSame(Spj::STATUS_DIVERIFIKASI, $spj->fresh()->status);

        // 3. Pimpinan menyetujui SPJ
        $this->actingAs($pimpinan)
            ->post(route('spj.update-status', $spj), [
                'status' => Spj::STATUS_DISETUJUI,
                'total_disetujui' => 300000,
                'catatan' => 'Disetujui untuk dicairkan.',
            ])
            ->assertRedirect();
        $this->assertSame(Spj::STATUS_DISETUJUI, $spj->fresh()->status);

        // 4. Admin Keuangan memproses pencairan sampai dicairkan
        $this->actingAs($adminKeuangan)
            ->post(route('spj.update-status', $spj), [
                'status' => Spj::STATUS_PROSES_PENCAIRAN,
                'catatan' => 'Proses transfer bendahara.',
            ])
            ->assertRedirect();

        $this->actingAs($adminKeuangan)
            ->post(route('spj.update-status', $spj), [
                'status' => Spj::STATUS_DICAIRKAN,
                'tanggal_pencairan' => now()->toDateString(),
                'catatan' => 'Dana telah dicairkan ke rekening pelaksana.',
            ])
            ->assertRedirect();

        $spjFinal = $spj->fresh();
        $this->assertSame(Spj::STATUS_DICAIRKAN, $spjFinal->status);
        $this->assertNotNull($spjFinal->tanggal_pencairan);
        $this->assertGreaterThanOrEqual(5, $spjFinal->histories()->count());
        $this->assertGreaterThan(0, AuditLog::where('modul', 'spj')->count());

        // Verifikasi seluruh dokumen wajib Tahap 17 tersedia
        $requiredDocs = [
            base_path('docs/BACKUP_RECOVERY.md'),
            base_path('docs/UAT_CHECKLIST.md'),
            base_path('docs/SECURITY_CHECKLIST.md'),
            base_path('docs/DEPLOYMENT.md'),
            base_path('docs/PANDUAN_PENGGUNA.md'),
            base_path('.env.example'),
        ];

        foreach ($requiredDocs as $docPath) {
            $this->assertFileExists($docPath);
        }
    }
}
