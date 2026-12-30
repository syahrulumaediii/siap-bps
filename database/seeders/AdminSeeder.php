<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * NIP akun administrator awal.
     */
    public const NIP = '000000000000000001';

    /**
     * Username akun administrator awal.
     */
    public const USERNAME = 'admin';

    /**
     * Password awal akun administrator.
     *
     * Nilai ini hanya untuk instalasi awal dan wajib diganti setelah login.
     */
    public const PASSWORD = 'admin123';

    /**
     * Seed the application's initial administrator account.
     */
    public function run(): void
    {
        $admin = User::withTrashed()->firstOrNew(['nip' => self::NIP]);
        $baru = ! $admin->exists;

        $admin->fill([
            'username' => self::USERNAME,
            'name' => 'Administrator SIAP-BPS',
            'jabatan' => 'Administrator Sistem',
            'golongan' => null,
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
            'role' => Role::Admin,
            'is_active' => true,
        ]);

        if ($baru) {
            $admin->password = Hash::make(self::PASSWORD);
        }

        $admin->deleted_at = null;
        $admin->save();
    }
}
