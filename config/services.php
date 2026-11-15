<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        'enabled' => env('WHATSAPP_ENABLED', false),
        'provider' => env('WHATSAPP_PROVIDER', 'log'),
        'api_url' => env('WHATSAPP_API_URL'),
        'api_token' => env('WHATSAPP_API_TOKEN'),
        'sender' => env('WHATSAPP_SENDER'),
    ],

    'digital_signature' => [
        'provider' => env('DIGITAL_SIGNATURE_PROVIDER', 'internal'),
        'enabled' => env('DIGITAL_SIGNATURE_ENABLED', true),
        'api_url' => env('DIGITAL_SIGNATURE_API_URL'),
        'api_key' => env('DIGITAL_SIGNATURE_API_KEY'),
        'client_id' => env('DIGITAL_SIGNATURE_CLIENT_ID'),
        'client_secret' => env('DIGITAL_SIGNATURE_CLIENT_SECRET'),
    ],

    'surat_tugas_sheet' => [
        'id' => env('SURAT_TUGAS_SHEET_ID', '1mM-yNcBKD4B8t6cKwPjZdyqQafbsaViJxci9D5fPpyo'),
        'gid' => env('SURAT_TUGAS_SHEET_GID', '1007967140'),
        'cache_seconds' => env('SURAT_TUGAS_SHEET_CACHE', 120),
    ],

    'tracking_spj' => [
        'url' => env('TRACKING_SPJ_URL', 'https://pasti-spj-batam.vercel.app/'),
    ],

    'arsip' => [
        'url' => env('ARSIP_API_URL'),
        'token' => env('ARSIP_API_TOKEN'),
        'timeout' => (int) env('ARSIP_API_TIMEOUT', 5),
    ],

];
