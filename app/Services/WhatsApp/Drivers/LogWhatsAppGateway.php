<?php

namespace App\Services\WhatsApp\Drivers;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Log;

class LogWhatsAppGateway implements WhatsAppGatewayInterface
{
    /**
     * Catat pengiriman WhatsApp ke log lokal/aplikasi.
     */
    public function sendMessage(string $recipientNo, string $message): bool
    {
        Log::info(sprintf('[WhatsApp Notification] Dikirim ke: %s | Pesan: %s', $recipientNo, $message));

        return true;
    }
}
