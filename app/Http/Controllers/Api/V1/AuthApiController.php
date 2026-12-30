<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginApiRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthApiController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * POST /api/v1/login
     */
    public function login(LoginApiRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = User::query()
            ->where('username', $credentials['username'])
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'username' => ['Username atau password yang Anda masukkan salah.'],
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'username' => ['Akun pegawai Anda saat ini tidak aktif. Silakan hubungi administrator.'],
            ]);
        }

        $deviceName = $credentials['device_name'] ?? 'siap-bps-mobile';
        $token = $user->createToken($deviceName)->plainTextToken;

        $this->auditLogger->catat(
            modul: 'auth',
            aksi: 'api_login',
            model: $user,
            nilaiLama: null,
            nilaiBaru: ['device_name' => $deviceName],
            userId: $user->id,
        );

        $user->load(['tim', 'preferensiNotifikasi']);

        return $this->successResponse([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => (new UserResource($user))->resolve(),
        ], 'Login berhasil.');
    }

    /**
     * POST /api/v1/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $user->currentAccessToken()?->delete();

            $this->auditLogger->catat(
                modul: 'auth',
                aksi: 'api_logout',
                model: $user,
                userId: $user->id,
            );
        }

        return $this->successResponse(null, 'Logout berhasil.');
    }

    /**
     * GET /api/v1/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['tim', 'preferensiNotifikasi']);

        return $this->successResponse(
            (new UserResource($user))->resolve(),
            'Data profil pengguna berhasil dimuat.'
        );
    }

    /**
     * PUT /api/v1/profile/password
     */
    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password saat ini tidak sesuai.'],
            ]);
        }

        $user->update([
            'password' => $validated['password'],
        ]);

        return $this->successResponse(null, 'Password berhasil diperbarui.');
    }

    /**
     * PUT /api/v1/profile/preferensi-notifikasi
     */
    public function updatePreferensi(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
            'no_whatsapp' => ['nullable', 'string', 'max:20'],
            'internal_enabled' => ['nullable', 'boolean'],
            'email_enabled' => ['nullable', 'boolean'],
            'whatsapp_enabled' => ['nullable', 'boolean'],
            'agenda_enabled' => ['nullable', 'boolean'],
            'cuti_enabled' => ['nullable', 'boolean'],
            'sppd_enabled' => ['nullable', 'boolean'],
            'spj_enabled' => ['nullable', 'boolean'],
            'surat_enabled' => ['nullable', 'boolean'],
        ]);

        if (array_key_exists('email', $validated) || array_key_exists('no_whatsapp', $validated)) {
            $user->update([
                'email' => $validated['email'] ?? $user->email,
                'no_whatsapp' => $validated['no_whatsapp'] ?? $user->no_whatsapp,
            ]);
        }

        $preferensi = $user->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'internal_enabled' => (bool) ($validated['internal_enabled'] ?? true),
                'email_enabled' => (bool) ($validated['email_enabled'] ?? false),
                'whatsapp_enabled' => (bool) ($validated['whatsapp_enabled'] ?? false),
                'agenda_enabled' => (bool) ($validated['agenda_enabled'] ?? true),
                'cuti_enabled' => (bool) ($validated['cuti_enabled'] ?? true),
                'sppd_enabled' => (bool) ($validated['sppd_enabled'] ?? true),
                'spj_enabled' => (bool) ($validated['spj_enabled'] ?? true),
                'surat_enabled' => (bool) ($validated['surat_enabled'] ?? true),
            ]
        );

        $user->setRelation('preferensiNotifikasi', $preferensi);

        return $this->successResponse(
            (new UserResource($user->load('tim')))->resolve(),
            'Preferensi notifikasi berhasil diperbarui.'
        );
    }
}
