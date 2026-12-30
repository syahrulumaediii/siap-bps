<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PegawaiCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nip' => '199001012015011001',
            'username' => 'rina.nurhaliza',
            'name' => 'Rina Nurhaliza',
            'jabatan' => 'Statistisi Ahli Pertama',
            'golongan' => 'III/b',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten/Kota',
            'tim_id' => null,
            'role' => 'pegawai',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_dapat_menambah_pegawai_dengan_password_awal_default_dan_pegawai_dapat_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.pegawai.store'), $this->payload());

        $response
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('success', 'Pegawai berhasil ditambahkan. Kata sandi awal menggunakan "password".');

        $pegawai = User::query()->where('nip', '199001012015011001')->firstOrFail();

        $this->assertSame(Role::Pegawai, $pegawai->role);
        $this->assertTrue($pegawai->is_active);
        $this->assertNotSame('password', $pegawai->password);
        $this->assertTrue(Hash::check('password', $pegawai->password));

        $this->post('/logout');

        $loginResponse = $this->post('/login', [
            'username' => 'rina.nurhaliza',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($pegawai);
        $loginResponse->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_nip_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = User::factory()->create(['nip' => '199001012015011001']);

        $this->actingAs($admin)
            ->from(route('admin.pegawai.create'))
            ->post(route('admin.pegawai.store'), $this->payload())
            ->assertSessionHasErrors(['nip' => 'NIP sudah terdaftar.']);

        $this->assertSame(1, User::query()->where('nip', $existing->nip)->count());
    }

    public function test_nip_dengan_karakter_selain_angka_ditolak(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.pegawai.create'))
            ->post(route('admin.pegawai.store'), $this->payload(['nip' => '1990ABC']))
            ->assertSessionHasErrors(['nip' => 'NIP hanya boleh berisi angka.']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_admin_dapat_mengubah_data_pegawai(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create([
            'nip' => '199001012015011001',
            'name' => 'Nama Lama',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.pegawai.update', $pegawai),
            $this->payload(['name' => 'Nama Baru', 'jabatan' => 'Statistisi Ahli Muda'])
        );

        $response
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('success', 'Data pegawai berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $pegawai->id,
            'name' => 'Nama Baru',
            'jabatan' => 'Statistisi Ahli Muda',
        ]);
    }

    public function test_admin_dapat_reset_password_pegawai_menjadi_default(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create([
            'nip' => '199001012015011001',
            'password' => Hash::make('kata-sandi-lama'),
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.pegawai.reset-password', $pegawai));

        $response
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('success', 'Kata sandi pegawai berhasil direset ke "password".');

        $this->assertTrue(Hash::check('password', $pegawai->refresh()->password));
    }

    public function test_admin_tidak_dapat_menonaktifkan_dirinya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.pegawai.edit', $admin))
            ->put(route('admin.pegawai.update', $admin), $this->payload([
                'nip' => $admin->nip,
                'name' => $admin->name,
                'role' => 'admin',
                'is_active' => '0',
            ]));

        $response->assertSessionHasErrors('is_active');
        $this->assertTrue($admin->refresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.pegawai.toggle-status', $admin))
            ->assertSessionHas('error', 'Anda tidak dapat menonaktifkan akun sendiri.');

        $this->assertTrue($admin->refresh()->is_active);
    }

    public function test_admin_tidak_dapat_mengubah_role_dirinya_menjadi_pegawai(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.pegawai.edit', $admin))
            ->put(route('admin.pegawai.update', $admin), $this->payload([
                'nip' => $admin->nip,
                'name' => $admin->name,
                'role' => 'pegawai',
                'is_active' => '1',
            ]));

        $response->assertSessionHasErrors('role');
        $this->assertSame(Role::Admin, $admin->refresh()->role);
    }

    public function test_admin_tidak_dapat_menghapus_dirinya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.pegawai.destroy', $admin));

        $response
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('error', 'Anda tidak dapat menghapus akun sendiri.');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'deleted_at' => null,
        ]);
    }

    public function test_soft_delete_pegawai_bekerja(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.pegawai.destroy', $pegawai));

        $response
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('success', 'Data pegawai berhasil dihapus.');

        $this->assertSoftDeleted('users', ['id' => $pegawai->id]);
    }

    public function test_pencarian_dan_filter_pegawai_bekerja(): void
    {
        $admin = User::factory()->admin()->create();
        $timIpds = Tim::factory()->create(['nama' => 'Tim IPDS']);
        $timSosial = Tim::factory()->create(['nama' => 'Tim Sosial']);

        User::factory()->create([
            'name' => 'Pegawai Pencarian Unik',
            'tim_id' => $timIpds->id,
            'status_kepegawaian' => 'PNS',
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Pegawai Lain',
            'tim_id' => $timSosial->id,
            'status_kepegawaian' => 'PPPK',
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pegawai.index', [
            'cari' => 'Pencarian Unik',
            'tim' => $timIpds->id,
            'status_kepegawaian' => 'PNS',
            'role' => 'pegawai',
            'status_akun' => 'aktif',
        ]));

        $response
            ->assertOk()
            ->assertSee('Pegawai Pencarian Unik')
            ->assertDontSee('Pegawai Lain');
    }
}
