<?php

use App\Http\Controllers\Admin\AdminAgendaController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminKalenderController;
use App\Http\Controllers\Admin\AdminKuitansiController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminPengeluaranRiilController;
use App\Http\Controllers\Admin\ApprovalFlowController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CutiController;
use App\Http\Controllers\Admin\JenisKepentinganController;
use App\Http\Controllers\Admin\KecamatanController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengaturanLaporanController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Admin\RekapExportController;
use App\Http\Controllers\Admin\RekapWordController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\TemplateLaporanController;
use App\Http\Controllers\Admin\TimController;
use App\Http\Controllers\AgendaApprovalController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\CutiSayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Panel\ApprovalHistoryController;
use App\Http\Controllers\Panel\VerifikasiPengeluaranController;
use App\Http\Controllers\PanelDashboardController;
use App\Http\Controllers\PengeluaranRiilController;
use App\Http\Controllers\PersetujuanCutiController;
use App\Http\Controllers\Pimpinan\ApprovalHistoryController as PimpinanApprovalHistoryController;
use App\Http\Controllers\Pimpinan\PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\VerifikasiPengeluaranController as PimpinanVerifikasiPengeluaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TandaTanganDigitalController;
use App\Http\Controllers\TimSayaController;
use App\Http\Controllers\VerifikasiTandaTanganController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function (): RedirectResponse {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/foto/{user}', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::delete('/profile/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');

    Route::get('/panduan', [\App\Http\Controllers\PanduanController::class, 'index'])
        ->name('panduan.index');

    Route::get('/kalender', [KalenderController::class, 'index'])
        ->name('kalender.index');
    Route::get('/api/kalender/events', [KalenderController::class, 'events'])
        ->name('api.kalender.events');

    Route::get('/api/surat-tugas-sheet', \App\Http\Controllers\SuratTugasSheetController::class)
        ->name('api.surat-tugas-sheet');
    Route::get('/api/arsip-surat-tugas', \App\Http\Controllers\ArsipSuratTugasController::class)
        ->name('api.arsip-surat-tugas');

    Route::resource('agenda', AgendaController::class);

    // Pengeluaran Riil & Kuitansi berbasis Agenda Kegiatan
    Route::prefix('agenda/{agenda}')->name('agenda.')->group(function (): void {
        // Pengeluaran Riil
        Route::get('/pengeluaran', [PengeluaranRiilController::class, 'index'])
            ->name('pengeluaran.index');
        Route::get('/pengeluaran/tambah', [PengeluaranRiilController::class, 'create'])
            ->name('pengeluaran.create');
        Route::post('/pengeluaran', [PengeluaranRiilController::class, 'store'])
            ->name('pengeluaran.store');
        Route::get('/pengeluaran/{pengeluaran}/edit', [PengeluaranRiilController::class, 'edit'])
            ->name('pengeluaran.edit');
        Route::put('/pengeluaran/{pengeluaran}', [PengeluaranRiilController::class, 'update'])
            ->name('pengeluaran.update');
        Route::delete('/pengeluaran/{pengeluaran}', [PengeluaranRiilController::class, 'destroy'])
            ->name('pengeluaran.destroy');
        Route::post('/pengeluaran/{pengeluaran}/verifikasi', [PengeluaranRiilController::class, 'verifikasi'])
            ->name('pengeluaran.verifikasi');
        Route::get('/pengeluaran/{pengeluaran}/bukti/{bukti}/unduh', [PengeluaranRiilController::class, 'downloadBukti'])
            ->name('pengeluaran.bukti.download');
        Route::delete('/pengeluaran/{pengeluaran}/bukti/{bukti}', [PengeluaranRiilController::class, 'destroyBukti'])
            ->name('pengeluaran.bukti.destroy');
        Route::get('/pengeluaran/unduh-word', [PengeluaranRiilController::class, 'unduhWord'])
            ->name('pengeluaran.unduh-word');
        Route::get('/pengeluaran/unduh-pdf', [PengeluaranRiilController::class, 'unduhPdf'])
            ->name('pengeluaran.unduh-pdf');
        Route::get('/pengeluaran/export-excel', [PengeluaranRiilController::class, 'exportExcel'])
            ->name('pengeluaran.export-excel');

        // Kuitansi Pembayaran
        Route::get('/kuitansi/tambah', [KuitansiController::class, 'create'])
            ->name('kuitansi.create');
        Route::post('/kuitansi', [KuitansiController::class, 'store'])
            ->name('kuitansi.store');
        Route::get('/kuitansi/{kuitansi}', [KuitansiController::class, 'show'])
            ->name('kuitansi.show');
        Route::get('/kuitansi/{kuitansi}/edit', [KuitansiController::class, 'edit'])
            ->name('kuitansi.edit');
        Route::put('/kuitansi/{kuitansi}', [KuitansiController::class, 'update'])
            ->name('kuitansi.update');
        Route::delete('/kuitansi/{kuitansi}', [KuitansiController::class, 'destroy'])
            ->name('kuitansi.destroy');
        Route::get('/kuitansi/{kuitansi}/unduh-word', [KuitansiController::class, 'unduhWord'])
            ->name('kuitansi.unduh-word');
        Route::get('/kuitansi/{kuitansi}/unduh-pdf', [KuitansiController::class, 'unduhPdf'])
            ->name('kuitansi.unduh-pdf');
    });

    // Notifikasi Internal Aplikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::get('/agenda/{agenda}/laporan-kegiatan', [LaporanController::class, 'laporanKegiatan'])
        ->name('agenda.laporan-kegiatan');
    Route::get('/agenda/{agenda}/laporan-translok', [LaporanController::class, 'laporanTranslok'])
        ->name('agenda.laporan-translok');
    Route::get('/agenda/{agenda}/laporan-kegiatan/pdf', [LaporanController::class, 'laporanKegiatanPdf'])
        ->name('agenda.laporan-kegiatan.pdf');
    Route::get('/agenda/{agenda}/laporan-translok/pdf', [LaporanController::class, 'laporanTranslokPdf'])
        ->name('agenda.laporan-translok.pdf');

    Route::post('/agenda/{agenda}/ajukan-persetujuan', [AgendaApprovalController::class, 'ajukan'])
        ->name('agenda.persetujuan.ajukan');

    // Cuti Saya (Pegawai)
    Route::get('/cuti-saya', [CutiSayaController::class, 'index'])
        ->name('cuti-saya.index');
    Route::get('/cuti-saya/ajukan', [CutiSayaController::class, 'create'])
        ->name('cuti-saya.create');
    Route::post('/cuti-saya', [CutiSayaController::class, 'store'])
        ->name('cuti-saya.store');
    Route::delete('/cuti-saya/{cuti}', [CutiSayaController::class, 'destroy'])
        ->name('cuti-saya.destroy');

    // Persetujuan Cuti & Tim Saya (Khusus Kepala Tim & Admin)
    Route::get('/persetujuan-cuti', [PersetujuanCutiController::class, 'index'])
        ->name('persetujuan-cuti.index');
    Route::post('/persetujuan-cuti/{cuti}/setujui', [PersetujuanCutiController::class, 'setujui'])
        ->name('persetujuan-cuti.setujui');
    Route::post('/persetujuan-cuti/{cuti}/tolak', [PersetujuanCutiController::class, 'tolak'])
        ->name('persetujuan-cuti.tolak');
    Route::get('/tim-saya', [TimSayaController::class, 'index'])
        ->name('tim-saya.index');

    Route::post('/agenda/{agenda}/dokumentasi', [DokumentasiController::class, 'store'])
        ->name('agenda.dokumentasi.store');
    Route::delete('/agenda/{agenda}/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])
        ->name('agenda.dokumentasi.destroy');
    Route::get('/agenda-dokumentasi/{dokumentasi}/lihat', [DokumentasiController::class, 'preview'])
        ->name('dokumentasi.preview');
    Route::get('/agenda-dokumentasi/{dokumentasi}/unduh', [DokumentasiController::class, 'download'])
        ->name('dokumentasi.download');

    // Tanda Tangan Digital Dokumen
    Route::post('/tanda-tangan/{type}/{id}', [TandaTanganDigitalController::class, 'sign'])
        ->whereIn('type', ['kuitansi'])
        ->whereNumber('id')
        ->name('tanda-tangan.sign');
});

