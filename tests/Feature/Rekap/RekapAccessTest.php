<?php

namespace Tests\Feature\Rekap;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapAccessTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function halamanRekap(): array
    {
        return [
            'admin.rekap.kegiatan' => 'Rekap Agenda per Kegiatan',
            'admin.rekap.pegawai' => 'Rekap Agenda per Pegawai',
            'admin.rekap.periode' => 'Rekap Kalender Pegawai per Periode',
            'admin.rekap.tujuan' => 'Rekap Agenda Berdasarkan Tujuan',
            'admin.rekap.jenis-kepentingan' => 'Rekap Berdasarkan Jenis Kepentingan',
        ];
    }

    public function test_admin_dapat_membuka_seluruh_halaman_rekap(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ($this->halamanRekap() as $route => $judul) {
            $this->actingAs($admin)
                ->get(route($route))
                ->assertOk()
                ->assertSee($judul);
        }
    }

    public function test_pegawai_mendapat_403_untuk_seluruh_route_rekap(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        foreach (array_keys($this->halamanRekap()) as $route) {
            $this->actingAs($pegawai)
                ->get(route($route))
                ->assertForbidden();
        }
    }

    public function test_tamu_diarahkan_ke_login_untuk_seluruh_route_rekap(): void
    {
        foreach (array_keys($this->halamanRekap()) as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_sidebar_admin_menampilkan_menu_dan_submenu_rekap(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertSee('Rekap')
            ->assertSee('Per Kegiatan')
            ->assertSee('Per Pegawai')
            ->assertSee('Per Periode')
            ->assertSee('Per Tujuan')
            ->assertSee(route('admin.rekap.kegiatan'), false)
            ->assertSee(route('admin.rekap.pegawai'), false)
            ->assertSee(route('admin.rekap.periode'), false)
            ->assertSee(route('admin.rekap.tujuan'), false)
            ->assertSee(route('admin.rekap.jenis-kepentingan'), false);
    }

    public function test_sidebar_pegawai_tidak_menampilkan_menu_rekap(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        $response = $this->actingAs($pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertDontSee('Per Kegiatan')
            ->assertDontSee(route('admin.rekap.kegiatan'), false)
            ->assertDontSee(route('admin.rekap.pegawai'), false)
            ->assertDontSee(route('admin.rekap.periode'), false)
            ->assertDontSee(route('admin.rekap.tujuan'), false)
            ->assertDontSee(route('admin.rekap.jenis-kepentingan'), false);
    }
}
