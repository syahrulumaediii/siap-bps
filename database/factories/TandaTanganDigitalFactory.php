<?php

namespace Database\Factories;

use App\Models\Sppd;
use App\Models\TandaTanganDigital;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TandaTanganDigital>
 */
class TandaTanganDigitalFactory extends Factory
{
    protected $model = TandaTanganDigital::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $datePrefix = date('Ymd');
        $randomPart = strtoupper(Str::random(8));

        return [
            'reference_type' => 'sppd',
            'reference_id' => Sppd::factory(),
            'user_id' => User::factory(),
            'nama_penandatangan' => fake()->name(),
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'peran_penandatangan' => 'Pimpinan',
            'signed_at' => now(),
            'metode' => 'internal',
            'signature_hash' => hash('sha256', Str::random(32)),
            'signature_image_path' => null,
            'verification_code' => "SIG-{$datePrefix}-{$randomPart}",
            'metadata' => [
                'provider' => 'internal',
                'algorithm' => 'SHA-256',
            ],
        ];
    }
}