// Verifikasi Publik Keaslian Tanda Tangan Digital
Route::get('/verifikasi/tanda-tangan/{verification_code}', [VerifikasiTandaTanganController::class, 'show'])
    ->name('tanda-tangan.verifikasi');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::get('/kalender', [AdminKalenderController::class, 'index'])
            ->name('kalender.index');

        Route::middleware('role:admin')->group(function (): void {
            Route::get('/roles', [RoleManagementController::class, 'index'])
                ->name('roles.index');
            Route::put('/roles/{role}/permissions', [RoleManagementController::class, 'updatePermissions'])
                ->name('roles.permissions.update');
            Route::get('/permissions', [PermissionController::class, 'index'])
                ->name('permissions.index');
        });

        Route::middleware('permission:approval.configure')->group(function (): void {
            Route::get('/persetujuan/flows', [ApprovalFlowController::class, 'index'])
                ->name('persetujuan.flows.index');
            Route::get('/persetujuan/flows/{approvalFlow}/edit', [ApprovalFlowController::class, 'edit'])
                ->name('persetujuan.flows.edit');
            Route::put('/persetujuan/flows/{approvalFlow}', [ApprovalFlowController::class, 'update'])
                ->name('persetujuan.flows.update');
        });

        Route::middleware('permission:audit.view')->group(function (): void {
            Route::get('/audit-log', [AuditLogController::class, 'index'])
                ->name('audit.index');
        });

        Route::get('/rekap/kegiatan', [RekapController::class, 'kegiatan'])
            ->name('rekap.kegiatan');
        Route::get('/rekap/pegawai', [RekapController::class, 'pegawai'])
            ->name('rekap.pegawai');
        Route::get('/rekap/periode', [RekapController::class, 'periode'])
            ->name('rekap.periode');
        Route::get('/rekap/tujuan', [RekapController::class, 'tujuan'])
            ->name('rekap.tujuan');
        Route::get('/rekap/jenis-kepentingan', [RekapController::class, 'jenisKepentingan'])
            ->name('rekap.jenis-kepentingan');

        Route::get('/rekap/kegiatan/word', [RekapWordController::class, 'kegiatan'])
            ->name('rekap.kegiatan.word');
        Route::get('/rekap/pegawai/word', [RekapWordController::class, 'pegawai'])
            ->name('rekap.pegawai.word');
        Route::get('/rekap/periode/word', [RekapWordController::class, 'periode'])
            ->name('rekap.periode.word');

        Route::middleware('permission:rekap.export')->group(function (): void {
            Route::get('/rekap/kegiatan/pdf', [RekapExportController::class, 'kegiatanPdf'])
                ->name('rekap.kegiatan.pdf');
            Route::get('/rekap/kegiatan/excel', [RekapExportController::class, 'kegiatanExcel'])
                ->name('rekap.kegiatan.excel');

            Route::get('/rekap/pegawai/pdf', [RekapExportController::class, 'pegawaiPdf'])
                ->name('rekap.pegawai.pdf');
            Route::get('/rekap/pegawai/excel', [RekapExportController::class, 'pegawaiExcel'])
                ->name('rekap.pegawai.excel');

            Route::get('/rekap/periode/pdf', [RekapExportController::class, 'periodePdf'])
                ->name('rekap.periode.pdf');
            Route::get('/rekap/periode/excel', [RekapExportController::class, 'periodeExcel'])
                ->name('rekap.periode.excel');

            Route::get('/rekap/tujuan/pdf', [RekapExportController::class, 'tujuanPdf'])
                ->name('rekap.tujuan.pdf');
            Route::get('/rekap/tujuan/excel', [RekapExportController::class, 'tujuanExcel'])
                ->name('rekap.tujuan.excel');

            Route::get('/rekap/jenis-kepentingan/pdf', [RekapExportController::class, 'jenisKepentinganPdf'])
                ->name('rekap.jenis-kepentingan.pdf');
            Route::get('/rekap/jenis-kepentingan/excel', [RekapExportController::class, 'jenisKepentinganExcel'])
                ->name('rekap.jenis-kepentingan.excel');
        });

        Route::get('/pengaturan-laporan', [PengaturanLaporanController::class, 'edit'])
            ->name('pengaturan-laporan.edit');
        Route::put('/pengaturan-laporan', [PengaturanLaporanController::class, 'update'])
            ->name('pengaturan-laporan.update');

        Route::get('/template-laporan', [TemplateLaporanController::class, 'index'])
            ->name('template-laporan.index');
        Route::post('/template-laporan/kegiatan', [TemplateLaporanController::class, 'updateKegiatan'])
            ->name('template-laporan.kegiatan.update');
        Route::post('/template-laporan/translok', [TemplateLaporanController::class, 'updateTranslok'])
            ->name('template-laporan.translok.update');
        Route::get('/template-laporan/{jenis}/unduh', [TemplateLaporanController::class, 'download'])
            ->whereIn('jenis', ['kegiatan', 'translok'])
            ->name('template-laporan.download');

        Route::post('/pegawai/{pegawai}/reset-password', [PegawaiController::class, 'resetPassword'])
            ->name('pegawai.reset-password');
        Route::patch('/pegawai/{pegawai}/toggle-status', [PegawaiController::class, 'toggleStatus'])
            ->name('pegawai.toggle-status');
        Route::patch('/jenis-kepentingan/{jenis_kepentingan}/toggle-status', [JenisKepentinganController::class, 'toggleStatus'])
            ->name('jenis-kepentingan.toggle-status');
        Route::patch('/kegiatan/{kegiatan}/toggle-status', [KegiatanController::class, 'toggleStatus'])
            ->name('kegiatan.toggle-status');

        Route::resource('/tim', TimController::class)->except(['show']);
        Route::resource('/pegawai', PegawaiController::class)->except(['show']);
        Route::resource('/kecamatan', KecamatanController::class)->except(['show']);
        Route::resource('/jenis-kepentingan', JenisKepentinganController::class)->except(['show']);
        Route::resource('/kegiatan', KegiatanController::class)->except(['show']);

        Route::resource('/cuti', CutiController::class)->except(['show']);
        Route::resource('/agenda', AdminAgendaController::class);

        // Pengeluaran Riil & Kuitansi Khusus Admin
        Route::prefix('agenda/{agenda}')->name('agenda.')->group(function (): void {
            // Pengeluaran Riil
            Route::get('/pengeluaran', [AdminPengeluaranRiilController::class, 'index'])
                ->name('pengeluaran.index');
            Route::get('/pengeluaran/tambah', [AdminPengeluaranRiilController::class, 'create'])
                ->name('pengeluaran.create');
            Route::post('/pengeluaran', [AdminPengeluaranRiilController::class, 'store'])
                ->name('pengeluaran.store');
            Route::get('/pengeluaran/{pengeluaran}/edit', [AdminPengeluaranRiilController::class, 'edit'])
                ->name('pengeluaran.edit');
            Route::put('/pengeluaran/{pengeluaran}', [AdminPengeluaranRiilController::class, 'update'])
                ->name('pengeluaran.update');
            Route::delete('/pengeluaran/{pengeluaran}', [AdminPengeluaranRiilController::class, 'destroy'])
                ->name('pengeluaran.destroy');
            Route::post('/pengeluaran/{pengeluaran}/verifikasi', [AdminPengeluaranRiilController::class, 'verifikasi'])
                ->name('pengeluaran.verifikasi');
            Route::get('/pengeluaran/{pengeluaran}/bukti/{bukti}/unduh', [AdminPengeluaranRiilController::class, 'downloadBukti'])
                ->name('pengeluaran.bukti.download');
            Route::delete('/pengeluaran/{pengeluaran}/bukti/{bukti}', [AdminPengeluaranRiilController::class, 'destroyBukti'])
                ->name('pengeluaran.bukti.destroy');
            Route::get('/pengeluaran/unduh-word', [AdminPengeluaranRiilController::class, 'unduhWord'])
                ->name('pengeluaran.unduh-word');
            Route::get('/pengeluaran/unduh-pdf', [AdminPengeluaranRiilController::class, 'unduhPdf'])
                ->name('pengeluaran.unduh-pdf');
            Route::get('/pengeluaran/export-excel', [AdminPengeluaranRiilController::class, 'exportExcel'])
                ->name('pengeluaran.export-excel');

            // Kuitansi Pembayaran
            Route::get('/kuitansi/tambah', [AdminKuitansiController::class, 'create'])
                ->name('kuitansi.create');
            Route::post('/kuitansi', [AdminKuitansiController::class, 'store'])
                ->name('kuitansi.store');
            Route::get('/kuitansi/{kuitansi}', [AdminKuitansiController::class, 'show'])
                ->name('kuitansi.show');
            Route::get('/kuitansi/{kuitansi}/edit', [AdminKuitansiController::class, 'edit'])
                ->name('kuitansi.edit');
            Route::put('/kuitansi/{kuitansi}', [AdminKuitansiController::class, 'update'])
                ->name('kuitansi.update');
            Route::delete('/kuitansi/{kuitansi}', [AdminKuitansiController::class, 'destroy'])
                ->name('kuitansi.destroy');
            Route::get('/kuitansi/{kuitansi}/unduh-word', [AdminKuitansiController::class, 'unduhWord'])
                ->name('kuitansi.unduh-word');
            Route::get('/kuitansi/{kuitansi}/unduh-pdf', [AdminKuitansiController::class, 'unduhPdf'])
                ->name('kuitansi.unduh-pdf');
        });

        Route::get('/agenda/{agenda}/laporan-kegiatan', [AdminLaporanController::class, 'laporanKegiatan'])
            ->name('agenda.laporan-kegiatan');
        Route::get('/agenda/{agenda}/laporan-translok', [AdminLaporanController::class, 'laporanTranslok'])
            ->name('agenda.laporan-translok');
        Route::get('/agenda/{agenda}/laporan-kegiatan/pdf', [AdminLaporanController::class, 'laporanKegiatanPdf'])
            ->name('agenda.laporan-kegiatan.pdf');
        Route::get('/agenda/{agenda}/laporan-translok/pdf', [AdminLaporanController::class, 'laporanTranslokPdf'])
            ->name('agenda.laporan-translok.pdf');

        Route::post('/agenda/{agenda}/dokumentasi', [DokumentasiController::class, 'store'])
            ->name('agenda.dokumentasi.store');
        Route::delete('/agenda/{agenda}/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])
            ->name('agenda.dokumentasi.destroy');
    });

