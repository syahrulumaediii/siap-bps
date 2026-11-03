<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * Sensitive attributes that must never be written to the audit trail.
     *
     * @var array<int, string>
     */
    private const SENSITIVE_ATTRIBUTES = [
        'password',
        'password_confirmation',
        'remember_token',
        'token',
        'api_token',
        'private_key',
    ];

    /**
     * Record an audit entry.
     *
     * @param  array<string, mixed>|null  $nilaiLama
     * @param  array<string, mixed>|null  $nilaiBaru
     */
    public function catat(
        string $modul,
        string $aksi,
        ?Model $model = null,
        ?array $nilaiLama = null,
        ?array $nilaiBaru = null,
        ?int $userId = null,
    ): ?AuditLog {
        if (! $this->tableTersedia()) {
            return null;
        }

        $request = app()->runningInConsole() ? null : request();

        return AuditLog::query()->create([
            'user_id' => $userId ?? Auth::id(),
            'modul' => $modul,
            'aksi' => $aksi,
            'model_type' => $model?->getMorphClass(),
            'model_id' => $model?->getKey(),
            'nilai_lama' => $this->bersihkan($nilaiLama),
            'nilai_baru' => $this->bersihkan($nilaiBaru),
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }

    /**
     * Record a model lifecycle audit entry.
     *
     * @param  array<string, mixed>|null  $nilaiLama
     * @param  array<string, mixed>|null  $nilaiBaru
     */
    public function catatModel(string $aksi, Model $model, ?array $nilaiLama = null, ?array $nilaiBaru = null): void
    {
        $this->catat(
            Str::snake(class_basename($model)),
            $aksi,
            $model,
            $nilaiLama,
            $nilaiBaru
        );
    }

    /**
     * Determine whether the audit table is ready.
     */
    private function tableTersedia(): bool
    {
        static $tersedia = null;

        if ($tersedia === null) {
            try {
                $tersedia = Schema::hasTable('audit_logs');
            } catch (\Throwable) {
                $tersedia = false;
            }
        }

        return $tersedia;
    }

    /**
     * Remove sensitive values and normalize JSON-safe values.
     *
     * @param  array<string, mixed>|null  $nilai
     * @return array<string, mixed>|null
     */
    private function bersihkan(?array $nilai): ?array
    {
        if ($nilai === null) {
            return null;
        }

        $bersih = [];

        foreach ($nilai as $kunci => $isi) {
            if (in_array(Str::lower((string) $kunci), self::SENSITIVE_ATTRIBUTES, true)) {
                continue;
            }

            $bersih[$kunci] = $this->normalisasiNilai($isi);
        }

        return $bersih;
    }

    /**
     * Normalisasi nilai agar aman dikonversi menjadi JSON.
     */
    private function normalisasiNilai(mixed $isi): mixed
    {
        if ($isi instanceof \BackedEnum) {
            return $isi->value;
        }

        if ($isi instanceof \UnitEnum) {
            return $isi->name;
        }

        if ($isi instanceof \DateTimeInterface) {
            return $isi->format(DATE_ATOM);
        }

        if (is_array($isi)) {
            return array_map(fn ($item) => $this->normalisasiNilai($item), $isi);
        }

        if (is_object($isi)) {
            if ($isi instanceof \JsonSerializable) {
                return $isi->jsonSerialize();
            }

            if (method_exists($isi, '__toString')) {
                return (string) $isi;
            }

            return (array) $isi;
        }

        if (is_string($isi) && mb_strlen($isi) > 2000) {
            return mb_substr($isi, 0, 2000).'…';
        }

        return $isi;
    }
}
