<?php

namespace App\Services\WhatsApp\Drivers;

use App\Contracts\WhatsAppGatewayInterface;

class FakeWhatsAppGateway implements WhatsAppGatewayInterface
{
    /**
     * @var array<int, array{recipient: string, message: string, sent_at: string}>
     */
    protected array $sentMessages = [];

    /**
     * Simpan pesan ke antrean internal untuk keperluan testing.
     */
    public function sendMessage(string $recipientNo, string $message): bool
    {
        $this->sentMessages[] = [
            'recipient' => $recipientNo,
            'message' => $message,
            'sent_at' => now()->toDateTimeString(),
        ];

        return true;
    }

    /**
     * Dapatkan semua pesan yang telah terkirim.
     *
     * @return array<int, array{recipient: string, message: string, sent_at: string}>
     */
    public function getSentMessages(): array
    {
        return $this->sentMessages;
    }

    /**
     * Periksa apakah pesan telah dikirim ke nomor tertentu.
     */
    public function hasSentTo(string $recipientNo): bool
    {
        foreach ($this->sentMessages as $msg) {
            if ($msg['recipient'] === $recipientNo) {
                return true;
            }
        }

        return false;
    }

    /**
     * Dapatkan pesan terakhir yang dikirim.
     *
     * @return array{recipient: string, message: string, sent_at: string}|null
     */
    public function lastMessage(): ?array
    {
        return empty($this->sentMessages) ? null : end($this->sentMessages);
    }

    /**
     * Hitung total pesan yang terkirim.
     */
    public function count(): int
    {
        return count($this->sentMessages);
    }

    /**
     * Kosongkan riwayat pesan fake.
     */
    public function reset(): void
    {
        $this->sentMessages = [];
    }
}
