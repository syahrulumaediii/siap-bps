<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_menampilkan_data_pegawai_dan_form_kata_sandi(): void
    {
        $user = User::factory()->create([
            'name' => 'Siti Aminah',
            'nip' => '198501012010012001',
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PNS',
        ]);

        $response = $this->actingAs($user)->get('/profile');

        $response
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Siti Aminah')
            ->assertSee('198501012010012001')
            ->assertSee('Statistisi Ahli Muda')
            ->assertSee('III/c')
            ->assertSee('Ubah kata sandi')
            ->assertSee('Data kepegawaian hanya dapat diubah oleh Administrator SIAP-BPS.');
    }

    public function test_halaman_profil_dapat_diakses_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Administrator');
    }
}
