<?php

namespace Database\Factories;

use App\Models\JenisKepentingan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JenisKepentingan>
 */
class JenisKepentinganFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => ucfirst(fake()->unique()->words(2, true)),
            'is_active' => true,
        ];
    }
}
