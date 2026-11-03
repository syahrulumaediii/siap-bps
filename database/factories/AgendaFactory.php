<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agenda>
 */
class AgendaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalMulai = Carbon::create(2026, 10, 10)->addDays(fake()->numberBetween(0, 30));
        $tanggalSelesai = $tanggalMulai->copy()->addDays(fake()->numberBetween(0, 2));

        return [
            'user_id' => User::factory()
                ->state(['role' => Role::Pegawai, 'is_active' => true])
                ->for(Tim::factory(), 'tim'),
            'kegiatan_id' => Kegiatan::factory(),
            'jenis_kepentingan_id' => JenisKepentingan::factory(),
            'kecamatan_id' => Kecamatan::factory(),
            'tujuan_lain' => null,
            'tanggal_mulai' => $tanggalMulai->toDateString(),
            'tanggal_selesai' => $tanggalSelesai->toDateString(),
            'no_surat_tugas' => fake()->optional()->bothify('ST/2026/####'),
            'keterangan' => fake()->optional()->sentence(),
            'laporan' => null,
            'created_by' => null,
        ];
    }
}
