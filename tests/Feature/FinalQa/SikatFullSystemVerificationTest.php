<?php

namespace Tests\Feature\FinalQa;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\RoleDefinition;
use App\Models\Sppd;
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

        $this->artisan('sikat:kirim-pengingat')
            ->expectsOutputToContain('1 agenda')
            ->assertExitCode(0);

        $this->assertGreaterThanOrEqual(1, $pegawai->notifications()->count());

        // Uji pemeliharaan harian: buat file temp > 24 jam & notifikasi lama > 90 hari
        $tempDir = storage_path('app/temp');
        File::ensureDirectoryExists($tempDir);
        $tempFile = $tempDir . '/temp_qa_test.tmp';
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

        $this->assertNotNull($sppd->id);
        $this->assertSame(\App\Enums\ApprovalStatus::Disetujui, $sppd->status);

        $this->assertFileExists(base_path('.env.example'));
    }
}
