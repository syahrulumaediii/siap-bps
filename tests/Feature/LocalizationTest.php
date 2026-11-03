<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    public function test_aplikasi_menggunakan_zona_waktu_asia_jakarta(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('Asia/Jakarta', now()->timezoneName);
    }

    public function test_aplikasi_menggunakan_bahasa_indonesia(): void
    {
        $this->assertSame('id', app()->getLocale());

        $tanggal = Carbon::create(2026, 10, 22, 9, 0, 0, 'Asia/Jakarta');

        $this->assertSame('Kamis, 22 Oktober 2026', $tanggal->translatedFormat('l, d F Y'));
    }
}
