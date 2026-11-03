<?php

namespace Database\Seeders;

use App\Models\JenisKepentingan;
use Illuminate\Database\Seeder;

class JenisKepentinganSeeder extends Seeder
{
    /**
     * Seed the initial importance types.
     */
    public function run(): void
    {
        foreach ([
            'Dalam Kota',
            'Luar Kota',
            'Rapat/Pelatihan',
            'Lainnya',
        ] as $nama) {
            JenisKepentingan::query()->firstOrCreate(
                ['nama' => $nama],
                ['is_active' => true]
            );
        }
    }
}
