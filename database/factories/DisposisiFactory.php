<?php

namespace Database\Factories;

use App\Models\Disposisi;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Disposisi>
 */
class DisposisiFactory extends Factory
{
    protected $model = Disposisi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'surat_id' => Surat::factory(),
            'dari_user_id' => User::factory(),
            'kepada_user_id' => User::factory(),
            'instruksi' => fake()->sentence(8),
            'batas_waktu' => fake()->dateTimeBetween('now', '+2 weeks')->format('Y-m-d'),
            'status' => Disposisi::STATUS_BARU,
            'dibaca_at' => null,
            'selesai_at' => null,
            'catatan_penyelesaian' => null,
        ];
    }
}
