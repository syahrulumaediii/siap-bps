<?php

namespace App\Notifications\Channels;

use App\Models\User;
use App\Services\WhatsApp\WhatsAppNotificationService;
use Illuminate\Notifications\Notification;

class WhatsAppChannel
{
    public function __construct(
        protected WhatsAppNotificationService $whatsAppService,
    ) {
    }

    /**
     * Kirim notifikasi yang diberikan melalui WhatsApp.
     */
    public function send(mixed $notifiable, Notification $notification): void
    {
        if (! $notifiable instanceof User) {
            return;
        }

        if (! method_exists($notification, 'toWhatsApp')) {
            return;
        }

        $message = $notification->toWhatsApp($notifiable);
        if (empty($message)) {
            return;
        }

        $kategori = method_exists($notification, 'kategori')
            ? $notification->kategori()
            : 'umum';

        $this->whatsAppService->send($notifiable, $message, $kategori);
    }
}
