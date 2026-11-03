<?php

/*
|--------------------------------------------------------------------------
| Bootstrap pengujian SiKAT
|--------------------------------------------------------------------------
|
| Variabel lingkungan ditetapkan sebelum Laravel memuat .env agar pengujian
| tidak pernah menggunakan database kerja. Test memakai database MySQL
| terpisah bernama "sikat_testing".
|
*/

$testEnvironment = [
    'APP_ENV' => 'testing',
    'APP_NAME' => 'SiKAT',
    'APP_KEY' => 'base64:2fl+Ktvkfl+Fuz4Qp/A75G2RTiWVA/ZoKZvp6fiiM10=',
    'APP_DEBUG' => 'true',
    'APP_URL' => 'http://localhost',
    'APP_LOCALE' => 'id',
    'APP_FALLBACK_LOCALE' => 'en',
    'APP_FAKER_LOCALE' => 'id_ID',
    'APP_TIMEZONE' => 'Asia/Jakarta',
    'APP_MAINTENANCE_DRIVER' => 'file',
    'BCRYPT_ROUNDS' => '4',
    'BROADCAST_CONNECTION' => 'null',
    'CACHE_STORE' => 'array',
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => getenv('SIKAT_TEST_DB_HOST') ?: '127.0.0.1',
    'DB_PORT' => getenv('SIKAT_TEST_DB_PORT') ?: '3306',
    'DB_DATABASE' => getenv('SIKAT_TEST_DB_DATABASE') ?: 'sikat_testing',
    'DB_USERNAME' => getenv('SIKAT_TEST_DB_USERNAME') ?: 'root',
    'DB_PASSWORD' => getenv('SIKAT_TEST_DB_PASSWORD') ?: '',
    'DB_URL' => '',
    'MAIL_MAILER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'SESSION_DRIVER' => 'array',
    'PULSE_ENABLED' => 'false',
    'TELESCOPE_ENABLED' => 'false',
    'NIGHTWATCH_ENABLED' => 'false',
];

foreach ($testEnvironment as $key => $value) {
    putenv("{$key}={$value}");
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

require __DIR__.'/../vendor/autoload.php';
