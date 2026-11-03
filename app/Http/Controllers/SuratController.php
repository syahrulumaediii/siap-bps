<?php

namespace App\Http\Controllers;

use App\Exports\SuratListExport;
use App\Http\Requests\StoreSuratRequest;
use App\Http\Requests\UpdateSuratRequest;
use App\Http\Requests\UploadSuratLampiranRequest;
use App\Models\Agenda;
use App\Models\Surat;
use App\Models\SuratLampiran;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\PdfExportService;
use App\Services\SuratWordService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuratController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected AuditLogger $auditLogger,
        protected SuratWordService $suratWordService,
    ) {}

    /**
     * Halaman Surat Masuk.
     */
    public function masuk(Request $request): View
    {
        $this->authorize('viewAny', Surat::class);

        $suratList = Surat::query()
            ->masuk()
            ->where('status', '!=', Surat::STATUS_DIARSIPKAN)
            ->forUser($request->user())
            ->filter($request->all())
            ->with(['pembuat', 'disposisi.penerima', 'lampiran'])
            ->latest('tanggal_surat')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $statistik = [
            'total' => Surat::query()->masuk()->where('status', '!=', Surat::STATUS_DIARSIPKAN)->forUser($request->user())->count(),
            'diterima' => Surat::query()->masuk()->where('status', Surat::STATUS_DITERIMA)->forUser($request->user())->count(),
            'didisposisikan' => Surat::query()->masuk()->where('status', Surat::STATUS_DIDISPOSISIKAN)->forUser($request->user())->count(),
            'diproses' => Surat::query()->masuk()->where('status', Surat::STATUS_DIPROSES)->forUser($request->user())->count(),
            'selesai' => Surat::query()->masuk()->where('status', Surat::STATUS_SELESAI)->forUser($request->user())->count(),
        ];

        return view('surat.masuk', [
            'suratList' => $suratList,
            'statistik' => $statistik,
            'filters' => $request->only(['q', 'status', 'sifat', 'bulan', 'tahun', 'klasifikasi']),
        ]);
    }

    /**
     * Halaman Surat Keluar.
     */
    public function keluar(Request $request): View
    {
        $this->authorize('viewAny', Surat::class);

        $suratList = Surat::query()
            ->keluar()
            ->where('status', '!=', Surat::STATUS_DIARSIPKAN)
            ->forUser($request->user())
            ->filter($request->all())
            ->with(['pembuat', 'agenda', 'lampiran'])
            ->latest('tanggal_surat')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $statistik = [
            'total' => Surat::query()->keluar()->where('status', '!=', Surat::STATUS_DIARSIPKAN)->forUser($request->user())->count(),
            'draft' => Surat::query()->keluar()->where('status', Surat::STATUS_DRAFT)->forUser($request->user())->count(),
            'diajukan' => Surat::query()->keluar()->where('status', Surat::STATUS_DIAJUKAN)->forUser($request->user())->count(),
            'diproses' => Surat::query()->keluar()->where('status', Surat::STATUS_DIPROSES)->forUser($request->user())->count(),
            'selesai' => Surat::query()->keluar()->where('status', Surat::STATUS_SELESAI)->forUser($request->user())->count(),
        ];

        return view('surat.keluar', [
            'suratList' => $suratList,
            'statistik' => $statistik,
            'filters' => $request->only(['q', 'status', 'sifat', 'bulan', 'tahun', 'klasifikasi']),
        ]);
    }

    /**
     * Halaman Arsip Surat.
     */
    public function arsip(Request $request): View
    {
        $this->authorize('viewAny', Surat::class);

        $suratList = Surat::query()
            ->arsip()
            ->forUser($request->user())
            ->filter($request->all())
            ->with(['pembuat', 'agenda', 'disposisi.penerima', 'lampiran'])
            ->latest('tanggal_surat')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $statistik = [
            'total' => Surat::query()->arsip()->forUser($request->user())->count(),
            'masuk' => Surat::query()->arsip()->masuk()->forUser($request->user())->count(),
            'keluar' => Surat::query()->arsip()->keluar()->forUser($request->user())->count(),
        ];

        return view('surat.arsip', [
            'suratList' => $suratList,
            'statistik' => $statistik,
            'filters' => $request->only(['q', 'jenis', 'sifat', 'bulan', 'tahun', 'klasifikasi']),
        ]);
    }

    /**
     * Form Buat Surat Baru.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Surat::class);

        $jenisAwal = $request->input('jenis', Surat::JENIS_MASUK);
        $agendaId = $request->input('agenda_id');
        $agenda = $agendaId ? Agenda::find($agendaId) : null;

        $daftarAgenda = Agenda::query()
            ->latest('tanggal_mulai')
            ->limit(30)
            ->get();

        return view('surat.create', [
            'jenisAwal' => $jenisAwal,
            'agendaTerpilih' => $agenda,
            'daftarAgenda' => $daftarAgenda,
        ]);
    }

    /**
     * Simpan Surat Baru.
     */
    public function store(StoreSuratRequest $request): RedirectResponse
    {
        $this->authorize('create', Surat::class);

        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        // Default status jika tidak diisi
        if (empty($data['status'])) {
            $data['status'] = $data['jenis'] === Surat::JENIS_MASUK ? Surat::STATUS_DITERIMA : Surat::STATUS_DRAFT;
        }

        // Upload berkas surat utama jika ada
        if ($request->hasFile('file_surat')) {
            $file = $request->file('file_surat');
            $path = $file->store('surat', 'private');
            $data['file_surat_path'] = $path;
        }

        unset($data['lampiran'], $data['file_surat']);

        $surat = Surat::create($data);

        // Upload lampiran tambahan jika ada
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $fileLampiran) {
                if ($fileLampiran->isValid()) {
                    $lampiranPath = $fileLampiran->store('surat-lampiran', 'private');
                    $surat->lampiran()->create([
                        'nama_file' => $fileLampiran->getClientOriginalName(),
                        'path' => $lampiranPath,
                        'tipe_file' => $fileLampiran->getClientMimeType() ?: 'application/octet-stream',
                        'ukuran' => $fileLampiran->getSize(),
                    ]);
                }
            }
        }

        $this->auditLogger->catat(
            'surat',
            'create',
            $surat,
            null,
            $surat->toArray(),
            $request->user()->id
        );

        return redirect()->route('surat.show', $surat)
            ->with('success', "Surat berhasil dibuat: {$surat->perihal}");
    }

    /**
     * Detail Surat dan Disposisi.
     */
    public function show(Surat $surat, Request $request): View
    {
        $this->authorize('view', $surat);

        $surat->load([
            'pembuat',
            'agenda',
            'disposisi.penerima',
            'disposisi.pemberi',
            'lampiran',
            'approvalHistories.causer',
        ]);

        // Jika penerima disposisi membuka halaman ini dan status disposisinya masih 'baru', tandai otomatis dibaca
        $disposisiPenerima = $surat->disposisi->where('kepada_user_id', $request->user()->id)->where('status', 'baru')->first();
        if ($disposisiPenerima) {
            $disposisiPenerima->tandaiDibaca($request->user());
        }

        // Ambil daftar pegawai aktif untuk form tambah disposisi
        $pegawaiAktif = User::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('surat.show', [
            'surat' => $surat,
            'pegawaiAktif' => $pegawaiAktif,
        ]);
    }

    /**
     * Form Edit Surat.
     */
    public function edit(Surat $surat): View
    {
        $this->authorize('update', $surat);

        $daftarAgenda = Agenda::query()
            ->latest('tanggal_mulai')
            ->limit(30)
            ->get();

        return view('surat.edit', [
            'surat' => $surat,
            'daftarAgenda' => $daftarAgenda,
        ]);
    }

    /**
     * Update Surat.
     */
    public function update(UpdateSuratRequest $request, Surat $surat): RedirectResponse
    {
        $this->authorize('update', $surat);

        $dataLama = $surat->toArray();
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            // Hapus file lama jika ada
            if ($surat->file_surat_path && Storage::disk('private')->exists($surat->file_surat_path)) {
                Storage::disk('private')->delete($surat->file_surat_path);
            }
            $file = $request->file('file_surat');
            $data['file_surat_path'] = $file->store('surat', 'private');
        }

        unset($data['lampiran'], $data['file_surat']);

        $surat->update($data);

        // Upload lampiran tambahan jika ada
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $fileLampiran) {
                if ($fileLampiran->isValid()) {
                    $lampiranPath = $fileLampiran->store('surat-lampiran', 'private');
                    $surat->lampiran()->create([
                        'nama_file' => $fileLampiran->getClientOriginalName(),
                        'path' => $lampiranPath,
                        'tipe_file' => $fileLampiran->getClientMimeType() ?: 'application/octet-stream',
                        'ukuran' => $fileLampiran->getSize(),
                    ]);
                }
            }
        }

        $this->auditLogger->catat(
            'surat',
            'update',
            $surat,
            $dataLama,
            $surat->toArray(),
            $request->user()->id
        );

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Data surat berhasil diperbarui.');
    }

    /**
     * Hapus Surat.
     */
    public function destroy(Surat $surat, Request $request): RedirectResponse
    {
        $this->authorize('delete', $surat);

        $jenis = $surat->jenis;
        $dataLama = $surat->toArray();

        // Hapus file utama
        if ($surat->file_surat_path && Storage::disk('private')->exists($surat->file_surat_path)) {
            Storage::disk('private')->delete($surat->file_surat_path);
        }

        // Hapus file lampiran
        foreach ($surat->lampiran as $lampiran) {
            if (Storage::disk('private')->exists($lampiran->path)) {
                Storage::disk('private')->delete($lampiran->path);
            }
        }

        $surat->delete();

        $this->auditLogger->catat(
            'surat',
            'delete',
            $surat,
            $dataLama,
            null,
            $request->user()->id
        );

        $targetRoute = $jenis === Surat::JENIS_MASUK ? 'surat.masuk' : 'surat.keluar';

        return redirect()->route($targetRoute)
            ->with('success', 'Surat berhasil dihapus.');
    }

    /**
     * Arsipkan Surat.
     */
    public function arsipkan(Surat $surat, Request $request): RedirectResponse
    {
        $this->authorize('arsip', $surat);

        $statusLama = $surat->status;
        $surat->update(['status' => Surat::STATUS_DIARSIPKAN]);

        $this->auditLogger->catat(
            'surat',
            'arsip',
            $surat,
            ['status' => $statusLama],
            ['status' => Surat::STATUS_DIARSIPKAN],
            $request->user()->id
        );

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Surat berhasil diarsipkan.');
    }

    /**
     * Unduh berkas fisik surat utama (privat).
     */
    public function downloadFileSurat(Surat $surat): StreamedResponse
    {
        $this->authorize('downloadFile', $surat);

        if (! $surat->file_surat_path || ! Storage::disk('private')->exists($surat->file_surat_path)) {
            abort(404, 'Berkas surat utama tidak ditemukan pada server.');
        }

        $extension = pathinfo($surat->file_surat_path, PATHINFO_EXTENSION);
        $downloadName = 'Surat_'.($surat->nomor_surat ? str_replace(['/', '\\'], '-', $surat->nomor_surat) : 'dokumen').'.'.$extension;

        return Storage::disk('private')->download($surat->file_surat_path, $downloadName);
    }

    /**
     * Unduh draft dokumen Word Surat Keluar.
     */
    public function downloadWord(Surat $surat): BinaryFileResponse
    {
        $this->authorize('downloadFile', $surat);

        $path = $this->suratWordService->generateSuratKeluar($surat);
        $fileName = 'Surat_Keluar_'.($surat->nomor_surat ? str_replace(['/', '\\'], '-', $surat->nomor_surat) : 'Draft').'.docx';

        return response()->download($path, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Unduh Lembar Disposisi Word.
     */
    public function downloadLembarDisposisi(Surat $surat): BinaryFileResponse
    {
        $this->authorize('downloadFile', $surat);

        $path = $this->suratWordService->generateLembarDisposisi($surat);
        $fileName = 'Lembar_Disposisi_'.($surat->nomor_surat ? str_replace(['/', '\\'], '-', $surat->nomor_surat) : 'Surat_'.$surat->id).'.docx';

        return response()->download($path, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Unduh draft dokumen PDF Surat Keluar.
     */
    public function downloadPdf(Surat $surat, PdfExportService $pdfService): Response
    {
        $this->authorize('downloadFile', $surat);

        return $pdfService->suratKeluar($surat);
    }

    /**
     * Unduh Lembar Disposisi PDF.
     */
    public function downloadLembarDisposisiPdf(Surat $surat, PdfExportService $pdfService): Response
    {
        $this->authorize('downloadFile', $surat);

        return $pdfService->lembarDisposisi($surat);
    }

    /**
     * Ekspor daftar surat ke berkas Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $this->authorize('viewAny', Surat::class);

        $query = Surat::query()
            ->forUser($request->user())
            ->filter($request->all())
            ->with(['pembuat', 'disposisi', 'lampiran'])
            ->latest('tanggal_surat');

        $suratCollection = $query->get();
        $fileName = 'Daftar_Surat_'.date('Ymd_His').'.xlsx';

        return Excel::download(new SuratListExport($suratCollection), $fileName);
    }

    /**
     * Upload lampiran tambahan pada surat.
     */
    public function uploadLampiran(UploadSuratLampiranRequest $request, Surat $surat): RedirectResponse
    {
        $this->authorize('manageLampiran', $surat);

        $file = $request->file('lampiran');
        $path = $file->store('surat-lampiran', 'private');

        $lampiran = $surat->lampiran()->create([
            'nama_file' => $file->getClientOriginalName(),
            'path' => $path,
            'tipe_file' => $file->getClientMimeType() ?: 'application/octet-stream',
            'ukuran' => $file->getSize(),
        ]);

        $this->auditLogger->catat(
            'surat_lampiran',
            'create',
            $lampiran,
            null,
            $lampiran->toArray(),
            $request->user()->id
        );

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Lampiran berhasil diunggah.');
    }

    /**
     * Unduh lampiran surat (privat).
     */
    public function downloadLampiran(SuratLampiran $lampiran): StreamedResponse
    {
        $this->authorize('downloadFile', $lampiran->surat);

        if (! Storage::disk('private')->exists($lampiran->path)) {
            abort(404, 'Berkas lampiran tidak ditemukan pada server.');
        }

        return Storage::disk('private')->download($lampiran->path, $lampiran->nama_file);
    }

    /**
     * Hapus lampiran surat.
     */
    public function destroyLampiran(SuratLampiran $lampiran, Request $request): RedirectResponse
    {
        $surat = $lampiran->surat;
        $this->authorize('manageLampiran', $surat);

        $dataLama = $lampiran->toArray();

        if (Storage::disk('private')->exists($lampiran->path)) {
            Storage::disk('private')->delete($lampiran->path);
        }

        $lampiran->delete();

        $this->auditLogger->catat(
            'surat_lampiran',
            'delete',
            $lampiran,
            $dataLama,
            null,
            $request->user()->id
        );

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Lampiran berhasil dihapus.');
    }
}
