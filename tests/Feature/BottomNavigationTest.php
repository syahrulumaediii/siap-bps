<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\RoleDefinition;
use App\Models\Tim;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BottomNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_pegawai_melihat_bottom_nav_dashboard_kalender_agenda_dan_cuti(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);

        $response = $this->actingAs($pegawai)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('id="mobile-bottom-nav"', false)
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('kalender.index'), false)
            ->assertSee(route('agenda.index'), false)
            ->assertSee(route('cuti-saya.index'), false)
            ->assertSee('Dashboard')
            ->assertSee('Kalender')
            ->assertSee('Agenda')
            ->assertSee('Cuti')
            ->assertDontSee('Verifikasi Pengeluaran');
    }

    public function test_kepala_tim_melihat_bottom_nav_dashboard_kalender_agenda_dan_cuti(): void
    {
        $kepalaTim = User::factory()->create(['role' => Role::Pegawai]);
        Tim::factory()->create(['kepala_tim_id' => $kepalaTim->id]);

        $response = $this->actingAs($kepalaTim)->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('id="mobile-bottom-nav"', false)
            ->assertSee(route('dashboard'), false)
            ->assertSee(route('kalender.index'), false)
            ->assertSee(route('agenda.index'), false)
            ->assertSee(route('cuti-saya.index'), false)
            ->assertSee('Dashboard')
            ->assertSee('Kalender')
            ->assertSee('Agenda')
            ->assertSee('Cuti');
    }

    public function test_pimpinan_melihat_bottom_nav_dashboard_agenda_cuti_dan_verifikasi_pengeluaran(): void
    {
        $pimpinan = User::factory()->create([
            'role' => Role::Pimpinan,
            'name' => 'Kepala BPS Kabupaten Cirebon',
        ]);
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($pimpinan)->get(route('pimpinan.dashboard'));

        $response
            ->assertOk()
            ->assertSee('id="mobile-bottom-nav"', false)
            ->assertSee(route('pimpinan.dashboard'), false)
            ->assertSee(route('pimpinan.persetujuan.index'), false)
            ->assertSee(route('persetujuan-cuti.index'), false)
            ->assertSee(route('pimpinan.pengeluaran.verifikasi'), false)
            ->assertSee('Dashboard')
            ->assertSee('Agenda')
            ->assertSee('Cuti')
            ->assertSee('Verifikasi Pengeluaran');
    }

    public function test_pimpinan_tanpa_izin_verifikasi_pengeluaran_tidak_menampilkan_tab_tersebut(): void
    {
        $rolePimpinan = RoleDefinition::query()->where('name', Role::Pimpinan->value)->firstOrFail();
        $rolePimpinan->permissions()->detach(
            $rolePimpinan->permissions()->where('permissions.name', 'pengeluaran.verify')->pluck('permissions.id')
        );

        $pimpinan = User::factory()->create(['role' => Role::Pimpinan]);

        $response = $this->actingAs($pimpinan)->get(route('pimpinan.dashboard'));

        $response
            ->assertOk()
            ->assertSee('id="mobile-bottom-nav"', false)
            ->assertSee(route('pimpinan.dashboard'), false)
            ->assertSee(route('pimpinan.persetujuan.index'), false)
            ->assertSee(route('persetujuan-cuti.index'), false)
            ->assertDontSee(route('pimpinan.pengeluaran.verifikasi'), false)
            ->assertSee('grid-cols-3', false);
    }

    public function test_admin_tidak_menampilkan_bottom_nav_pegawai_atau_pimpinan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('id="mobile-bottom-nav"', false);
    }
}
