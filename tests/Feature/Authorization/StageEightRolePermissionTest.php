<?php

namespace Tests\Feature\Authorization;

use App\Enums\Role;
use App\Models\Permission;
use App\Models\RoleDefinition;
use App\Models\User;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StageEightRolePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
    }

    public function test_role_lama_admin_dan_pegawai_tetap_berfungsi(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create();

        // Admin can access admin dashboard & pegawai list
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');

        $this->actingAs($admin)
            ->get(route('admin.pegawai.index'))
            ->assertOk();

        // Pegawai can access user dashboard & agenda
        $this->actingAs($pegawai)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Pegawai');

        $this->actingAs($pegawai)
            ->get(route('agenda.index'))
            ->assertOk();

        // Pegawai is blocked from admin dashboard & panel
        $this->actingAs($pegawai)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($pegawai)
            ->get(route('panel.dashboard'))
            ->assertForbidden();
    }

    public function test_role_admin_umum_dapat_mengelola_pegawai_tetapi_tidak_dapat_mengubah_role_master(): void
    {
        $adminUmum = User::factory()->adminUmum()->create();

        // AdminUmum can access admin area
        $this->actingAs($adminUmum)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($adminUmum)
            ->get(route('admin.pegawai.index'))
            ->assertOk();

        // AdminUmum cannot access superadmin role management
        $this->actingAs($adminUmum)
            ->get(route('admin.roles.index'))
            ->assertForbidden();
    }

    public function test_role_panel_keuangan_pimpinan_dan_verifikator_tidak_dapat_mengakses_master_data_admin(): void
    {
        $adminKeuangan = User::factory()->adminKeuangan()->create();
        $pimpinan = User::factory()->pimpinan()->create();
        $verifikator = User::factory()->verifikator()->create();

        foreach ([$adminKeuangan, $pimpinan, $verifikator] as $panelUser) {
            // Can access panel
            $this->actingAs($panelUser)
                ->get(route('panel.dashboard'))
                ->assertOk();

            // Cannot access admin master data
            $this->actingAs($panelUser)
                ->get(route('admin.dashboard'))
                ->assertForbidden();

            $this->actingAs($panelUser)
                ->get(route('admin.pegawai.index'))
                ->assertForbidden();

            $this->actingAs($panelUser)
                ->get(route('admin.kegiatan.index'))
                ->assertForbidden();
        }
    }

    public function test_operator_tim_tidak_dapat_mengakses_admin_atau_panel(): void
    {
        $operator = User::factory()->operatorTim()->create();

        $this->actingAs($operator)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($operator)
            ->get(route('panel.dashboard'))
            ->assertForbidden();

        $this->actingAs($operator)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_super_admin_dapat_mengubah_permission_role_lain(): void
    {
        $admin = User::factory()->admin()->create();
        $roleDef = RoleDefinition::query()->where('name', Role::Verifikator->value)->firstOrFail();

        $newPermissions = ['sppd.view-all', 'sppd.verify'];

        $response = $this->actingAs($admin)
            ->put(route('admin.roles.permissions.update', $roleDef), [
                'permissions' => $newPermissions,
            ]);

        $response->assertRedirect(route('admin.roles.index'));
        $this->assertEqualsCanonicalizing($newPermissions, $roleDef->fresh()->permissions->pluck('name')->all());
    }

    public function test_permission_super_admin_tidak_dapat_diubah(): void
    {
        $admin = User::factory()->admin()->create();
        $roleAdmin = RoleDefinition::query()->where('name', Role::Admin->value)->firstOrFail();

        $response = $this->actingAs($admin)
            ->put(route('admin.roles.permissions.update', $roleAdmin), [
                'permissions' => ['master-data.view'],
            ]);

        $response->assertRedirect(route('admin.roles.index'));
        $response->assertSessionHas('error');
    }

    public function test_user_has_permission_dan_can_berfungsi_sesuai_matrix(): void
    {
        $pimpinan = User::factory()->pimpinan()->create();
        $pegawai = User::factory()->create();

        $this->assertTrue($pimpinan->hasPermission('agenda.approve'));
        $this->assertTrue($pimpinan->can('agenda.approve'));

        $this->assertFalse($pegawai->hasPermission('agenda.approve'));
        $this->assertFalse($pegawai->can('agenda.approve'));
    }
}
