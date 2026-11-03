<?php

namespace Database\Factories;

use App\Models\Agenda;
use App\Models\Dokumentasi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Dokumentasi>
 */
class DokumentasiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaFile = 'dokumentasi-'.Str::lower(Str::random(8)).'.pdf';

        return [
            'agenda_id' => Agenda::factory(),
            'nama_file' => $namaFile,
            'path' => 'dokumentasi/0/'.Str::uuid()->toString().'.pdf',
            'tipe_file' => 'application/pdf',
            'ukuran' => fake()->numberBetween(50_000, 1_500_000),
        ];
    }
}
