<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimSayaController extends Controller
{
    /**
     * Tampilkan informasi tim kerja dan anggota tim yang dipimpin oleh Kepala Tim.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        if (! $user->isKepalaTim() && ! $user->isAdmin()) {
            abort(403, 'Halaman ini khusus untuk Kepala Tim.');
        }

        $timList = Tim::query()
            ->when(! $user->isAdmin(), fn ($q) => $q->where('kepala_tim_id', $user->id))
            ->with([
                'users' => fn ($q) => $q->where('is_active', true)->orderBy('name'),
                'kegiatan' => fn ($q) => $q->where('is_active', true)->orderBy('nama'),
            ])
            ->get();

        return view('pegawai.tim-saya.index', [
            'user' => $user,
            'timList' => $timList,
        ]);
    }
}

