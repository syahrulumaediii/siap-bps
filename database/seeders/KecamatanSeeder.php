<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Database\Seeders\Concerns\ReadsCsv;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    use ReadsCsv;

    /**
     * Seed the initial districts from CSV.
     */
    public function run(): void
    {
        foreach ($this->readCsv('kecamatan.csv') as $row) {
            $kode = $this->csvValue($row, 'kode');

            if ($kode === '') {
                continue;
            }

            Kecamatan::query()->updateOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $this->csvValue($row, 'nama'),
                    'nilai_transport' => (float) ($this->csvValue($row, 'nilai_transport') ?: 0),
                ]
            );
        }
    }
}
