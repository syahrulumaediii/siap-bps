<?php

namespace Database\Factories;

use App\Models\Tim;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tim>
 */
class TimFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => strtolower(fake()->unique()->bothify('tm-####')),
            'nama' => 'Tim '.fake()->unique()->bothify('??-###'),
            'warna' => fake()->randomElement(['#2563EB', '#16A34A', '#EA580C', '#7C3AED']),
            'keterangan' => fake()->optional()->sentence(),
        ];
    }
}
