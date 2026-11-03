<?php

namespace Database\Factories;

use App\Enums\ApprovalStatus;
use App\Models\Agenda;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sppd>
 */
class SppdFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'agenda_id' => Agenda::factory(),
            'nomor_sppd' => fake()->unique()->numerify('###/SPPD/3209/2026'),
            'nomor_surat_tugas' => fake()->bothify('ST/2026/####'),
            'user_id' => function (array $attributes) {
                return Agenda::find($attributes['agenda_id'])?->user_id ?? User::factory()->create()->id;
            },
            'pejabat_pemberi_tugas_id' => null,
            'kota_asal' => 'Sumber, Cirebon',
            'kota_tujuan' => fake()->city().', Kabupaten Cirebon',
            'tanggal_berangkat' => function (array $attributes) {
                return Agenda::find($attributes['agenda_id'])?->tanggal_mulai ?? now()->toDateString();
            },
            'tanggal_kembali' => function (array $attributes) {
                return Agenda::find($attributes['agenda_id'])?->tanggal_selesai ?? now()->addDay()->toDateString();
            },
            'alat_angkut' => 'Kendaraan Dinas',
            'maksud_perjalanan' => fake()->sentence(8),
            'tingkat_biaya' => 'Tingkat Standar',
            'status' => ApprovalStatus::Draft,
            'submitted_at' => null,
            'approved_at' => null,
            'created_by' => function (array $attributes) {
                return $attributes['user_id'];
            },
        ];
    }

    /**
     * Add default biaya items to the SPPD.
     */
    public function withBiaya(): static
    {
        return $this->afterCreating(function (Sppd $sppd) {
            SppdBiaya::query()->create([
                'sppd_id' => $sppd->id,
                'jenis_biaya' => 'Transport',
                'volume' => 1,
                'satuan' => 'PP',
                'tarif' => 150000,
                'keterangan' => 'Transport lokal',
            ]);

            SppdBiaya::query()->create([
                'sppd_id' => $sppd->id,
                'jenis_biaya' => 'Uang Harian',
                'volume' => $sppd->durasiHari(),
                'satuan' => 'OH',
                'tarif' => 120000,
                'keterangan' => 'Uang saku harian',
            ]);
        });
    }

    /**
     * Set status to Diajukan.
     */
    public function diajukan(): static
    {
        return $this->state(fn () => [
            'status' => ApprovalStatus::Diajukan,
            'submitted_at' => now(),
        ]);
    }

    /**
     * Set status to Disetujui.
     */
    public function disetujui(): static
    {
        return $this->state(fn () => [
            'status' => ApprovalStatus::Disetujui,
            'submitted_at' => now()->subDay(),
            'approved_at' => now(),
        ]);
    }
}
