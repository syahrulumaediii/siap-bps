<?php

namespace Database\Factories;

use App\Models\PreferensiNotifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PreferensiNotifikasi>
 */
class PreferensiNotifikasiFactory extends Factory
{
    protected $model = PreferensiNotifikasi::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'internal_enabled' => true,
            'email_enabled' => false,
            'whatsapp_enabled' => false,
            'agenda_enabled' => true,
            'cuti_enabled' => true,
            'sppd_enabled' => true,
            'spj_enabled' => true,
            'surat_enabled' => true,
        ];
    }

    /**
     * Set all channels to enabled.
     */
    public function allChannels(): static
    {
        return $this->state(fn (array $attributes) => [
            'internal_enabled' => true,
            'email_enabled' => true,
            'whatsapp_enabled' => true,
        ]);
    }
}
