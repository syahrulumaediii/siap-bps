<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login_saat_membuka_halaman_admin(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_pegawai_tidak_dapat_membuka_halaman_admin(): void
    {
        $pegawai = User::factory()->create();

        $response = $this->actingAs($pegawai)->get(route('admin.dashboard'));

        $response
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
    }

    public function test_admin_dapat_membuka_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Pusat kendali SIAP-BPS');
    }

    public function test_admin_diarahkan_ke_dashboard_admin_dari_dashboard_umum(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_pegawai_dapat_membuka_dashboard_pegawai(): void
    {
        $pegawai = User::factory()->create();

        $response = $this->actingAs($pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Dashboard Pegawai')
            ->assertSee('Ruang kerja saya');
    }
}
