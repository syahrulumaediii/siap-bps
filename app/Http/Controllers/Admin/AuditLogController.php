<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Display the audit trail with filters.
     */
    public function index(Request $request): View
    {
        $modul = trim((string) $request->query('modul', ''));
        $aksi = trim((string) $request->query('aksi', ''));
        $userId = $request->integer('user_id');
        $dari = $this->tanggalValid($request->query('dari'));
        $sampai = $this->tanggalValid($request->query('sampai'));

        $audit = AuditLog::query()
            ->with('user:id,name,nip,role')
            ->when($modul !== '', fn ($query) => $query->where('modul', $modul))
            ->when($aksi !== '', fn ($query) => $query->where('aksi', $aksi))
            ->when($userId > 0, fn ($query) => $query->where('user_id', $userId))
            ->when($dari !== null, fn ($query) => $query->whereDate('created_at', '>=', $dari))
            ->when($sampai !== null, fn ($query) => $query->whereDate('created_at', '<=', $sampai))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit.index', [
            'audit' => $audit,
            'modul' => $modul,
            'aksi' => $aksi,
            'userId' => $userId,
            'dari' => $dari,
            'sampai' => $sampai,
            'daftarModul' => AuditLog::query()->distinct()->orderBy('modul')->pluck('modul'),
            'daftarAksi' => AuditLog::query()->distinct()->orderBy('aksi')->pluck('aksi'),
            'daftarPengguna' => User::query()->orderBy('name')->get(['id', 'name', 'nip']),
        ]);
    }

    /**
     * Validate a Y-m-d date query parameter.
     */
    private function tanggalValid(mixed $nilai): ?string
    {
        if (! is_string($nilai) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai) !== 1) {
            return null;
        }

        $tanggal = \DateTimeImmutable::createFromFormat('!Y-m-d', $nilai);

        return $tanggal !== false && $tanggal->format('Y-m-d') === $nilai ? $nilai : null;
    }
}
