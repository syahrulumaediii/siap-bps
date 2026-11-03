<?php

namespace Database\Factories;

use App\Models\PengaturanLaporan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengaturanLaporan>
 */
class PengaturanLaporanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_penandatangan' => 'Eko Aprianto, SST, M.T.I.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Cirebon',
        ];
    }
}
