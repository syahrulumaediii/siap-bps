<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDisposisiRequest;
use App\Http\Requests\UpdateDisposisiStatusRequest;
use App\Models\Disposisi;
use App\Models\Surat;
use App\Models\User;
use App\Notifications\DisposisiBaruNotification;
use App\Services\AuditLogger;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisposisiController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        protected AuditLogger $auditLogger,
    ) {}

    /**
     * Halaman Disposisi Saya (untuk pegawai).
     */
    public function saya(Request $request): View
    {
        $this->authorize('viewAny', Disposisi::class);

        $query = Disposisi::query()
            ->untukUser($request->user())
            ->with(['surat.pembuat', 'pemberi']);

        if (filled($request->status)) {
            $query->where('status', $request->status);
        }

        if (filled($request->q)) {
            $keyword = trim((string) $request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('instruksi', 'like', "%{$keyword}%")
                    ->orWhereHas('surat', function ($s) use ($keyword) {
                        $s->where('nomor_surat', 'like', "%{$keyword}%")
                            ->orWhere('perihal', 'like', "%{$keyword}%")
                            ->orWhere('pengirim', 'like', "%{$keyword}%");
                    });
            });
        }

        $disposisiList = $query->latest('id')->paginate(12)->withQueryString();

        $statistik = [
            'total' => Disposisi::query()->untukUser($request->user())->count(),
            'baru' => Disposisi::query()->untukUser($request->user())->where('status', Disposisi::STATUS_BARU)->count(),
            'diproses' => Disposisi::query()->untukUser($request->user())->whereIn('status', [Disposisi::STATUS_DIBACA, Disposisi::STATUS_DIPROSES])->count(),
            'selesai' => Disposisi::query()->untukUser($request->user())->where('status', Disposisi::STATUS_SELESAI)->count(),
            'terlambat' => Disposisi::query()->untukUser($request->user())->aktif()->whereNotNull('batas_waktu')->where('batas_waktu', '<', now()->toDateString())->count(),
        ];

        return view('disposisi.saya', [
            'disposisiList' => $disposisiList,
            'statistik' => $statistik,
            'filters' => $request->only(['q', 'status']),
        ]);
    }

    /**
     * Halaman Manajemen Disposisi (untuk Admin / Pimpinan).
     */
    public function index(Request $request): View
    {
        $this->authorize('create', Disposisi::class);

        $query = Disposisi::query()
            ->with(['surat', 'pemberi', 'penerima']);

        if (filled($request->status)) {
            $query->where('status', $request->status);
        }

        if (filled($request->penerima_id)) {
            $query->where('kepada_user_id', $request->penerima_id);
        }

        if (filled($request->pemberi_id)) {
            $query->where('dari_user_id', $request->pemberi_id);
        }

        if (filled($request->q)) {
            $keyword = trim((string) $request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('instruksi', 'like', "%{$keyword}%")
                    ->orWhereHas('surat', function ($s) use ($keyword) {
                        $s->where('nomor_surat', 'like', "%{$keyword}%")
                            ->orWhere('perihal', 'like', "%{$keyword}%")
                            ->orWhere('pengirim', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->boolean('terlambat')) {
            $query->aktif()->whereNotNull('batas_waktu')->where('batas_waktu', '<', now()->toDateString());
        }

        $disposisiList = $query->latest('id')->paginate(15)->withQueryString();

        $statistik = [
            'total' => Disposisi::query()->count(),
            'baru' => Disposisi::query()->where('status', Disposisi::STATUS_BARU)->count(),
            'diproses' => Disposisi::query()->whereIn('status', [Disposisi::STATUS_DIBACA, Disposisi::STATUS_DIPROSES])->count(),
            'selesai' => Disposisi::query()->where('status', Disposisi::STATUS_SELESAI)->count(),
            'terlambat' => Disposisi::query()->aktif()->whereNotNull('batas_waktu')->where('batas_waktu', '<', now()->toDateString())->count(),
        ];

        $daftarPegawai = User::query()->where('is_active', true)->orderBy('name')->get();

        return view('disposisi.index', [
            'disposisiList' => $disposisiList,
            'statistik' => $statistik,
            'daftarPegawai' => $daftarPegawai,
            'filters' => $request->only(['q', 'status', 'penerima_id', 'pemberi_id', 'terlambat']),
        ]);
    }

    /**
     * Buat disposisi baru untuk surat.
     */
    public function store(StoreDisposisiRequest $request, Surat $surat): RedirectResponse
    {
        $this->authorize('disposisi', $surat);

        $data = $request->validated();
        $pemberi = $request->user();
        $totalDibuat = 0;

        foreach ($data['kepada_user_ids'] as $penerimaId) {
            $penerima = User::find($penerimaId);
            if (! $penerima || ! $penerima->is_active) {
                continue;
            }

            $disposisi = $surat->disposisi()->create([
                'dari_user_id' => $pemberi->id,
                'kepada_user_id' => $penerima->id,
                'instruksi' => $data['instruksi'],
                'batas_waktu' => $data['batas_waktu'] ?? null,
                'status' => Disposisi::STATUS_BARU,
            ]);

            $this->auditLogger->catat(
                'disposisi',
                'create',
                $disposisi,
                null,
                $disposisi->toArray(),
                $pemberi->id
            );

            // Notifikasi ke penerima
            $penerima->notify(new DisposisiBaruNotification($disposisi));

            $totalDibuat++;
        }

        // Perbarui status surat jika sebelumnya diterima atau draft
        if (in_array($surat->status, [Surat::STATUS_DITERIMA, Surat::STATUS_DRAFT], true)) {
            $statusLama = $surat->status;
            $surat->update(['status' => Surat::STATUS_DIDISPOSISIKAN]);

            $this->auditLogger->catat(
                'surat',
                'didisposisikan',
                $surat,
                ['status' => $statusLama],
                ['status' => Surat::STATUS_DIDISPOSISIKAN],
                $pemberi->id
            );
        }

        return redirect()->route('surat.show', $surat)
            ->with('success', "Berhasil membuat {$totalDibuat} disposisi.");
    }

    /**
     * Perbarui status proses disposisi oleh penerima.
     */
    public function updateStatus(UpdateDisposisiStatusRequest $request, Disposisi $disposisi): RedirectResponse
    {
        $this->authorize('updateStatus', $disposisi);

        $statusBaru = $request->input('status');
        $catatan = $request->input('catatan');
        $user = $request->user();

        match ($statusBaru) {
            Disposisi::STATUS_DIBACA => $disposisi->tandaiDibaca($user),
            Disposisi::STATUS_DIPROSES => $disposisi->proses($user),
            Disposisi::STATUS_SELESAI => $disposisi->selesaikan($catatan, $user),
            Disposisi::STATUS_DITOLAK => $disposisi->tolak((string) $catatan, $user),
            default => null,
        };

        return back()->with('success', "Status disposisi diperbarui menjadi: {$disposisi->statusLabel()}");
    }

    /**
     * Hapus disposisi.
     */
    public function destroy(Disposisi $disposisi, Request $request): RedirectResponse
    {
        $this->authorize('delete', $disposisi);

        $surat = $disposisi->surat;
        $dataLama = $disposisi->toArray();

        $disposisi->delete();

        $this->auditLogger->catat(
            'disposisi',
            'delete',
            $disposisi,
            $dataLama,
            null,
            $request->user()->id
        );

        return back()->with('success', 'Disposisi berhasil dihapus.');
    }
}
