<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pengingat harian pukul 07:30 WIB (Agenda H-1, Batas Waktu Disposisi, dan SPJ Belum Selesai)
Schedule::command('sikat:kirim-pengingat')
    ->dailyAt('07:30')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();

// Pemeliharaan harian pukul 01:00 WIB (Pembersihan file temporary laporan & notifikasi lama sesuai SOP)
Schedule::command('sikat:pemeliharaan-harian')
    ->dailyAt('01:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping();
