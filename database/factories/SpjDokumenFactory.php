<?php

namespace Database\Factories;

use App\Models\Spj;
use App\Models\SpjDokumen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpjDokumen>
 */
class SpjDokumenFactory extends Factory
{
    protected $model = SpjDokumen::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'spj_id' => Spj::factory(),
            'jenis_dokumen' => fake()->randomElement([
                'Surat Tugas Perjalanan Dinas',
                'Lembar SPPD yang Telah Ditandatangani / Cap',
                'Kuitansi & Bukti Pengeluaran Riil',
                'Laporan Hasil Perjalanan Dinas',
                'Foto Dokumentasi di Lokasi Tugas',
            ]),
            'nama_file' => 'dokumen_spj_'.fake()->numberBetween(100, 999).'.pdf',
            'path' => 'spj/fake/'.fake()->uuid().'.pdf',
            'tipe_file' => 'application/pdf',
            'ukuran' => fake()->numberBetween(50000, 2000000),
            'is_required' => true,
        ];
    }
}
