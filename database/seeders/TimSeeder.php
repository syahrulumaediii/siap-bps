<?php

namespace Database\Seeders;

use App\Models\Tim;
use Database\Seeders\Concerns\ReadsCsv;
use Illuminate\Database\Seeder;

class TimSeeder extends Seeder
{
    use ReadsCsv;

    /**
     * Seed the initial teams from CSV.
     */
    public function run(): void
    {
        foreach ($this->readCsv('tim.csv') as $row) {
            $kode = $this->csvValue($row, 'kode');

            if ($kode === '') {
                continue;
            }

            $keterangan = $this->csvValue($row, 'keterangan');

            Tim::query()->updateOrCreate(
                ['kode' => $kode],
                [
                    'nama' => $this->csvValue($row, 'nama'),
                    'warna' => strtoupper($this->csvValue($row, 'warna')),
                    'keterangan' => $keterangan !== '' ? $keterangan : null,
                ]
            );
        }
    }
}
