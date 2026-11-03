<?php

namespace App\Models\Concerns;

use App\Services\AuditLogger;

trait Auditable
{
    /**
     * Register model lifecycle audit listeners.
     */
    public static function bootAuditable(): void
    {
        static::created(function (self $model): void {
            app(AuditLogger::class)->catatModel(
                'tambah',
                $model,
                null,
                $model->getAttributes()
            );
        });

        static::updated(function (self $model): void {
            $perubahan = $model->getChanges();
            unset($perubahan['updated_at']);

            if ($perubahan === []) {
                return;
            }

            $lama = array_intersect_key($model->getOriginal(), $perubahan);
            app(AuditLogger::class)->catatModel('ubah', $model, $lama, $perubahan);
        });

        static::deleted(function (self $model): void {
            app(AuditLogger::class)->catatModel(
                'hapus',
                $model,
                $model->getOriginal(),
                null
            );
        });
    }
}
