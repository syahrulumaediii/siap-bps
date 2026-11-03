<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTestingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tim = Tim::first();

        $user = User::withTrashed()->firstOrNew(['nip' => 'user']);
        $user->fill([
            'name' => 'User Testing',
            'email' => 'user@bps.go.id',
            'jabatan' => 'Pranata Komputer Ahli Pertama',
            'golongan' => 'III/a',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
            'tim_id' => $tim?->id,
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $user->password = Hash::make('user');
        $user->deleted_at = null;
        $user->save();
    }
}

