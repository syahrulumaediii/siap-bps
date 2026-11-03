<?php

namespace App\Notifications\Concerns;

use App\Notifications\Channels\WhatsAppChannel;

trait HasNotificationPreferences
{
    /**
     * Tentukan saluran pengiriman notifikasi berdasarkan preferensi pengguna.
     *
     * @param  mixed  $notifiable
     * @return array<int, string|class-string>
     */
    public function via(mixed $notifiable): array
    {
        $channels = [];
        $kategori = method_exists($this, 'kategori') ? $this->kategori() : 'umum';

        if (! is_object($notifiable) || ! method_exists($notifiable, 'preferensiNotifikasi')) {
            return ['database'];
        }

        $preferensi = $notifiable->preferensiNotifikasi;

        // 1. Saluran Notifikasi Internal Aplikasi (Database)
        if (! $preferensi || ($preferensi->internal_enabled && $preferensi->isCategoryEnabled($kategori))) {
            $channels[] = 'database';
        }

        // 2. Saluran Email (Mail Channel)
        if (
            $preferensi
            && $preferensi->email_enabled
            && $preferensi->isCategoryEnabled($kategori)
            && ! empty($notifiable->email)
        ) {
            $channels[] = 'mail';
        }

        // 3. Saluran WhatsApp
        if (
            $preferensi
            && $preferensi->whatsapp_enabled
            && $preferensi->isCategoryEnabled($kategori)
            && config('services.whatsapp.enabled', false)
            && ! empty($notifiable->no_whatsapp)
        ) {
            $channels[] = WhatsAppChannel::class;
        }

        return $channels;
    }
}
