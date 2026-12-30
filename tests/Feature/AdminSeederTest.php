<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_membuat_akun_admin_awal_dengan_password_ter_hash(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::query()->where('nip', AdminSeeder::NIP)->count());

        $admin = User::query()->where('nip', AdminSeeder::NIP)->firstOrFail();

        $this->assertSame('Administrator SIAP-BPS', $admin->name);
        $this->assertSame(AdminSeeder::USERNAME, $admin->username);
        $this->assertSame(Role::Admin, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertNotSame(AdminSeeder::PASSWORD, $admin->getRawOriginal('password'));
        $this->assertTrue(Hash::check(AdminSeeder::PASSWORD, $admin->password));
    }

    public function test_admin_awal_dapat_login_dan_melihat_peringatan_keamanan(): void
    {
        $this->seed(AdminSeeder::class);

        $response = $this->post('/login', [
            'username' => AdminSeeder::USERNAME,
            'password' => AdminSeeder::PASSWORD,
        ]);

        $response->assertRedirect(route('admin.dashboard', absolute: false));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kata sandi awal masih digunakan');
    }
}
