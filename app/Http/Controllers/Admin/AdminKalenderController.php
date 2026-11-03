<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\View\View;

class AdminKalenderController extends Controller
{
    /**
     * Display the administrator calendar and its filter options.
     */
    public function index(): View
    {
        return view('admin.kalender.index', [
            'daftarPegawai' => User::query()
                ->where('role', Role::Pegawai->value)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'nip']),
            'daftarTim' => Tim::query()
                ->orderBy('nama')
                ->get(['id', 'nama']),
            'daftarKegiatan' => Kegiatan::query()
                ->aktif()
                ->orderBy('nama')
                ->get(['id', 'nama', 'tahun']),
            'eventsUrl' => route('api.kalender.events'),
            'agendaCreateUrl' => route('admin.agenda.create'),
            'cutiCreateUrl' => route('admin.cuti.create'),
        ]);
    }
}
