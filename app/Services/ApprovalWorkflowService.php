<?php

namespace App\Services;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\ApprovalFlow;
use App\Models\ApprovalFlowStep;
use App\Models\ApprovalHistory;
use App\Models\Sppd;
use App\Models\User;
use App\Notifications\SppdPengajuanNotification;
use App\Notifications\SppdStatusNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Validation\ValidationException;

class ApprovalWorkflowService
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    /**
     * Langsung menyetujui dokumen yang dibuat oleh Administrator tanpa melalui pengajuan bertahap.
     */
    public function setujuiLangsungOlehAdmin(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        return $this->catat(
            $modul,
            $reference,
            ApprovalStatus::Disetujui,
            $actor,
            $catatan ?? 'Disetujui langsung oleh Administrator.',
            'setujui_langsung'
        );
    }

    /**
     * Submit a document into its active approval flow.
     */
    public function submit(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        $status = $this->getStatusSaatIni($modul, $reference);

        if (! in_array($status, [ApprovalStatus::Draft, ApprovalStatus::Revisi, ApprovalStatus::Ditolak, ApprovalStatus::Diajukan], true)) {
            $this->gagal('Dokumen tidak dapat diajukan dari status '.$status->label().'.');
        }

        $this->flowAktif($modul);
        $this->pastikanPemilikAtauAdmin($reference, $actor);

        return $this->catat($modul, $reference, ApprovalStatus::Diajukan, $actor, $catatan, 'submit');
    }

    /**
     * Complete the verification step of the current flow.
     */
    public function proses(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        $status = $this->getStatusSaatIni($modul, $reference);

        if ($status !== ApprovalStatus::Diajukan) {
            $this->gagal('Dokumen hanya dapat diproses dari status Diajukan.');
        }

        $step = $this->langkahSaatIni($modul, $reference);

        if ($step === null) {
            $this->gagal('Tidak ada tahap persetujuan yang tersisa.');
        }

        if ($step->role_penyetuju !== Role::Admin && ! $actor->isSuperAdmin()) {
            $this->gagal('Tahap ini bukan tahap verifikasi.');
        }

        $this->pastikanBolehBertindak($reference, $step, $actor);

        $statusBaru = $this->langkahTerakhir($modul, $reference, $step)
            ? ApprovalStatus::Disetujui
            : ApprovalStatus::Diperiksa;

        return $this->catat($modul, $reference, $statusBaru, $actor, $catatan, 'verifikasi');
    }

    /**
     * Approve the current approval step.
     */
    public function setujui(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        $status = $this->getStatusSaatIni($modul, $reference);

        if ($actor->isAdmin() || $actor->isSuperAdmin()) {
            return $this->catat($modul, $reference, ApprovalStatus::Disetujui, $actor, $catatan ?? 'Disetujui oleh Administrator.', 'setujui');
        }

        if (! in_array($status, [ApprovalStatus::Diajukan, ApprovalStatus::Diperiksa], true)) {
            $this->gagal('Dokumen tidak dapat disetujui dari status '.$status->label().'.');
        }

        $step = $this->langkahSaatIni($modul, $reference);

        if ($step === null) {
            $this->gagal('Tidak ada tahap persetujuan yang tersisa.');
        }

        $this->pastikanBolehBertindak($reference, $step, $actor);

        $statusBaru = ($actor->isAdmin() || $actor->isSuperAdmin() || $this->langkahTerakhir($modul, $reference, $step))
            ? ApprovalStatus::Disetujui
            : ApprovalStatus::Diperiksa;

        return $this->catat($modul, $reference, $statusBaru, $actor, $catatan, 'setujui');
    }

    /**
     * Reject a document with a mandatory note.
     */
    public function tolak(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        $this->pastikanCatatan($catatan, 'Catatan penolakan wajib diisi.');
        $this->pastikanStatusDapatDiputuskan($modul, $reference);

        $step = $this->langkahSaatIni($modul, $reference);

        if ($step !== null) {
            $this->pastikanBolehBertindak($reference, $step, $actor);
        }

        return $this->catat($modul, $reference, ApprovalStatus::Ditolak, $actor, $catatan, 'tolak');
    }

    /**
     * Return a document for revision with a mandatory note.
     */
    public function kembalikanUntukRevisi(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        $this->pastikanCatatan($catatan, 'Catatan revisi wajib diisi.');
        $this->pastikanStatusDapatDiputuskan($modul, $reference);

        $step = $this->langkahSaatIni($modul, $reference);

        if ($step !== null) {
            $this->pastikanBolehBertindak($reference, $step, $actor);
        }

        return $this->catat($modul, $reference, ApprovalStatus::Revisi, $actor, $catatan, 'revisi');
    }

    /**
     * Mark an approved document as completed.
     */
    public function selesaikan(
        string $modul,
        Model $reference,
        User $actor,
        ?string $catatan = null
    ): ApprovalHistory {
        if ($this->getStatusSaatIni($modul, $reference) !== ApprovalStatus::Disetujui) {
            $this->gagal('Dokumen hanya dapat diselesaikan setelah disetujui.');
        }

        return $this->catat($modul, $reference, ApprovalStatus::Selesai, $actor, $catatan, 'selesai');
    }

    /**
     * Get the latest approval status.
     */
    public function getStatusSaatIni(string $modul, Model $reference): ApprovalStatus
    {
        $history = $this->riwayatQuery($modul, $reference)
            ->latest('id')
            ->first();

        if ($history?->status instanceof ApprovalStatus) {
            return $history->status;
        }

        $attrStatus = $reference->getAttribute('status');
        if ($attrStatus instanceof ApprovalStatus) {
            return $attrStatus;
        }

        return ApprovalStatus::tryFrom((string) $attrStatus) ?? ApprovalStatus::Draft;
    }

    /**
     * Get the approval history for a document.
     *
     * @return Collection<int, ApprovalHistory>
     */
    public function getRiwayat(string $modul, Model $reference): Collection
    {
        return $this->riwayatQuery($modul, $reference)
            ->with('actedBy:id,name,nip,role')
            ->orderBy('id')
            ->get();
    }

    /**
     * Get the active flow for a module.
     */
    public function flowAktif(string $modul): ApprovalFlow
    {
        $flow = ApprovalFlow::query()
            ->aktif()
            ->where('modul', $modul)
            ->with('steps')
            ->latest('id')
            ->first();

        if ($flow === null) {
            $this->gagal('Alur persetujuan untuk modul '.$modul.' belum tersedia.');
        }

        return $flow;
    }

    /**
     * Get the next step that must be acted on.
     */
    public function langkahSaatIni(string $modul, Model $reference): ?ApprovalFlowStep
    {
        $status = $this->getStatusSaatIni($modul, $reference);

        if (in_array($status, [ApprovalStatus::Disetujui, ApprovalStatus::Selesai, ApprovalStatus::Ditolak], true)) {
            return null;
        }

        $flow = $this->flowAktif($modul);
        $steps = $flow->steps->values();
        $selesai = $this->jumlahLangkahSelesai($modul, $reference, $steps);

        return $steps->get($selesai);
    }

    /**
     * Determine whether a step is the last required step.
     */
    private function langkahTerakhir(string $modul, Model $reference, ApprovalFlowStep $step): bool
    {
        $flow = $this->flowAktif($modul);
        $steps = $flow->steps->values();
        $index = $steps->search(fn (ApprovalFlowStep $item): bool => $item->is($step));

        if ($index === false) {
            return true;
        }

        $requiredAfter = $steps->slice($index + 1)
            ->where('is_required', true)
            ->count();

        return $requiredAfter === 0;
    }

    /**
     * Count completed steps in the current submission cycle.
     *
     * @param  SupportCollection<int, ApprovalFlowStep>  $steps
     */
    private function jumlahLangkahSelesai(string $modul, Model $reference, SupportCollection $steps): int
    {
        $histories = $this->riwayatQuery($modul, $reference)
            ->orderByDesc('id')
            ->get(['status']);

        $count = 0;

        foreach ($histories as $history) {
            if ($history->status === ApprovalStatus::Diajukan) {
                break;
            }

            if (in_array($history->status, [ApprovalStatus::Diperiksa, ApprovalStatus::Disetujui], true)) {
                $count++;
            }
        }

        return min($count, $steps->count());
    }

    /**
     * Ensure a document can be decided.
     */
    private function pastikanStatusDapatDiputuskan(string $modul, Model $reference): void
    {
        $status = $this->getStatusSaatIni($modul, $reference);

        if (! in_array($status, [ApprovalStatus::Diajukan, ApprovalStatus::Diperiksa], true)) {
            $this->gagal('Dokumen tidak dapat diputuskan dari status '.$status->label().'.');
        }
    }

    /**
     * Ensure the actor owns the document or is an administrator.
     */
    private function pastikanPemilikAtauAdmin(Model $reference, User $actor): void
    {
        $pemilikId = $this->pemilikId($reference);

        if (! $actor->isAdmin() && $pemilikId !== null && $pemilikId !== $actor->getKey()) {
            $this->gagal('Anda tidak berhak mengajukan dokumen ini.');
        }
    }

    /**
     * Ensure the actor matches the current step and is not the owner.
     */
    private function pastikanBolehBertindak(Model $reference, ApprovalFlowStep $step, User $actor): void
    {
        if ($actor->isAdmin() || $actor->isSuperAdmin()) {
            return;
        }

        $pemilikId = $this->pemilikId($reference);

        if ($pemilikId !== null && $pemilikId === $actor->getKey()) {
            $this->gagal('Anda tidak dapat menyetujui dokumen milik sendiri.');
        }

        if ($actor->role !== $step->role_penyetuju) {
            $this->gagal('Role Anda tidak sesuai dengan tahap persetujuan saat ini.');
        }
    }

    /**
     * Ensure a note is present for rejection or revision.
     */
    private function pastikanCatatan(?string $catatan, string $pesan): void
    {
        if (trim((string) $catatan) === '') {
            $this->gagal($pesan);
        }
    }

    /**
     * Get the owner identifier from a reference model.
     */
    private function pemilikId(Model $reference): ?int
    {
        foreach (['user_id', 'pegawai_id', 'created_by'] as $attribute) {
            $value = $reference->getAttribute($attribute);

            if ($value !== null && $value !== '') {
                return (int) $value;
            }
        }

        return null;
    }

    /**
     * Persist one approval history entry.
     */
    private function catat(
        string $modul,
        Model $reference,
        ApprovalStatus $status,
        User $actor,
        ?string $catatan,
        string $aksi
    ): ApprovalHistory {
        $history = ApprovalHistory::query()->create([
            'modul' => $modul,
            'reference_type' => $reference->getMorphClass(),
            'reference_id' => $reference->getKey(),
            'status' => $status->value,
            'catatan' => filled($catatan) ? trim((string) $catatan) : null,
            'acted_by' => $actor->getKey(),
            'acted_at' => now(),
        ]);

        if ($reference->isFillable('status') || array_key_exists('status', $reference->getAttributes())) {
            $updateData = ['status' => $status];
            if ($status === ApprovalStatus::Diajukan && ($reference->isFillable('submitted_at') || array_key_exists('submitted_at', $reference->getAttributes()))) {
                $updateData['submitted_at'] = now();
            }
            if ($status === ApprovalStatus::Disetujui && ($reference->isFillable('approved_at') || array_key_exists('approved_at', $reference->getAttributes()))) {
                $updateData['approved_at'] = now();
            }
            $reference->update($updateData);
        }

        $this->auditLogger->catat(
            'approval',
            $aksi,
            $reference,
            null,
            [
                'modul' => $modul,
                'status' => $status->value,
                'catatan' => $history->catatan,
                'approval_history_id' => $history->getKey(),
            ],
            $actor->getKey()
        );

        if ($reference instanceof Sppd) {
            // Notifikasi ke pegawai pemilik SPPD (jika status berubah bukan oleh dirinya sendiri saat pengajuan)
            if ($reference->user && ($status !== ApprovalStatus::Diajukan || $actor->id !== $reference->user_id)) {
                $reference->user->notify(new SppdStatusNotification($reference, $status->value, $history->catatan));
            }

            // Notifikasi ke seluruh Administrator jika ada pengajuan SPPD baru atau pengajuan ulang
            if ($status === ApprovalStatus::Diajukan) {
                $admins = User::query()
                    ->aktif()
                    ->where('role', Role::Admin->value)
                    ->get();

                foreach ($admins as $admin) {
                    $admin->notify(new SppdPengajuanNotification($reference, $actor, $history->catatan));
                }
            }
        }

        return $history;
    }

    /**
     * Build the history query for one reference.
     */
    private function riwayatQuery(string $modul, Model $reference): \Illuminate\Database\Eloquent\Builder
    {
        return ApprovalHistory::query()
            ->where('modul', $modul)
            ->where('reference_type', $reference->getMorphClass())
            ->where('reference_id', $reference->getKey());
    }

    /**
     * Throw a validation error with an Indonesian message.
     */
    private function gagal(string $pesan): never
    {
        throw ValidationException::withMessages([
            'approval' => $pesan,
        ]);
    }
}
