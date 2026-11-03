<?php

namespace App\Http\Controllers\Panel;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApprovalActionRequest;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ApprovalHistoryController extends Controller
{
    /**
     * Display the approval inbox and history.
     */
    public function index(Request $request): View
    {
        $modul = (string) $request->query('modul', '');
        $status = (string) $request->query('status', '');

        $riwayat = ApprovalHistory::query()
            ->with(['actedBy:id,name,nip,role'])
            ->when($modul !== '', fn ($query) => $query->where('modul', $modul))
            ->when(
                in_array($status, array_column(ApprovalStatus::cases(), 'value'), true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('panel.persetujuan.index', [
            'riwayat' => $riwayat,
            'modul' => $modul,
            'status' => $status,
            'daftarModul' => ['agenda', 'sppd', 'spj', 'surat'],
            'daftarStatus' => ApprovalStatus::cases(),
        ]);
    }

    /**
     * Show one document's approval timeline and action forms.
     */
    public function show(
        string $modul,
        int $reference,
        ApprovalWorkflowService $workflow
    ): View {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $status = $workflow->getStatusSaatIni($modul, $dokumen);
        $langkah = $workflow->langkahSaatIni($modul, $dokumen);
        $pengguna = request()->user();

        return view('panel.persetujuan.show', [
            'modul' => $modul,
            'dokumen' => $dokumen,
            'status' => $status,
            'langkah' => $langkah,
            'riwayat' => $workflow->getRiwayat($modul, $dokumen),
            'dapatBertindak' => $this->dapatBertindak($pengguna, $dokumen, $langkah),
        ]);
    }

    /**
     * Submit a draft document to its approval flow.
     */
    public function ajukan(
        string $modul,
        int $reference,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $workflow->submit($modul, $dokumen, $request->user(), $request->validated('catatan'));

        return redirect()
            ->route('panel.persetujuan.show', [$modul, $reference])
            ->with('success', 'Dokumen berhasil diajukan untuk persetujuan.');
    }

    /**
     * Complete the verification step.
     */
    public function verifikasi(
        string $modul,
        int $reference,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $workflow->proses($modul, $dokumen, $request->user(), $request->validated('catatan'));

        return redirect()
            ->route('panel.persetujuan.show', [$modul, $reference])
            ->with('success', 'Verifikasi berhasil disimpan.');
    }

    /**
     * Approve the current step.
     */
    public function setujui(
        string $modul,
        int $reference,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $workflow->setujui($modul, $dokumen, $request->user(), $request->validated('catatan'));

        return redirect()
            ->route('panel.persetujuan.show', [$modul, $reference])
            ->with('success', 'Dokumen berhasil disetujui.');
    }

    /**
     * Reject the document.
     */
    public function tolak(
        string $modul,
        int $reference,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $workflow->tolak($modul, $dokumen, $request->user(), $request->validated('catatan'));

        return redirect()
            ->route('panel.persetujuan.show', [$modul, $reference])
            ->with('success', 'Dokumen ditolak.');
    }

    /**
     * Return the document for revision.
     */
    public function revisi(
        string $modul,
        int $reference,
        ApprovalActionRequest $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        $dokumen = $this->resolveReference($modul, $reference);

        Gate::authorize('view', $dokumen);

        $workflow->kembalikanUntukRevisi($modul, $dokumen, $request->user(), $request->validated('catatan'));

        return redirect()
            ->route('panel.persetujuan.show', [$modul, $reference])
            ->with('success', 'Dokumen dikembalikan untuk revisi.');
    }

    /**
     * Resolve a supported approval reference.
     */
    private function resolveReference(string $modul, int $reference): Model
    {
        return match ($modul) {
            'agenda' => Agenda::query()->findOrFail($reference),
            'sppd' => \App\Models\Sppd::query()->findOrFail($reference),
            'spj' => \App\Models\Spj::query()->findOrFail($reference),
            'surat' => \App\Models\Surat::query()->findOrFail($reference),
            default => abort(404, 'Modul persetujuan belum tersedia.'),
        };
    }

    /**
     * Determine whether the current user can act on the current step.
     */
    private function dapatBertindak(User $user, Model $dokumen, ?\App\Models\ApprovalFlowStep $langkah): bool
    {
        if ($langkah === null) {
            return false;
        }

        $pemilikId = $dokumen->getAttribute('user_id') ?? $dokumen->getAttribute('created_by');

        return (int) $pemilikId !== $user->getKey()
            && ($user->role === $langkah->role_penyetuju || $user->isSuperAdmin());
    }
}
