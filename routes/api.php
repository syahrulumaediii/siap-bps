<?php

use App\Http\Controllers\Api\V1\AgendaApiController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\CutiApiController;
use App\Http\Controllers\Api\V1\DashboardApiController;
use App\Http\Controllers\Api\V1\DokumentasiApiController;
use App\Http\Controllers\Api\V1\KalenderApiController;
use App\Http\Controllers\Api\V1\NotificationApiController;
use App\Http\Controllers\Api\V1\SpjApiController;
use App\Http\Controllers\Api\V1\SppdApiController;
use App\Http\Controllers\Api\V1\SuratDisposisiApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    // Endpoint Login Publik dengan Rate Limiter
    Route::post('/login', [AuthApiController::class, 'login'])
        ->middleware('throttle:api-login')
        ->name('login');

    // Seluruh Endpoint Terautentikasi Token Sanctum & Rate Limit API
    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function (): void {
        // Autentikasi & Profil
        Route::post('/logout', [AuthApiController::class, 'logout'])->name('logout');
        Route::get('/me', [AuthApiController::class, 'me'])->name('me');
        Route::put('/profile/password', [AuthApiController::class, 'updatePassword'])->name('profile.password');
        Route::put('/profile/preferensi-notifikasi', [AuthApiController::class, 'updatePreferensi'])->name('profile.preferensi');

        // Dashboard & Master Referensi
        Route::get('/dashboard', [DashboardApiController::class, 'index'])->name('dashboard');
        Route::get('/master/options', [DashboardApiController::class, 'masterOptions'])->name('master.options');

        // Agenda
        Route::get('/agenda', [AgendaApiController::class, 'index'])->name('agenda.index');
        Route::post('/agenda', [AgendaApiController::class, 'store'])->name('agenda.store');
        Route::get('/agenda/{agenda}', [AgendaApiController::class, 'show'])->whereNumber('agenda')->name('agenda.show');
        Route::put('/agenda/{agenda}', [AgendaApiController::class, 'update'])->whereNumber('agenda')->name('agenda.update');
        Route::delete('/agenda/{agenda}', [AgendaApiController::class, 'destroy'])->whereNumber('agenda')->name('agenda.destroy');

        // Cuti Saya
        Route::get('/cuti-saya', [CutiApiController::class, 'saya'])->name('cuti.saya');

        // Kalender
        Route::get('/kalender/events', [KalenderApiController::class, 'events'])->name('kalender.events');

        // Dokumentasi Agenda
        Route::post('/agenda/{agenda}/dokumentasi', [DokumentasiApiController::class, 'store'])
            ->whereNumber('agenda')
            ->name('agenda.dokumentasi.store');
        Route::get('/dokumentasi/{dokumentasi}/unduh', [DokumentasiApiController::class, 'download'])
            ->whereNumber('dokumentasi')
            ->name('dokumentasi.unduh');
        Route::delete('/agenda/{agenda}/dokumentasi/{dokumentasi}', [DokumentasiApiController::class, 'destroy'])
            ->whereNumber(['agenda', 'dokumentasi'])
            ->name('agenda.dokumentasi.destroy');

        // SPPD
        Route::get('/sppd', [SppdApiController::class, 'index'])->name('sppd.index');
        Route::get('/sppd/{sppd}', [SppdApiController::class, 'show'])->whereNumber('sppd')->name('sppd.show');
        Route::post('/sppd/{sppd}/submit', [SppdApiController::class, 'submit'])->whereNumber('sppd')->name('sppd.submit');

        // SPJ
        Route::get('/spj', [SpjApiController::class, 'index'])->name('spj.index');
        Route::get('/spj/{spj}', [SpjApiController::class, 'show'])->whereNumber('spj')->name('spj.show');
        Route::post('/spj/{spj}/dokumen/{dokumen}', [SpjApiController::class, 'uploadDokumen'])
            ->whereNumber(['spj', 'dokumen'])
            ->name('spj.dokumen.upload');

        // Surat & Disposisi
        Route::get('/surat', [SuratDisposisiApiController::class, 'suratIndex'])->name('surat.index');
        Route::get('/disposisi-saya', [SuratDisposisiApiController::class, 'disposisiSaya'])->name('disposisi.saya');
        Route::patch('/disposisi/{disposisi}/status', [SuratDisposisiApiController::class, 'updateDisposisiStatus'])
            ->whereNumber('disposisi')
            ->name('disposisi.status');

        // Notifikasi
        Route::get('/notifikasi', [NotificationApiController::class, 'index'])->name('notifikasi.index');
        Route::patch('/notifikasi/dibaca-semua', [NotificationApiController::class, 'markAllAsRead'])->name('notifikasi.read-all');
        Route::patch('/notifikasi/{id}/dibaca', [NotificationApiController::class, 'markAsRead'])->name('notifikasi.read');
    });
});
