<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database in dependency order.
     */
    public function run(): void
    {
        $this->call([
            TimSeeder::class,
            KecamatanSeeder::class,
            JenisKepentinganSeeder::class,
            PegawaiSeeder::class,
            AdminSeeder::class,
            RolePermissionSeeder::class,
            ApprovalFlowSeeder::class,
            KegiatanSeeder::class,
            PengaturanLaporanSeeder::class,
            UserTestingSeeder::class,
        ]);
    }
}
