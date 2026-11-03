<?php

namespace Database\Factories;

use App\Models\Kegiatan;
use App\Models\Tim;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kegiatan>
 */
class KegiatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $periodeMulai = Carbon::create(2026, 1, 1)->addDays(fake()->numberBetween(0, 300));
        $periodeSelesai = $periodeMulai->copy()->addDays(fake()->numberBetween(0, 30));

        return [
            'kode' => null,
            'nama' => ucfirst(fake()->unique()->sentence(4)),
            'tim_id' => Tim::factory(),
            'ketua_tim_id' => null,
            'tahun' => 2026,
            'periode_mulai' => $periodeMulai->toDateString(),
            'periode_selesai' => $periodeSelesai->toDateString(),
            'jadwal_teks' => fake()->optional()->sentence(),
            'warna' => sprintf('#%06X', fake()->numberBetween(0, 0xFFFFFF)),
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the activity is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
