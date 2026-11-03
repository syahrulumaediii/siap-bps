<?php

namespace Tests\Feature\Kalender;

use App\Enums\Role;
use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KalenderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_kalender(): void
    {
        $this->get(route('kalender.index'))->assertRedirect(route('login'));
        $this->get(route('admin.kalender.index'))->assertRedirect(route('login'));
    }

    public function test_endpoint_event_kalender_dilindungi_autentikasi(): void
    {
        $this->getJson(route('api.kalender.events', [
            'start' => '2026-10-01',
            'end' => '2026-11-01',
        ]))->assertUnauthorized();
    }

    public function test_pegawai_dapat_membuka_halaman_kalender_pribadi(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        $response = $this->actingAs($pegawai)->get(route('kalender.index'));

        $response
            ->assertOk()
            ->assertSee('Kalender Saya')
            ->assertSee('Tambah Agenda')
            ->assertSee('Klik tanggal kosong untuk menambahkan agenda.')
            ->assertSee('Tanggal yang sudah memiliki agenda atau cuti tidak dapat digunakan kembali untuk agenda baru.')
            ->assertSee('Data kalender gagal dimuat. Silakan muat ulang halaman.')
            ->assertSee('Informasi Cuti')
            ->assertDontSee('Ubah Cuti')
            ->assertSee('id="kalender"', false)
            ->assertSee('id="kalender-app"', false)
            ->assertSee('data-events-url="'.route('api.kalender.events').'"', false)
            ->assertSee('data-agenda-create-url="'.route('agenda.create').'"', false);
    }

    public function test_admin_dapat_membuka_halaman_kalender_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.kalender.index'));

        $response
            ->assertOk()
            ->assertSee('Kalender Agenda Pegawai')
            ->assertSee('Terapkan Filter')
            ->assertSee('Reset Filter')
            ->assertSee('Tambah Agenda')
            ->assertSee('Tambah Cuti')
            ->assertSee('Informasi Cuti')
            ->assertSee('Ubah Cuti')
            ->assertSee('id="kalender"', false)
            ->assertSee('data-is-admin="true"', false)
            ->assertSee('data-cuti-create-url="'.route('admin.cuti.create').'"', false);
    }

    public function test_pegawai_mendapat_403_saat_membuka_kalender_admin(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);

        $this->actingAs($pegawai)
            ->get(route('admin.kalender.index'))
            ->assertForbidden();
    }

    public function test_admin_yang_membuka_kalender_umum_diarahkan_ke_kalender_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('kalender.index'))
            ->assertRedirect(route('admin.kalender.index'));
    }

    public function test_sidebar_pegawai_dan_admin_memiliki_tautan_kalender_yang_aktif(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $admin = User::factory()->admin()->create();

        $this->actingAs($pegawai)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Kalender Saya')
            ->assertSee(route('kalender.index'), false);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kalender Agenda')
            ->assertSee(route('admin.kalender.index'), false);
    }

    public function test_halaman_kalender_pegawai_tidak_menampilkan_data_pegawai_lain(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Nama Pegawai Lain Yang Tidak Boleh Tampil',
            'nip' => '198812122024011999',
        ]);

        $response = $this->actingAs($pegawai)->get(route('kalender.index'));

        $response
            ->assertOk()
            ->assertDontSee($pegawaiLain->name)
            ->assertDontSee($pegawaiLain->nip);
    }

    public function test_kalender_admin_hanya_mengirim_opsi_pegawai_dan_kegiatan_yang_aktif(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawaiAktif = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Pegawai Aktif Kalender',
        ]);
        $pegawaiNonaktif = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => false,
            'name' => 'Pegawai Nonaktif Kalender',
        ]);
        $kegiatanAktif = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Aktif Kalender',
            'is_active' => true,
        ]);
        $kegiatanNonaktif = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Nonaktif Kalender',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kalender.index'));

        $response
            ->assertOk()
            ->assertSee($pegawaiAktif->name)
            ->assertDontSee($pegawaiNonaktif->name)
            ->assertSee($kegiatanAktif->nama)
            ->assertDontSee($kegiatanNonaktif->nama);
    }
}
