<?php

namespace Database\Factories;

use App\Models\Surat;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Surat>
 */
class SuratFactory extends Factory
{
    protected $model = Surat::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jenis' => fake()->randomElement([Surat::JENIS_MASUK, Surat::JENIS_KELUAR]),
            'nomor_surat' => 'B-'.fake()->unique()->numerify('###').'/BPS/3209/'.fake()->year(),
            'tanggal_surat' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'tanggal_diterima' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'pengirim' => fake()->company(),
            'penerima' => 'Kepala BPS Kabupaten Cirebon',
            'perihal' => fake()->sentence(5),
            'ringkasan' => fake()->paragraph(),
            'klasifikasi' => fake()->randomElement(['HM.210', 'PR.100', 'KU.010', 'KP.300']),
            'sifat' => Surat::SIFAT_BIASA,
            'agenda_id' => null,
            'status' => Surat::STATUS_DITERIMA,
            'file_surat_path' => null,
            'created_by' => User::factory(),
        ];
    }

    public function masuk(): static
    {
        return $this->state(fn () => [
            'jenis' => Surat::JENIS_MASUK,
            'status' => Surat::STATUS_DITERIMA,
        ]);
    }

    public function keluar(): static
    {
        return $this->state(fn () => [
            'jenis' => Surat::JENIS_KELUAR,
            'status' => Surat::STATUS_DRAFT,
        ]);
    }

    public function rahasia(): static
    {
        return $this->state(fn () => [
            'sifat' => Surat::SIFAT_RAHASIA,
        ]);
    }
}
