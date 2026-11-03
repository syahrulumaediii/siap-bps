<?php

namespace Database\Factories;

use App\Models\BuktiPengeluaran;
use App\Models\PengeluaranRiil;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BuktiPengeluaran>
 */
class BuktiPengeluaranFactory extends Factory
{
    protected $model = BuktiPengeluaran::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pengeluaran_riil_id' => PengeluaranRiil::factory(),
            'nama_file' => 'nota_pengeluaran_'.fake()->numberBetween(100, 999).'.jpg',
            'path' => 'bukti_pengeluaran/fake/'.fake()->uuid().'.jpg',
            'tipe_file' => 'image/jpeg',
            'ukuran' => fake()->numberBetween(50000, 2000000),
        ];
    }
}
