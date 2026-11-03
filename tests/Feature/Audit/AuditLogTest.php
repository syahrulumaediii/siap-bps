<?php

namespace Tests\Feature\Audit;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Tim;
use App\Models\User;
use App\Services\AuditLogger;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
    }

    public function test_perubahan_lifecycle_model_mencatat_audit_log(): void
    {
        $admin = User::factory()->admin()->create();

        // 1. Tambah (created)
        $tim = Tim::query()->create([
            'nama' => 'Tim Audit Testing',
            'kode' => 'TAT',
            'warna' => '#10b981',
            'keterangan' => 'Keterangan tim',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'tim',
            'aksi' => 'tambah',
            'model_id' => $tim->id,
        ]);

        // 2. Ubah (updated)
        $tim->update(['nama' => 'Tim Audit Diperbarui']);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'tim',
            'aksi' => 'ubah',
            'model_id' => $tim->id,
        ]);

        // 3. Hapus (deleted)
        $tim->delete();

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'tim',
            'aksi' => 'hapus',
            'model_id' => $tim->id,
        ]);
    }

    public function test_audit_log_tidak_menyimpan_data_sensitif_seperti_kata_sandi(): void
    {
        $admin = User::factory()->admin()->create();

        $user = User::factory()->create([
            'password' => 'secret12345',
        ]);

        $log = AuditLog::query()
            ->where('modul', 'user')
            ->where('model_id', $user->id)
            ->where('aksi', 'tambah')
            ->first();

        $this->assertNotNull($log);
        $this->assertArrayNotHasKey('password', $log->nilai_baru ?? []);
        $this->assertArrayNotHasKey('remember_token', $log->nilai_baru ?? []);
    }

    public function test_audit_logger_service_dapat_mencatat_seluruh_aksi_standar(): void
    {
        $admin = User::factory()->admin()->create();
        $logger = app(AuditLogger::class);

        $aksiWajib = [
            'tambah', 'ubah', 'hapus', 'submit', 'verifikasi',
            'setujui', 'tolak', 'revisi', 'pencairan',
            'unduh dokumen', 'tanda tangan', 'kirim notifikasi',
        ];

        foreach ($aksiWajib as $aksi) {
            $log = $logger->catat(
                modul: 'keuangan',
                aksi: $aksi,
                model: $admin,
                nilaiLama: ['status' => 'sebelum'],
                nilaiBaru: ['status' => 'sesudah'],
                userId: $admin->id
            );

            $this->assertNotNull($log);
            $this->assertDatabaseHas('audit_logs', [
                'id' => $log->id,
                'modul' => 'keuangan',
                'aksi' => $aksi,
                'user_id' => $admin->id,
            ]);
        }
    }

    public function test_halaman_audit_log_hanya_dapat_diakses_pengguna_dengan_permission_audit_view(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.audit.index'))
            ->assertOk()
            ->assertSee('Audit Log');

        $this->actingAs($pegawai)
            ->get(route('admin.audit.index'))
            ->assertForbidden();
    }

    public function test_penyaringan_audit_log_berdasarkan_modul_dan_aksi(): void
    {
        $admin = User::factory()->admin()->create();
        $logger = app(AuditLogger::class);

        $logger->catat('sppd', 'submit', $admin, null, ['status' => 'diajukan'], $admin->id);
        $logger->catat('spj', 'verifikasi', $admin, null, ['status' => 'diperiksa'], $admin->id);

        $response = $this->actingAs($admin)
            ->get(route('admin.audit.index', ['modul' => 'sppd', 'aksi' => 'submit']));

        $response->assertOk();
        $response->assertSee('sppd');
        $response->assertSee('submit');

        $items = $response->viewData('audit');
        $this->assertTrue($items->contains('modul', 'sppd'));
        $this->assertFalse($items->contains('modul', 'spj'));
    }
}
