<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use App\Models\Tim;
use App\Notifications\CutiStatusNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PersetujuanCutiController extends Controller
{
    /**
     * Tampilkan daftar pengajuan cuti anggota tim untuk disetujui Kepala Tim.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();
        $isPimpinan = $user->isPimpinan();
        $isKepalaTim = $user->isKepalaTim();

        if (! $isAdmin && ! $isPimpinan && ! $isKepalaTim) {
            abort(403, 'Akses terbatas untuk Kepala Tim, Pimpinan, dan Administrator.');
        }

        $anggotaTimIds = $user->anggotaTimIds();
        $timDipimpin = $user->timDipimpin()->with('users')->get();

        $search = trim((string) $request->query('cari', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Cuti::query()
            ->with(['user.tim', 'disetujuiOleh'])
            ->when(! $isAdmin && ! $isPimpinan, function (Builder $q) use ($anggotaTimIds, $user): void {
                $q->whereIn('user_id', $anggotaTimIds)
                    ->where('user_id', '!=', $user->id);
            })
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->whereHas('user', function (Builder $u) use ($search): void {
                    $u->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn (Builder $q) => $q->where('status', $status));

        $cuti = $query
            ->orderByRaw("CASE WHEN status = 'menunggu_persetujuan' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $pendingCount = Cuti::query()
            ->when(! $isAdmin && ! $isPimpinan, fn (Builder $q) => $q->whereIn('user_id', $anggotaTimIds)->where('user_id', '!=', $user->id))
            ->where('status', Cuti::STATUS_MENUNGGU)
            ->count();

        return view('pegawai.persetujuan-cuti.index', [
            'cuti' => $cuti,
            'search' => $search,
            'status' => $status,
            'pendingCount' => $pendingCount,
            'timDipimpin' => $timDipimpin,
            'isKepalaTim' => $isKepalaTim,
            'isPimpinan' => $isPimpinan,
            'isAdmin' => $isAdmin,
        ]);
    }

    /**
     * Setujui (ACC) pengajuan cuti anggota tim.
     */
    public function setujui(Request $request, Cuti $cuti): RedirectResponse
    {
        $user = $request->user();
        $this->pastikanBerwenang($user, $cuti);

        $cuti->update([
            'status' => Cuti::STATUS_DISETUJUI,
            'disetujui_oleh' => $user->id,
            'disetujui_pada' => now(),
            'catatan_penolakan' => null,
        ]);

        $cuti->user?->notify(new CutiStatusNotification($cuti, 'disetujui'));

        return back()->with('success', "Pengajuan cuti atas nama {$cuti->user?->name} berhasil di-ACC (disetujui).");
    }

    /**
     * Tolak pengajuan cuti anggota tim.
     */
    public function tolak(Request $request, Cuti $cuti): RedirectResponse
    {
        $user = $request->user();
        $this->pastikanBerwenang($user, $cuti);

        $validated = $request->validate([
            'catatan_penolakan' => ['required', 'string', 'max:500'],
        ], [
            'catatan_penolakan.required' => 'Mohon berikan alasan penolakan cuti.',
        ]);

        $cuti->update([
            'status' => Cuti::STATUS_DITOLAK,
            'disetujui_oleh' => $user->id,
            'disetujui_pada' => now(),
            'catatan_penolakan' => $validated['catatan_penolakan'],
        ]);

        $cuti->user?->notify(new CutiStatusNotification($cuti, 'ditolak', $validated['catatan_penolakan']));

        return back()->with('success', "Pengajuan cuti atas nama {$cuti->user?->name} telah ditolak.");
    }

    /**
     * Pastikan aktor berwenang memproses cuti (Kepala Tim yang bersangkutan, Pimpinan, atau Admin).
     */
    private function pastikanBerwenang($user, Cuti $cuti): void
    {
        if ((int) $cuti->user_id === (int) $user->id) {
            abort(403, 'Anda tidak dapat menyetujui atau menolak pengajuan cuti Anda sendiri. Cuti Kepala Tim harus disetujui oleh Pimpinan/Kepala BPS.');
        }

        if ($user->isAdmin() || $user->isPimpinan()) {
            return;
        }

        $anggotaTimIds = $user->anggotaTimIds();
        if (! in_array((int) $cuti->user_id, $anggotaTimIds, true)) {
            abort(403, 'Anda hanya berwenang menyetujui atau menolak cuti dari anggota tim yang Anda pimpin.');
        }
    }
}

