<?php

namespace Database\Factories;

use App\Models\PengeluaranRiil;
use App\Models\Sppd;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PengeluaranRiil>
 */
class PengeluaranRiilFactory extends Factory
{
    protected $model = PengeluaranRiil::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sppd_id' => Sppd::factory(),
            'tanggal_pengeluaran' => fake()->dateTimeBetween('-1 month', 'now')->format('Y-m-d'),
            'jenis_pengeluaran' => fake()->randomElement(PengeluaranRiil::JENIS_PENGELUARAN),
            'uraian' => fake()->sentence(),
            'nominal' => fake()->randomElement([150000, 250000, 350000, 500000, 750000]),
            'lokasi' => fake()->city(),
            'status_verifikasi' => PengeluaranRiil::STATUS_DRAFT,
            'catatan_verifikator' => null,
            'created_by' => User::factory(),
            'verified_by' => null,
            'verified_at' => null,
        ];
    }

    /**
     * Status diverifikasi.
     */
    public function diverifikasi(?User $verifikator = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'verified_by' => $verifikator?->id ?? User::factory()->withRole(\App\Enums\Role::Verifikator),
            'verified_at' => now(),
        ]);
    }

    /**
     * Status revisi.
     */
    public function revisi(string $catatan = 'Kuitansi belum bermeterai'): static
    {
        return $this->state(fn (array $attributes): array => [
            'status_verifikasi' => PengeluaranRiil::STATUS_REVISI,
            'catatan_verifikator' => $catatan,
            'verified_by' => User::factory()->withRole(\App\Enums\Role::Verifikator),
            'verified_at' => now(),
        ]);
    }
}
