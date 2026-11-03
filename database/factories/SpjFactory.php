<?php

namespace Database\Factories;

use App\Models\Agenda;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Spj>
 */
class SpjFactory extends Factory
{
    protected $model = Spj::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sppd_id' => null,
            'agenda_id' => Agenda::factory(),
            'nomor_spj' => fake()->unique()->numerify('###/SPJ/BPS/').now()->format('m/Y'),
            'jenis_spj' => fake()->randomElement(Spj::JENIS_SPJ),
            'total_diajukan' => fake()->randomElement([500000, 1000000, 1500000, 2500000]),
            'total_disetujui' => null,
            'status' => Spj::STATUS_DRAFT,
            'tanggal_pengajuan' => null,
            'tanggal_pencairan' => null,
            'created_by' => User::factory(),
            'current_handler_id' => null,
        ];
    }

    /**
     * State dengan SPPD.
     */
    public function withSppd(?Sppd $sppd = null): static
    {
        return $this->state(function (array $attributes) use ($sppd): array {
            $sppdInstance = $sppd ?? Sppd::factory()->create();

            return [
                'sppd_id' => $sppdInstance->id,
                'agenda_id' => $sppdInstance->agenda_id,
                'jenis_spj' => 'SPJ Perjalanan Dinas',
            ];
        });
    }

    /**
     * State status diajukan.
     */
    public function diajukan(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Spj::STATUS_DIAJUKAN,
            'tanggal_pengajuan' => now()->format('Y-m-d'),
        ]);
    }

    /**
     * State status dicairkan.
     */
    public function dicairkan(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => Spj::STATUS_DICAIRKAN,
            'tanggal_pengajuan' => now()->subDays(5)->format('Y-m-d'),
            'tanggal_pencairan' => now()->format('Y-m-d'),
            'total_disetujui' => $attributes['total_diajukan'] ?? 1500000,
        ]);
    }
}
