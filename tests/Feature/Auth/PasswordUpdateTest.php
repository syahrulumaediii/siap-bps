<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_kata_sandi_dapat_diperbarui(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'kata-sandi-baru-123',
                'password_confirmation' => 'kata-sandi-baru-123',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile')
            ->assertSessionHas('success', 'Kata sandi berhasil diperbarui.');

        $this->assertTrue(Hash::check('kata-sandi-baru-123', $user->refresh()->password));
    }

    public function test_kata_sandi_saat_ini_harus_benar(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'kata-sandi-salah',
                'password' => 'kata-sandi-baru-123',
                'password_confirmation' => 'kata-sandi-baru-123',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'current_password')
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_kata_sandi_baru_minimal_delapan_karakter(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ]);

        $response
            ->assertSessionHasErrorsIn('updatePassword', 'password')
            ->assertRedirect('/profile');

        $this->assertTrue(Hash::check('password', $user->refresh()->password));
    }

    public function test_kata_sandi_baru_harus_kombinasi_huruf_angka_dan_simbol(): void
    {
        $user = User::factory()->create();

        $invalidPasswords = [
            '12345678',  // hanya angka
            'abcdefgh',  // hanya huruf
            'admin123',  // tanpa simbol
            'admin!@#',  // tanpa angka
            '12345!@#',  // tanpa huruf
        ];

        foreach ($invalidPasswords as $invalidPassword) {
            $response = $this
                ->actingAs($user)
                ->from('/profile')
                ->put('/password', [
                    'current_password' => 'password',
                    'password' => $invalidPassword,
                    'password_confirmation' => $invalidPassword,
                ]);

            $response
                ->assertSessionHasErrorsIn('updatePassword', 'password')
                ->assertRedirect('/profile');

            $this->assertTrue(
                Hash::check('password', $user->refresh()->password),
                "Kata sandi lemah '{$invalidPassword}' seharusnya ditolak."
            );
        }

        // Kombinasi lengkap (huruf, angka, simbol, >= 8 karakter) harus diterima
        $this->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => 'Admin123!',
                'password_confirmation' => 'Admin123!',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile')
            ->assertSessionHas('success', 'Kata sandi berhasil diperbarui.');

        $this->assertTrue(Hash::check('Admin123!', $user->refresh()->password));
    }
}
