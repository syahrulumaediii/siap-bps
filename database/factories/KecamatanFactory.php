<?php

namespace Database\Factories;

use App\Models\Kecamatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kecamatan>
 */
class KecamatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'nama' => 'KECAMATAN '.strtoupper(fake()->unique()->bothify('??-###')),
            'nilai_transport' => fake()->randomElement([75000, 85000, 95000, 105000, 115000, 125000, 135000, 140000, 150000, 170000]),
        ];
    }
}
