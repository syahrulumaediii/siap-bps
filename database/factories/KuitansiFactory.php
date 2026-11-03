<?php

namespace Database\Factories;

use App\Models\Kuitansi;
use App\Models\Sppd;
use App\Models\User;
use App\Support\Terbilang;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kuitansi>
 */
class KuitansiFactory extends Factory
{
    protected $model = Kuitansi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nominal = fake()->randomElement([500000, 1000000, 1500000, 2000000]);

        return [
            'sppd_id' => Sppd::factory(),
            'nomor_kuitansi' => fake()->numerify('###/KUIT/').now()->format('m/Y'),
            'tanggal' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'penerima' => fake()->name(),
            'nominal' => $nominal,
            'terbilang' => Terbilang::make($nominal),
            'keterangan' => 'Biaya perjalanan dinas BPS Kabupaten Cirebon',
            'status' => Kuitansi::STATUS_DRAFT,
            'created_by' => User::factory(),
        ];
    }
}
