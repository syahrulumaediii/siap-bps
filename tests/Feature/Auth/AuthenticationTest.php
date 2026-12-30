<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_ditampilkan_dengan_field_username(): void
    {
        $response = $this->get('/login');

        $response
            ->assertOk()
            ->assertSee('Username')
            ->assertSee('Kata Sandi')
            ->assertDontSee('name="email"', false);

        $this->assertFalse(Route::has('register'));
    }

    public function test_pegawai_dapat_login_menggunakan_username_dan_password(): void
    {
        $user = User::factory()->create([
            'username' => 'e_aprianto',
        ]);

        $response = $this->post('/login', [
            'username' => 'e_aprianto',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_admin_diarahkan_ke_dashboard_admin_setelah_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'username' => $admin->username,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_pegawai_tetap_diarahkan_ke_dashboard_pegawai_setelah_membuka_url_admin(): void
    {
        $user = User::factory()->create();

        $this->get('/admin/dashboard')->assertRedirect('/login');

        $response = $this->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_akun_nonaktif_tidak_dapat_login(): void
    {
        $user = User::factory()->inactive()->create();

        $response = $this->from('/login')->post('/login', [
            'username' => $user->username,
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['username' => __('auth.inactive')]);
    }

    public function test_password_salah_tidak_dapat_authentikasi(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', [
            'username' => $user->username,
            'password' => 'password-yang-salah',
        ]);

        $this->assertGuest();
        $response
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['username' => __('auth.failed')]);
    }

    public function test_login_tidak_menerima_email_sebagai_username(): void
    {
        $user = User::factory()->create();

        $response = $this->from('/login')->post('/login', [
            'email' => 'pegawai@example.com',
            'password' => 'password',
        ]);

        $this->assertGuest();
        $response
            ->assertRedirect('/login')
            ->assertSessionHasErrors('username');

        $this->assertNotNull($user->fresh());
    }

    public function test_pegawai_dapat_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kegagalan(): void
    {
        $user = User::factory()->create();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'username' => $user->username,
                'password' => 'kata-sandi-salah',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'username' => $user->username,
            'password' => 'kata-sandi-salah',
        ]);

        $this->assertGuest();
        $response
            ->assertRedirect('/login')
            ->assertSessionHasErrors('username');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            (string) session('errors')->first('username')
        );
    }
}
