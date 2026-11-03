<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cuti>
 */
class CutiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tanggalMulai = Carbon::create(2026, 10, 10)->addDays(fake()->numberBetween(0, 40));
        $tanggalSelesai = $tanggalMulai->copy()->addDays(fake()->numberBetween(0, 3));

        return [
            'user_id' => User::factory()
                ->state(['role' => Role::Pegawai, 'is_active' => true])
                ->for(Tim::factory(), 'tim'),
            'tanggal_mulai' => $tanggalMulai->toDateString(),
            'tanggal_selesai' => $tanggalSelesai->toDateString(),
            'jenis_cuti' => fake()->randomElement([
                'Cuti Tahunan',
                'Cuti Sakit',
                'Cuti Alasan Penting',
                'Cuti Melahirkan',
                'Lainnya',
            ]),
            'keterangan' => fake()->optional()->sentence(),
            'created_by' => null,
        ];
    }
}
