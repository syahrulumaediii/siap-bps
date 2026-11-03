<?php

namespace Tests\Feature\Admin;

use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_admin_menampilkan_ringkasan_akun_yang_akurat(): void
    {
        $admin = User::factory()->admin()->create();

        User::factory()->count(2)->create();
        User::factory()->inactive()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('activeUserCount', 3)
            ->assertViewHas('adminCount', 1)
            ->assertViewHas('employeeCount', 2)
            ->assertSee('Total akun aktif')
            ->assertSee('Status pengembangan');
    }

    public function test_peringatan_kata_sandi_awal_tampil_untuk_akun_admin_awal(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Kata sandi awal masih digunakan');
    }

    public function test_peringatan_kata_sandi_awal_tidak_tampil_setelah_password_diganti(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('kata-sandi-baru-yang-kuat'),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertDontSee('Kata sandi awal masih digunakan');
    }

    public function test_dashboard_admin_menggunakan_statistik_master_data_dan_mengecualikan_kegiatan_nonaktif(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();

        Tim::factory()->create();
        Kecamatan::factory()->count(3)->create();
        JenisKepentingan::factory()->count(3)->create();
        JenisKepentingan::factory()->create(['is_active' => false]);

        Kegiatan::factory()->count(2)->create([
            'tim_id' => $tim->id,
            'tahun' => 2026,
            'is_active' => true,
        ]);
        Kegiatan::factory()->inactive()->create([
            'tim_id' => $tim->id,
            'tahun' => 2026,
        ]);
        $pegawai = User::factory()->create(['name' => 'Pegawai Terbaru']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('teamCount', 2)
            ->assertViewHas('kecamatanCount', 3)
            ->assertViewHas('activeKegiatanCount', 2)
            ->assertViewHas('activeJenisKepentinganCount', 3)
            ->assertSee('Pegawai Terbaru')
            ->assertSee('Kegiatan terbaru')
            ->assertSee('Status pengembangan');
    }
}
