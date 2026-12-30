<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('##################'),
            'username' => fake()->unique()->regexify('[a-z]{5,10}[0-9]{2,4}'),
            'email' => fake()->safeEmail(),
            'no_whatsapp' => '0812' . fake()->numerify('########'),
            'name' => fake()->name(),
            'jabatan' => fake()->randomElement([
                'Statistisi Ahli Muda',
                'Statistisi Ahli Pertama',
                'Pranata Komputer Ahli Muda',
                'Pengelola Data Statistik',
            ]),
            'golongan' => fake()->randomElement(['III/a', 'III/b', 'III/c', 'III/d', 'IV/a']),
            'status_kepegawaian' => fake()->randomElement(['PNS', 'PPPK']),
            'unit_kerja' => 'BPS Kabupaten Cirebon',
            'tim_id' => null,
            'role' => Role::Pegawai,
            'is_active' => true,
            'password' => static::$password ??= Hash::make('password'),
        ];
    }

    /**
     * Indicate that the user is an administrator.
     */
    public function admin(): static
    {
        return $this->state(fn(array $attributes): array => [
            'role' => Role::Admin,
        ]);
    }

    public function verifikator(): static
    {
        return $this->admin();
    }

    /**
     * Set a specific role for the user.
     */
    public function withRole(Role $role): static
    {
        return $this->state(fn(array $attributes): array => [
            'role' => $role,
        ]);
    }

    public function pimpinan(): static
    {
        return $this->withRole(Role::Pimpinan);
    }

    public function pegawai(): static
    {
        return $this->withRole(Role::Pegawai);
    }

    /**
     * Indicate that the user is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn(array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
