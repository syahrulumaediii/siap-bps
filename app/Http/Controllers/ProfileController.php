<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile and notification preferences.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('preferensiNotifikasi');

        return view('profile.edit', [
            'user' => $user,
            'preferensi' => $user->preferensiNotifikasi,
        ]);
    }

    /**
     * Perbarui data kontak dan preferensi notifikasi pegawai.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'email' => [
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_whatsapp' => [
                'nullable',
                'string',
                'max:20',
                function (string $attribute, ?string $value, \Closure $fail): void {
                    if (! empty($value) && ! User::isValidIndonesianPhone($value)) {
                        $fail('Format nomor WhatsApp tidak valid. Gunakan format nomor ponsel Indonesia (contoh: 081234567890).');
                    }
                },
            ],
            'internal_enabled' => ['nullable', 'boolean'],
            'email_enabled' => ['nullable', 'boolean'],
            'whatsapp_enabled' => ['nullable', 'boolean'],
            'agenda_enabled' => ['nullable', 'boolean'],
            'cuti_enabled' => ['nullable', 'boolean'],
            'sppd_enabled' => ['nullable', 'boolean'],
            'spj_enabled' => ['nullable', 'boolean'],
            'surat_enabled' => ['nullable', 'boolean'],
        ]);

        // Cegah mengaktifkan notifikasi email tanpa alamat email
        if (! empty($validated['email_enabled']) && empty($validated['email'])) {
            return back()
                ->withErrors(['email' => 'Silakan isi alamat email Anda terlebih dahulu untuk mengaktifkan notifikasi email.'])
                ->withInput();
        }

        // Cegah mengaktifkan notifikasi WhatsApp tanpa nomor WhatsApp
        if (! empty($validated['whatsapp_enabled']) && empty($validated['no_whatsapp'])) {
            return back()
                ->withErrors(['no_whatsapp' => 'Silakan isi nomor WhatsApp Anda terlebih dahulu untuk mengaktifkan notifikasi WhatsApp.'])
                ->withInput();
        }

        // Perbarui info kontak pada tabel users
        $user->update([
            'email' => $validated['email'] ?? null,
            'no_whatsapp' => $validated['no_whatsapp'] ?? null,
        ]);

        // Perbarui preferensi notifikasi
        $user->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'internal_enabled' => $request->boolean('internal_enabled'),
                'email_enabled' => $request->boolean('email_enabled'),
                'whatsapp_enabled' => $request->boolean('whatsapp_enabled'),
                'agenda_enabled' => $request->boolean('agenda_enabled'),
                'cuti_enabled' => $request->boolean('cuti_enabled'),
                'sppd_enabled' => $request->boolean('sppd_enabled'),
                'spj_enabled' => $request->boolean('spj_enabled'),
                'surat_enabled' => $request->boolean('surat_enabled'),
            ]
        );

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kontak dan preferensi notifikasi berhasil disimpan.');
    }
}
