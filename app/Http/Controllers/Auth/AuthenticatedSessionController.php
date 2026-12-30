<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        $kepalaTimId = Tim::query()->whereNotNull('kepala_tim_id')->value('kepala_tim_id');

        $shortcutUsers = [
            'admin' => User::query()->aktif()->where('role', Role::Admin->value)->orderBy('id')->first(),
            'pegawai' => User::query()->aktif()->where('role', Role::Pegawai->value)->where('id', '!=', $kepalaTimId ?? 0)->orderBy('id')->first(),
            'kepala_tim' => $kepalaTimId ? User::query()->aktif()->find($kepalaTimId) : null,
            'pimpinan' => User::query()->aktif()->where('role', Role::Pimpinan->value)->orderBy('id')->first(),
        ];

        $daftarPegawai = User::query()
            ->aktif()
            ->where('role', Role::Pegawai->value)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'nip', 'jabatan']);

        return view('auth.login', [
            'shortcutUsers' => $shortcutUsers,
            'daftarPegawai' => $daftarPegawai,
        ]);
    }

    /**
     * Shortcut login langsung menggunakan akun dari database berdasarkan role atau user_id.
     */
    public function quickLogin(Request $request): RedirectResponse
    {
        $user = null;

        if ($request->filled('user_id')) {
            $user = User::query()->aktif()->find((int) $request->input('user_id'));
        } elseif ($request->input('role') === 'kepala_tim') {
            $kepalaTimId = Tim::query()->whereNotNull('kepala_tim_id')->value('kepala_tim_id');
            $user = $kepalaTimId ? User::query()->aktif()->find($kepalaTimId) : null;
        } elseif ($request->filled('role')) {
            $user = User::query()
                ->aktif()
                ->where('role', (string) $request->input('role'))
                ->orderBy('id')
                ->first();
        }

        if (! $user) {
            return redirect()
                ->route('login')
                ->withErrors(['username' => 'Akun untuk peran tersebut belum tersedia di database.']);
        }

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->to(route(
            $user->dashboardRoute(),
            absolute: false
        ));
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->to(route(
            $request->user()->dashboardRoute(),
            absolute: false
        ));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar dari SIAP-BPS.');
    }
}
