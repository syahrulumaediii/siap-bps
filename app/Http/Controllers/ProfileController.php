<?php

namespace App\Http\Controllers;

use App\Models\Tim;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    /**
     * Display the authenticated user's profile, work information, and notification preferences.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing(['preferensiNotifikasi', 'tim']);

        return view('profile.edit', [
            'user' => $user,
            'preferensi' => $user->preferensiNotifikasi,
            'daftarTim' => $user->isAdmin()
                ? Tim::query()->orderBy('nama')->get(['id', 'nama'])
                : collect(),
        ]);
    }

    /**
     * Perbarui foto profil, informasi pribadi, informasi pekerjaan, dan/atau preferensi notifikasi.
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $preferenceKeys = [
            'update_preferences',
            'internal_enabled',
            'email_enabled',
            'whatsapp_enabled',
            'agenda_enabled',
            'cuti_enabled',
            'sppd_enabled',
            'spj_enabled',
            'surat_enabled',
        ];
        $updatingPreferences = $request->hasAny($preferenceKeys);

        $rules = [
            'foto_profil' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'email' => [
                'sometimes',
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_whatsapp' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
                function (string $attribute, ?string $value, \Closure $fail): void {
                    if (! empty($value) && ! User::isValidIndonesianPhone($value)) {
                        $fail('Format nomor WhatsApp tidak valid. Gunakan format nomor ponsel Indonesia (contoh: 081234567890).');
                    }
                },
            ],
            'jabatan' => ['sometimes', 'nullable', 'string', 'max:150'],
            'golongan' => ['sometimes', 'nullable', 'string', 'max:10'],
            'status_kepegawaian' => ['sometimes', 'nullable', 'string', 'in:PNS,PPPK'],
            'unit_kerja' => ['sometimes', 'nullable', 'string', 'max:150'],
            'internal_enabled' => ['nullable', 'boolean'],
            'email_enabled' => ['nullable', 'boolean'],
            'whatsapp_enabled' => ['nullable', 'boolean'],
            'agenda_enabled' => ['nullable', 'boolean'],
            'cuti_enabled' => ['nullable', 'boolean'],
            'sppd_enabled' => ['nullable', 'boolean'],
            'spj_enabled' => ['nullable', 'boolean'],
            'surat_enabled' => ['nullable', 'boolean'],
        ];

        if ($isAdmin) {
            $rules['tim_id'] = ['sometimes', 'nullable', 'integer', 'exists:tim,id'];
        }

        $validated = $request->validate($rules, [
            'foto_profil.image' => 'File foto profil harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto profil harus JPG, JPEG, PNG, atau WEBP.',
            'foto_profil.max' => 'Ukuran foto profil maksimal 2 MB.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 150 karakter.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
            'status_kepegawaian.in' => 'Status kepegawaian harus PNS atau PPPK.',
            'tim_id.exists' => 'Tim yang dipilih tidak ditemukan.',
        ]);

        // Tentukan email & nomor WhatsApp efektif setelah pembaruan
        $effectiveEmail = array_key_exists('email', $validated) ? $validated['email'] : $user->email;
        $effectivePhone = array_key_exists('no_whatsapp', $validated) ? $validated['no_whatsapp'] : $user->no_whatsapp;

        // Cegah mengaktifkan notifikasi email tanpa alamat email
        if ($updatingPreferences && $request->boolean('email_enabled') && empty($effectiveEmail)) {
            return back()
                ->withErrors(['email' => 'Silakan isi alamat email Anda terlebih dahulu untuk mengaktifkan notifikasi email.'])
                ->withInput();
        }

        // Cegah mengaktifkan notifikasi WhatsApp tanpa nomor WhatsApp
        if ($updatingPreferences && $request->boolean('whatsapp_enabled') && empty($effectivePhone)) {
            return back()
                ->withErrors(['no_whatsapp' => 'Silakan isi nomor WhatsApp Anda terlebih dahulu untuk mengaktifkan notifikasi WhatsApp.'])
                ->withInput();
        }

        $updates = [];

        foreach (['name', 'email', 'no_whatsapp', 'jabatan', 'golongan', 'status_kepegawaian', 'unit_kerja'] as $field) {
            if (array_key_exists($field, $validated)) {
                $value = is_string($validated[$field]) ? trim($validated[$field]) : $validated[$field];
                $updates[$field] = $value === '' ? null : $value;
            }
        }

        if ($isAdmin && array_key_exists('tim_id', $validated)) {
            $updates['tim_id'] = $validated['tim_id'] ?: null;
        }

        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $extension = strtolower($file->guessExtension() ?: $file->extension() ?: 'jpg');
            $extension = $extension === 'jpeg' ? 'jpg' : $extension;
            $filename = $user->id.'-'.Str::random(16).'.'.$extension;
            $newPath = $file->storeAs('profile-images', $filename, 'public');

            if ($newPath !== false) {
                $newPath = str_replace('\\', '/', (string) $newPath);
                if (! empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
                    Storage::disk('public')->delete($user->foto_profil);
                }
                $updates['foto_profil'] = $newPath;
            }
        }

        if ($updates !== []) {
            // Hindari menyimpan nama kosong apabila field name tidak dikirim dengan nilai valid
            if (array_key_exists('name', $updates) && $updates['name'] === null) {
                unset($updates['name']);
            }
            $user->update($updates);
        }

        if ($updatingPreferences) {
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
        }

        $pesan = match (true) {
            $updatingPreferences && ! $request->hasAny(['name', 'foto_profil', 'jabatan', 'golongan', 'status_kepegawaian', 'unit_kerja', 'tim_id']) => 'Kontak dan preferensi notifikasi berhasil disimpan.',
            default => 'Profil berhasil diperbarui.',
        };

        return redirect()
            ->route('profile.edit')
            ->with('success', $pesan);
    }

    /**
     * Serve the user's profile image through the authenticated route.
     */
    public function photo(User $user): StreamedResponse
    {
        abort_if(empty($user->foto_profil), 404);

        $path = ltrim(str_replace('\\', '/', (string) $user->foto_profil), '/');
        abort_unless(Storage::disk('public')->exists($path), 404);

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/jpeg';

        return Storage::disk('public')->response(
            $path,
            basename($path),
            [
                'Content-Type' => $mime,
                'Cache-Control' => 'private, max-age=86400',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Remove the authenticated user's profile image.
     */
    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! empty($user->foto_profil)) {
            $path = ltrim(str_replace('\\', '/', (string) $user->foto_profil), '/');
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }

            $user->update(['foto_profil' => null]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Foto profil berhasil dihapus.');
    }
}
