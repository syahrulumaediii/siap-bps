<?php

namespace App\Contracts;

interface WhatsAppGatewayInterface
{
    /**
     * Kirim pesan teks WhatsApp ke nomor tujuan yang ditentukan.
     *
     * @param  string  $recipientNo
     * @param  string  $message
     * @return bool
     */
    public function sendMessage(string $recipientNo, string $message): bool;
}
