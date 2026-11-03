<?php

use App\Http\Controllers\Admin\AdminAgendaController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminKalenderController;
use App\Http\Controllers\Admin\AdminLaporanController;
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
use App\Http\Controllers\DisposisiController;
use App\Http\Controllers\DokumentasiController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Panel\ApprovalHistoryController;
use App\Http\Controllers\Panel\VerifikasiPengeluaranController;
use App\Http\Controllers\PanelDashboardController;
use App\Http\Controllers\PengeluaranRiilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpjController;
use App\Http\Controllers\SpjTrackingController;
use App\Http\Controllers\SppdController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\TandaTanganDigitalController;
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

    Route::get('/kalender', [KalenderController::class, 'index'])
        ->name('kalender.index');
    Route::get('/api/kalender/events', [KalenderController::class, 'events'])
        ->name('api.kalender.events');

    Route::resource('agenda', AgendaController::class);

    Route::get('/sppd/export/excel', [SppdController::class, 'exportExcel'])
        ->name('sppd.export.excel');
    Route::resource('sppd', SppdController::class);
    Route::post('/sppd/{sppd}/ajukan', [SppdController::class, 'ajukan'])
        ->name('sppd.ajukan');
    Route::get('/sppd/{sppd}/unduh-word', [SppdController::class, 'unduhWord'])
        ->name('sppd.unduh-word');
    Route::get('/sppd/{sppd}/unduh-pdf', [SppdController::class, 'unduhPdf'])
        ->name('sppd.unduh-pdf');

    // Pengeluaran Riil & Berkas Pertanggungjawaban SPPD
    Route::get('/sppd/{sppd}/pengeluaran', [PengeluaranRiilController::class, 'index'])
        ->name('sppd.pengeluaran.index');
    Route::get('/sppd/{sppd}/pengeluaran/tambah', [PengeluaranRiilController::class, 'create'])
        ->name('sppd.pengeluaran.create');
    Route::post('/sppd/{sppd}/pengeluaran', [PengeluaranRiilController::class, 'store'])
        ->name('sppd.pengeluaran.store');
    Route::get('/sppd/{sppd}/pengeluaran/{pengeluaran}/edit', [PengeluaranRiilController::class, 'edit'])
        ->name('sppd.pengeluaran.edit');
    Route::put('/sppd/{sppd}/pengeluaran/{pengeluaran}', [PengeluaranRiilController::class, 'update'])
        ->name('sppd.pengeluaran.update');
    Route::delete('/sppd/{sppd}/pengeluaran/{pengeluaran}', [PengeluaranRiilController::class, 'destroy'])
        ->name('sppd.pengeluaran.destroy');
    Route::post('/sppd/{sppd}/pengeluaran/{pengeluaran}/verifikasi', [PengeluaranRiilController::class, 'verifikasi'])
        ->name('sppd.pengeluaran.verifikasi');
    Route::get('/sppd/{sppd}/pengeluaran/{pengeluaran}/bukti/{bukti}/unduh', [PengeluaranRiilController::class, 'downloadBukti'])
        ->name('sppd.pengeluaran.bukti.download');
    Route::delete('/sppd/{sppd}/pengeluaran/{pengeluaran}/bukti/{bukti}', [PengeluaranRiilController::class, 'destroyBukti'])
        ->name('sppd.pengeluaran.bukti.destroy');
    Route::get('/sppd/{sppd}/pengeluaran/unduh-word', [PengeluaranRiilController::class, 'unduhWord'])
        ->name('sppd.pengeluaran.unduh-word');
    Route::get('/sppd/{sppd}/pengeluaran/unduh-pdf', [PengeluaranRiilController::class, 'unduhPdf'])
        ->name('sppd.pengeluaran.unduh-pdf');
    Route::get('/sppd/{sppd}/pengeluaran/export-excel', [PengeluaranRiilController::class, 'exportExcel'])
        ->name('sppd.pengeluaran.export-excel');

    // Kuitansi Pembayaran SPPD
    Route::get('/sppd/{sppd}/kuitansi/tambah', [KuitansiController::class, 'create'])
        ->name('sppd.kuitansi.create');
    Route::post('/sppd/{sppd}/kuitansi', [KuitansiController::class, 'store'])
        ->name('sppd.kuitansi.store');
    Route::get('/sppd/{sppd}/kuitansi/{kuitansi}', [KuitansiController::class, 'show'])
        ->name('sppd.kuitansi.show');
    Route::get('/sppd/{sppd}/kuitansi/{kuitansi}/edit', [KuitansiController::class, 'edit'])
        ->name('sppd.kuitansi.edit');
    Route::put('/sppd/{sppd}/kuitansi/{kuitansi}', [KuitansiController::class, 'update'])
        ->name('sppd.kuitansi.update');
    Route::delete('/sppd/{sppd}/kuitansi/{kuitansi}', [KuitansiController::class, 'destroy'])
        ->name('sppd.kuitansi.destroy');
    Route::get('/sppd/{sppd}/kuitansi/{kuitansi}/unduh-word', [KuitansiController::class, 'unduhWord'])
        ->name('sppd.kuitansi.unduh-word');
    Route::get('/sppd/{sppd}/kuitansi/{kuitansi}/unduh-pdf', [KuitansiController::class, 'unduhPdf'])
        ->name('sppd.kuitansi.unduh-pdf');

    // Tracking SPJ / SPG Sampai Pencairan
    Route::get('/spj/tracking', [SpjTrackingController::class, 'dashboard'])
        ->name('spj.tracking');
    Route::get('/spj/export/excel', [SpjController::class, 'exportExcel'])
        ->name('spj.export.excel');
    Route::resource('spj', SpjController::class);
    Route::get('/spj/{spj}/unduh-pdf', [SpjController::class, 'unduhPdf'])
        ->name('spj.unduh-pdf');
    Route::post('/spj/{spj}/ajukan', [SpjController::class, 'ajukan'])
        ->name('spj.ajukan');
    Route::post('/spj/{spj}/status', [SpjController::class, 'updateStatus'])
        ->name('spj.update-status');
    Route::post('/spj/{spj}/dokumen/{dokumen}', [SpjController::class, 'uploadDokumen'])
        ->name('spj.dokumen.upload');
    Route::get('/spj/{spj}/dokumen/{dokumen}/unduh', [SpjController::class, 'downloadDokumen'])
        ->name('spj.dokumen.download');
    Route::delete('/spj/{spj}/dokumen/{dokumen}', [SpjController::class, 'destroyDokumen'])
        ->name('spj.dokumen.destroy');

    // Notifikasi Internal Aplikasi
    Route::get('/notifikasi', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifikasi/{id}/baca', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifikasi/baca-semua', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    // Surat-Menyurat & Disposisi
    Route::get('/surat/masuk', [SuratController::class, 'masuk'])
        ->name('surat.masuk');
    Route::get('/surat/keluar', [SuratController::class, 'keluar'])
        ->name('surat.keluar');
    Route::get('/surat/arsip', [SuratController::class, 'arsip'])
        ->name('surat.arsip');
    Route::get('/surat/export/excel', [SuratController::class, 'exportExcel'])
        ->name('surat.export.excel');
    Route::post('/surat/{surat}/arsip', [SuratController::class, 'arsipkan'])
        ->name('surat.arsip.store');
    Route::get('/surat/{surat}/unduh-berkas', [SuratController::class, 'downloadFileSurat'])
        ->name('surat.download-file');
    Route::get('/surat/{surat}/unduh-word', [SuratController::class, 'downloadWord'])
        ->name('surat.download-word');
    Route::get('/surat/{surat}/unduh-pdf', [SuratController::class, 'downloadPdf'])
        ->name('surat.download-pdf');
    Route::get('/surat/{surat}/lembar-disposisi', [SuratController::class, 'downloadLembarDisposisi'])
        ->name('surat.lembar-disposisi');
    Route::get('/surat/{surat}/lembar-disposisi-pdf', [SuratController::class, 'downloadLembarDisposisiPdf'])
        ->name('surat.lembar-disposisi-pdf');
    Route::post('/surat/{surat}/lampiran', [SuratController::class, 'uploadLampiran'])
        ->name('surat.lampiran.upload');
    Route::get('/surat/lampiran/{lampiran}/unduh', [SuratController::class, 'downloadLampiran'])
        ->name('surat.lampiran.download');
    Route::delete('/surat/lampiran/{lampiran}', [SuratController::class, 'destroyLampiran'])
        ->name('surat.lampiran.destroy');
    Route::resource('surat', SuratController::class)->except(['index']);

    // Disposisi
    Route::get('/disposisi-saya', [DisposisiController::class, 'saya'])
        ->name('disposisi.saya');
    Route::get('/disposisi', [DisposisiController::class, 'index'])
        ->name('disposisi.index');
    Route::post('/surat/{surat}/disposisi', [DisposisiController::class, 'store'])
        ->name('disposisi.store');
    Route::patch('/disposisi/{disposisi}/status', [DisposisiController::class, 'updateStatus'])
        ->name('disposisi.update-status');
    Route::delete('/disposisi/{disposisi}', [DisposisiController::class, 'destroy'])
        ->name('disposisi.destroy');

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

    Route::get('/cuti-saya', [CutiSayaController::class, 'index'])
        ->name('cuti-saya.index');

    Route::post('/agenda/{agenda}/dokumentasi', [DokumentasiController::class, 'store'])
        ->name('agenda.dokumentasi.store');
    Route::delete('/agenda/{agenda}/dokumentasi/{dokumentasi}', [DokumentasiController::class, 'destroy'])
        ->name('agenda.dokumentasi.destroy');
    Route::get('/dokumentasi/{dokumentasi}/unduh', [DokumentasiController::class, 'download'])
        ->name('dokumentasi.download');

    // Tanda Tangan Digital Dokumen
    Route::post('/tanda-tangan/{type}/{id}', [TandaTanganDigitalController::class, 'sign'])
        ->whereIn('type', ['sppd', 'spj', 'surat', 'disposisi', 'kuitansi'])
        ->whereNumber('id')
        ->name('tanda-tangan.sign');
});

