<?php

namespace Tests\Feature\Cuti;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CutiAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_membuka_daftar_cuti_seluruh_pegawai(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Pegawai Cuti Admin',
        ]);

        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'created_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.cuti.index'));

        $response
            ->assertOk()
            ->assertSee('Data Cuti Pegawai')
            ->assertSee('Pegawai Cuti Admin')
            ->assertSee('Tambah Cuti');
    }

    public function test_pegawai_mendapat_403_untuk_seluruh_route_admin_cuti(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $cuti = Cuti::factory()->create(['user_id' => $pegawai->id]);

        $this->actingAs($pegawai);

        $this->get(route('admin.cuti.index'))->assertForbidden();
        $this->get(route('admin.cuti.create'))->assertForbidden();
        $this->post(route('admin.cuti.store'), [])->assertForbidden();
        $this->get(route('admin.cuti.edit', $cuti))->assertForbidden();
        $this->put(route('admin.cuti.update', $cuti), [])->assertForbidden();
        $this->patch(route('admin.cuti.update', $cuti), [])->assertForbidden();
        $this->delete(route('admin.cuti.destroy', $cuti))->assertForbidden();
    }

    public function test_pegawai_hanya_melihat_cuti_miliknya_di_halaman_cuti_saya(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'jenis_cuti' => 'Cuti Tahunan',
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
        ]);
        Cuti::factory()->create([
            'user_id' => $pegawaiLain->id,
            'jenis_cuti' => 'Cuti Sakit',
            'tanggal_mulai' => '2026-11-02',
            'tanggal_selesai' => '2026-11-03',
        ]);

        $response = $this->actingAs($pegawai)->get(route('cuti-saya.index'));

        $response
            ->assertOk()
            ->assertSee('Cuti Saya')
            ->assertSee('Data cuti dikelola oleh administrator. Hubungi administrator jika terdapat data yang perlu diperbaiki.')
            ->assertSee('Cuti Tahunan')
            ->assertDontSee('Cuti Sakit')
            ->assertDontSee($pegawaiLain->name);
    }

    public function test_tamu_diarahkan_ke_login_saat_membuka_halaman_cuti_dan_agenda(): void
    {
        $this->get(route('cuti-saya.index'))->assertRedirect(route('login'));
        $this->get(route('agenda.index'))->assertRedirect(route('login'));
        $this->get(route('agenda.create'))->assertRedirect(route('login'));
        $this->get(route('admin.cuti.index'))->assertRedirect(route('login'));
        $this->get(route('admin.agenda.index'))->assertRedirect(route('login'));
    }

    public function test_admin_dapat_membuka_form_tambah_dan_ubah_cuti(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $cuti = Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.cuti.create'))
            ->assertOk()
            ->assertSee('Tambah Data Cuti')
            ->assertSee('Pegawai')
            ->assertSee('Jenis Cuti');

        $this->actingAs($admin)
            ->get(route('admin.cuti.edit', $cuti))
            ->assertOk()
            ->assertSee('Ubah Data Cuti')
            ->assertSee($pegawai->name);
    }

    public function test_halaman_cuti_saya_dapat_disaring_berdasarkan_bulan_dan_tahun(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        $cutiOktober = Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-21',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);
        Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2025-11-10',
            'tanggal_selesai' => '2025-11-11',
            'jenis_cuti' => 'Cuti Sakit',
        ]);

        $response = $this->actingAs($pegawai)->get(route('cuti-saya.index', [
            'bulan' => 10,
            'tahun' => 2026,
        ]));

        $response->assertOk();

        $this->assertSame(
            [$cutiOktober->id],
            $response->viewData('cuti')->getCollection()->pluck('id')->all()
        );
    }
}
