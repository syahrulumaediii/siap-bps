<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\User;
use App\Notifications\PengajuanCutiNotification;
use App\Services\JadwalService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CutiSayaController extends Controller
{
    /**
     * Daftar jenis cuti awal yang tersedia pada form.
     */
    private const JENIS_CUTI = [
        'Cuti Tahunan',
        'Cuti Sakit',
        'Cuti Alasan Penting',
        'Cuti Melahirkan',
        'Lainnya',
    ];

    /**
     * Display the authenticated employee's leave records.
     */
    public function index(Request $request): View
    {
        $bulan = $request->integer('bulan');
        $bulan = $bulan >= 1 && $bulan <= 12 ? $bulan : 0;

        $tahun = $request->integer('tahun');
        $tahun = $tahun >= 2000 && $tahun <= 2100 ? $tahun : 0;

        $status = trim((string) $request->query('status', ''));

        $cuti = Cuti::query()
            ->with(['disetujuiOleh'])
            ->where('user_id', $request->user()->id)
            ->when($status !== '', fn (Builder $query) => $query->where('status', $status))
            ->when(
                $bulan > 0 || $tahun > 0,
                fn (Builder $query) => $this->terapkanFilterPeriode($query, $bulan, $tahun)
            )
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pegawai.cuti-saya.index', [
            'cuti' => $cuti,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'status' => $status,
            'user' => $request->user(),
        ]);
    }

    /**
     * Tampilkan form pengajuan cuti baru bagi pegawai.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $tim = $user->tim;
        $kepalaTim = $tim?->kepalaTim;

        return view('pegawai.cuti-saya.create', [
            'user' => $user,
            'tim' => $tim,
            'kepalaTim' => $kepalaTim,
            'daftarJenisCuti' => self::JENIS_CUTI,
        ]);
    }

    /**
     * Simpan pengajuan cuti pegawai.
     */
    public function store(Request $request, JadwalService $jadwalService): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'jenis_cuti' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai cuti wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai cuti wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai cuti tidak boleh sebelum tanggal mulai.',
            'jenis_cuti.required' => 'Jenis cuti wajib dipilih.',
        ]);

        // Cek apakah bentrok dengan agenda atau cuti yang sudah disetujui
        $konflik = $jadwalService->cekBentrokUntukCuti(
            $user->id,
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai']
        );

        if ($konflik !== null) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => "Jadwal bentrok: {$konflik->pesan}",
                ]);
        }

        $cuti = Cuti::query()->create([
            'user_id' => $user->id,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'jenis_cuti' => $validated['jenis_cuti'],
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => Cuti::STATUS_MENUNGGU,
            'created_by' => $user->id,
        ]);

        // Notifikasi ke atasan penyetuju:
        // Jika pemohon adalah Kepala Tim, maka persetujuan dikirim ke Pimpinan / Admin
        if ($user->isKepalaTim()) {
            $pimpinan = User::query()->aktif()->where('role', Role::Pimpinan->value)->first();
            if ($pimpinan) {
                $pimpinan->notify(new PengajuanCutiNotification($cuti, $user));
            }
            $pesanSukses = 'Pengajuan cuti Anda berhasil dikirim dan sedang menunggu persetujuan (ACC) Pimpinan / Kepala BPS.';
        } else {
            // Jika pegawai biasa, notifikasi dikirim ke Kepala Tim
            $kepalaTim = $user->tim?->kepalaTim;
            if ($kepalaTim && (int) $kepalaTim->id !== (int) $user->id) {
                $kepalaTim->notify(new PengajuanCutiNotification($cuti, $user));
            }
            $pesanSukses = 'Pengajuan cuti berhasil dikirim dan sedang menunggu persetujuan (ACC) Kepala Tim.';
        }

        return redirect()
            ->route('cuti-saya.index')
            ->with('success', $pesanSukses);
    }

    /**
     * Batalkan pengajuan cuti yang masih berstatus menunggu persetujuan.
     */
    public function destroy(Request $request, Cuti $cuti): RedirectResponse
    {
        if ((int) $cuti->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak berhak membatalkan cuti pegawai lain.');
        }

        if (! $cuti->isMenunggu()) {
            return redirect()
                ->route('cuti-saya.index')
                ->with('error', 'Hanya pengajuan cuti yang berstatus Menunggu Persetujuan yang dapat dibatalkan.');
        }

        $cuti->delete();

        return redirect()
            ->route('cuti-saya.index')
            ->with('success', 'Pengajuan cuti berhasil dibatalkan.');
    }

    /**
     * Terapkan filter bulan/tahun pada cuti milik pengguna.
     */
    private function terapkanFilterPeriode(Builder $query, int $bulan, int $tahun): Builder
    {
        if ($bulan > 0) {
            $tahun = $tahun > 0 ? $tahun : now()->year;
            $mulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $selesai = $mulai->copy()->endOfMonth();

            return $query
                ->whereDate('tanggal_mulai', '<=', $selesai->toDateString())
                ->whereDate('tanggal_selesai', '>=', $mulai->toDateString());
        }

        return $query
            ->whereDate('tanggal_mulai', '<=', $tahun.'-12-31')
            ->whereDate('tanggal_selesai', '>=', $tahun.'-01-01');
    }
}
