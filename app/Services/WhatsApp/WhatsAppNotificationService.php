<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppGatewayInterface;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\WhatsApp\Drivers\FakeWhatsAppGateway;
use App\Services\WhatsApp\Drivers\HttpWhatsAppGateway;
use App\Services\WhatsApp\Drivers\LogWhatsAppGateway;
use Illuminate\Support\Facades\App;

class WhatsAppNotificationService
{
    protected ?WhatsAppGatewayInterface $gateway = null;

    public function __construct(
        protected AuditLogger $auditLogger,
    ) {
    }

    /**
     * Dapatkan instance gateway aktif atau tetapkan gateway baru (misal saat testing).
     */
    public function getGateway(): WhatsAppGatewayInterface
    {
        if ($this->gateway !== null) {
            return $this->gateway;
        }

        if (App::bound(WhatsAppGatewayInterface::class)) {
            $this->gateway = App::make(WhatsAppGatewayInterface::class);

            return $this->gateway;
        }

        $provider = strtolower((string) config('services.whatsapp.provider', 'log'));

        $this->gateway = match ($provider) {
            'fake' => new FakeWhatsAppGateway(),
            'http', 'api' => new HttpWhatsAppGateway(),
            default => new LogWhatsAppGateway(),
        };

        return $this->gateway;
    }

    /**
     * Tetapkan gateway secara eksplisit (misal untuk test injection).
     */
    public function setGateway(WhatsAppGatewayInterface $gateway): self
    {
        $this->gateway = $gateway;

        return $this;
    }

    /**
     * Mengirim pesan notifikasi WhatsApp kepada pengguna dengan memverifikasi seluruh syarat bisnis.
     *
     * Syarat wajib:
     * 1. WHATSAPP_ENABLED = true
     * 2. Nomor WhatsApp pegawai tersedia
     * 3. Validasi nomor telepon format Indonesia
     * 4. Pengguna mengaktifkan preferensi WhatsApp (whatsapp_enabled = true)
     * 5. Kategori modul notifikasi diizinkan oleh preferensi pengguna
     */
    public function send(User $user, string $message, string $kategori): bool
    {
        // 1. Periksa apakah fitur WhatsApp aktif global
        if (! config('services.whatsapp.enabled', false)) {
            return false;
        }

        // 2. Periksa ketersediaan nomor WhatsApp pengguna
        if (empty($user->no_whatsapp)) {
            return false;
        }

        // 3. Validasi format nomor telepon Indonesia
        if (! User::isValidIndonesianPhone($user->no_whatsapp)) {
            return false;
        }

        // 4 & 5. Periksa preferensi notifikasi pengguna
        $preferensi = $user->preferensiNotifikasi;
        if (! $preferensi || ! $preferensi->whatsapp_enabled) {
            return false;
        }

        if (! $preferensi->isCategoryEnabled($kategori)) {
            return false;
        }

        // Format nomor ke format internasional 628xxx
        $targetNumber = $user->formatWhatsAppNumber();
        if (! $targetNumber) {
            return false;
        }

        $success = $this->getGateway()->sendMessage($targetNumber, $message);

        if ($success) {
            $this->auditLogger->catat(
                'notifikasi',
                'kirim whatsapp',
                $user,
                null,
                [
                    'kategori' => $kategori,
                    'tujuan' => substr($targetNumber, 0, 5).'****',
                    'panjang_karakter' => strlen($message),
                ]
            );
        }

        return $success;
    }
}
