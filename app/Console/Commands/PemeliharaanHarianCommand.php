<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\File;

class PemeliharaanHarianCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sikat:pemeliharaan-harian {--clean-notifications : Bersihkan juga notifikasi lama yang sudah dibaca sesuai retensi SOP}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bersihkan file temporary laporan (>24 jam) dan notifikasi lama yang sudah dibaca sesuai SOP.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $deletedTempFiles = 0;
        $tempDirectories = [
            storage_path('app/temp'),
            storage_path('app/private/temp'),
            storage_path('framework/cache/laravel-excel'),
        ];

        $cutoffTimestamp = Carbon::now()->subHours(24)->getTimestamp();

        foreach ($tempDirectories as $dir) {
            if (! File::isDirectory($dir)) {
                continue;
            }

            foreach (File::files($dir) as $file) {
                if ($file->getMTime() <= $cutoffTimestamp) {
                    File::delete($file->getPathname());
                    $deletedTempFiles++;
                }
            }
        }

        $deletedNotifications = 0;
        $cleanNotifEnabled = $this->option('clean-notifications')
            || filter_var(env('NOTIFICATION_CLEANUP_ENABLED', false), FILTER_VALIDATE_BOOL);

        if ($cleanNotifEnabled) {
            $retentionDays = max(30, (int) env('NOTIFICATION_RETENTION_DAYS', 90));
            $deletedNotifications = DatabaseNotification::query()
                ->whereNotNull('read_at')
                ->where('read_at', '<=', Carbon::now()->subDays($retentionDays))
                ->delete();
        }

        $this->info("Pemeliharaan selesai: {$deletedTempFiles} file temporary dan {$deletedNotifications} notifikasi lama dibersihkan.");

        return self::SUCCESS;
    }
}
