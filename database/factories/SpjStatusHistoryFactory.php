<?php

namespace Database\Factories;

use App\Models\Spj;
use App\Models\SpjStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpjStatusHistory>
 */
class SpjStatusHistoryFactory extends Factory
{
    protected $model = SpjStatusHistory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'spj_id' => Spj::factory(),
            'status' => Spj::STATUS_DRAFT,
            'catatan' => null,
            'diproses_oleh' => User::factory(),
            'processed_at' => now(),
        ];
    }
}
