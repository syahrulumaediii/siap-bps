<?php

namespace App\Http\Controllers;

use App\Services\PanduanService;
use Illuminate\View\View;

class PanduanController extends Controller
{
    /**
     * Tampilkan halaman Info Panduan Penggunaan & Flowchart Alur Kerja untuk semua role.
     */
    public function index(): View
    {
        $user = auth()->user();

        return view('panduan.index', [
            'daftarPanduan' => array_values(PanduanService::panduanUntukRole($user)),
            'alurUtama' => PanduanService::alurUntukRole($user),
        ]);
    }
}