// Verifikasi Publik Keaslian Tanda Tangan Digital
Route::get('/verifikasi/tanda-tangan/{verification_code}', [VerifikasiTandaTanganController::class, 'show'])
    ->name('tanda-tangan.verifikasi');

Route::middleware(['auth', 'role:admin,admin_umum'])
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

Route::middleware(['auth', 'role:admin,admin_umum,admin_keuangan,pimpinan,verifikator'])
    ->prefix('panel')
    ->name('panel.')
    ->group(function (): void {
        Route::get('/dashboard', PanelDashboardController::class)->name('dashboard');

        Route::middleware('permission:approval.view')->group(function (): void {
            Route::get('/persetujuan', [ApprovalHistoryController::class, 'index'])
                ->name('persetujuan.index');
            Route::get('/persetujuan/{modul}/{reference}', [ApprovalHistoryController::class, 'show'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.show');
            Route::post('/persetujuan/{modul}/{reference}/ajukan', [ApprovalHistoryController::class, 'ajukan'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.ajukan');
            Route::post('/persetujuan/{modul}/{reference}/verifikasi', [ApprovalHistoryController::class, 'verifikasi'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.verifikasi');
            Route::post('/persetujuan/{modul}/{reference}/setujui', [ApprovalHistoryController::class, 'setujui'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.setujui');
            Route::post('/persetujuan/{modul}/{reference}/tolak', [ApprovalHistoryController::class, 'tolak'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.tolak');
            Route::post('/persetujuan/{modul}/{reference}/revisi', [ApprovalHistoryController::class, 'revisi'])
                ->whereIn('modul', ['agenda', 'sppd', 'spj', 'surat'])
                ->whereNumber('reference')
                ->name('persetujuan.revisi');
        });

        Route::middleware('permission:pengeluaran.verify')->group(function (): void {
            Route::get('/verifikasi-pengeluaran', [VerifikasiPengeluaranController::class, 'index'])
                ->name('pengeluaran.verifikasi');
        });
    });

require __DIR__ . '/auth.php';
