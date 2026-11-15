<?php

namespace App\Services\WhatsApp\Drivers;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class WahaWhatsAppGateway implements WhatsAppGatewayInterface
{
    public function __construct(
        protected ?string $apiUrl = null,
        protected ?string $apiToken = null,
        protected ?string $session = null,
    ) {
        $this->apiUrl = rtrim((string) ($this->apiUrl ?: config('services.whatsapp.api_url', 'http://localhost:3000')), '/');
        $this->apiToken = $this->apiToken ?: config('services.whatsapp.api_token');
        $this->session = $this->session ?: (config('services.whatsapp.sender') ?: 'default');
    }

    /**
     * Kirim pesan WhatsApp melalui WAHA (WhatsApp HTTP API).
     */
    public function sendMessage(string $recipientNo, string $message): bool
    {
        if (empty($this->apiUrl)) {
            Log::warning('[WAHA] URL server WAHA belum dikonfigurasi.');

            return false;
        }

        $chatId = $this->formatChatId($recipientNo);
        if ($chatId === null) {
            Log::warning('[WAHA] Nomor WhatsApp penerima tidak valid: '.$recipientNo);

            return false;
        }

        try {
            $request = Http::timeout(10)->acceptJson();

            if (! empty($this->apiToken)) {
                $request = $request->withHeaders([
                    'X-Api-Key' => $this->apiToken,
                ]);
            }

            $endpoint = str_ends_with($this->apiUrl, '/api/sendText')
                ? $this->apiUrl
                : $this->apiUrl.'/api/sendText';

            $response = $request->post($endpoint, [
                'chatId' => $chatId,
                'text' => $message,
                'session' => $this->session,
            ]);

            if (! $response->successful()) {
                Log::error('[WAHA] Gagal mengirim pesan: '.$response->status().' '.$response->body());

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::error('[WAHA] Exception saat pengiriman: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Normalisasi nomor HP Indonesia ke format chatId WAHA (628xxx@c.us).
     */
    private function formatChatId(string $phone): ?string
    {
        if (str_contains($phone, '@')) {
            return $phone;
        }

        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits.'@c.us';
    }
}

