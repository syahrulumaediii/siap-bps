<?php

namespace Tests\Feature;

use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function masterRoutes(): array
    {
        return [
            route('admin.tim.index'),
            route('admin.pegawai.index'),
            route('admin.kecamatan.index'),
            route('admin.jenis-kepentingan.index'),
            route('admin.kegiatan.index'),
        ];
    }

    public function test_admin_dapat_membuka_seluruh_halaman_master_data(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ($this->masterRoutes() as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }

        foreach ([
            route('admin.tim.create'),
            route('admin.pegawai.create'),
            route('admin.kecamatan.create'),
            route('admin.jenis-kepentingan.create'),
            route('admin.kegiatan.create'),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_pegawai_mendapat_403_saat_membuka_halaman_master_data(): void
    {
        $pegawai = User::factory()->create();

        foreach ($this->masterRoutes() as $url) {
            $this->actingAs($pegawai)
                ->get($url)
                ->assertForbidden()
                ->assertSee('Akses Ditolak');
        }
    }

    public function test_pengguna_belum_login_diarahkan_ke_halaman_login(): void
    {
        foreach ($this->masterRoutes() as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_admin_dapat_membuka_form_edit_seluruh_master_data(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $pegawai = User::factory()->create();
        $kecamatan = Kecamatan::factory()->create();
        $jenisKepentingan = JenisKepentingan::factory()->create();
        $kegiatan = Kegiatan::factory()->create(['tim_id' => $tim->id]);

        foreach ([
            route('admin.tim.edit', $tim),
            route('admin.pegawai.edit', $pegawai),
            route('admin.kecamatan.edit', $kecamatan),
            route('admin.jenis-kepentingan.edit', $jenisKepentingan),
            route('admin.kegiatan.edit', $kegiatan),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
