<?php

namespace App\Services\WhatsApp\Drivers;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class HttpWhatsAppGateway implements WhatsAppGatewayInterface
{
    public function __construct(
        protected ?string $apiUrl = null,
        protected ?string $apiToken = null,
        protected ?string $sender = null,
    ) {
        $this->apiUrl = $this->apiUrl ?: config('services.whatsapp.api_url');
        $this->apiToken = $this->apiToken ?: config('services.whatsapp.api_token');
        $this->sender = $this->sender ?: config('services.whatsapp.sender');
    }

    /**
     * Kirim pesan WhatsApp melalui HTTP REST API Gateway.
     */
    public function sendMessage(string $recipientNo, string $message): bool
    {
        if (empty($this->apiUrl)) {
            Log::warning('[WhatsApp] URL Gateway belum dikonfigurasi.');

            return false;
        }

        try {
            $payload = [
                'target' => $recipientNo,
                'message' => $message,
                'sender' => $this->sender,
            ];

            $response = Http::timeout(10)
                ->withToken($this->apiToken ?: '')
                ->post($this->apiUrl, $payload);

            if (! $response->successful()) {
                Log::error('[WhatsApp] Gagal mengirim pesan HTTP: '.$response->body());

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::error('[WhatsApp] Exception saat pengiriman: '.$e->getMessage());

            return false;
        }
    }
}