Route::middleware(['auth', 'role:admin,pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function (): void {
        Route::get('/dashboard', PimpinanDashboardController::class)->name('dashboard');

        Route::middleware('permission:approval.view')->group(function (): void {
            Route::get('/persetujuan', [PimpinanApprovalHistoryController::class, 'index'])
                ->name('persetujuan.index');
            Route::get('/persetujuan/{modul}/{reference}', [PimpinanApprovalHistoryController::class, 'show'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.show');
            Route::post('/persetujuan/{modul}/{reference}/ajukan', [PimpinanApprovalHistoryController::class, 'ajukan'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.ajukan');
            Route::post('/persetujuan/{modul}/{reference}/verifikasi', [PimpinanApprovalHistoryController::class, 'verifikasi'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.verifikasi');
            Route::post('/persetujuan/{modul}/{reference}/setujui', [PimpinanApprovalHistoryController::class, 'setujui'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.setujui');
            Route::post('/persetujuan/{modul}/{reference}/tolak', [PimpinanApprovalHistoryController::class, 'tolak'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.tolak');
            Route::post('/persetujuan/{modul}/{reference}/revisi', [PimpinanApprovalHistoryController::class, 'revisi'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.revisi');
        });

        Route::middleware('permission:pengeluaran.verify')->group(function (): void {
            Route::get('/verifikasi-pengeluaran', [PimpinanVerifikasiPengeluaranController::class, 'index'])
                ->name('pengeluaran.verifikasi');
        });
    });

// Alias & backward compatibility untuk route 'panel.*'
Route::middleware(['auth', 'role:admin,pimpinan'])
    ->prefix('panel')
    ->name('panel.')
    ->group(function (): void {
        Route::get('/dashboard', PanelDashboardController::class)->name('dashboard');

        Route::middleware('permission:approval.view')->group(function (): void {
            Route::get('/persetujuan', [ApprovalHistoryController::class, 'index'])
                ->name('persetujuan.index');
            Route::get('/persetujuan/{modul}/{reference}', [ApprovalHistoryController::class, 'show'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.show');
            Route::post('/persetujuan/{modul}/{reference}/ajukan', [ApprovalHistoryController::class, 'ajukan'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.ajukan');
            Route::post('/persetujuan/{modul}/{reference}/verifikasi', [ApprovalHistoryController::class, 'verifikasi'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.verifikasi');
            Route::post('/persetujuan/{modul}/{reference}/setujui', [ApprovalHistoryController::class, 'setujui'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.setujui');
            Route::post('/persetujuan/{modul}/{reference}/tolak', [ApprovalHistoryController::class, 'tolak'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.tolak');
            Route::post('/persetujuan/{modul}/{reference}/revisi', [ApprovalHistoryController::class, 'revisi'])
                ->whereIn('modul', ['agenda'])
                ->whereNumber('reference')
                ->name('persetujuan.revisi');
        });

        Route::middleware('permission:pengeluaran.verify')->group(function (): void {
            Route::get('/verifikasi-pengeluaran', [VerifikasiPengeluaranController::class, 'index'])
                ->name('pengeluaran.verifikasi');
        });
    });

require __DIR__ . '/auth.php';
