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
     * Seed testing accounts for all available roles.
     */
    public function run(): void
    {
        $tim = Tim::first();

        $accounts = [
            [
                'nip' => '000000000000000001',
                'username' => 'admin',
                'name' => 'Administrator SIAP-BPS',
                'email' => 'admin@bps.go.id',
                'jabatan' => 'Administrator Sistem',
                'golongan' => null,
                'status_kepegawaian' => 'PNS',
                'unit_kerja' => 'BPS Kabupaten Cirebon',
                'tim_id' => null,
                'role' => Role::Admin,
                'password' => 'admin123',
            ],
            [
                'nip' => 'pimpinan',
                'username' => 'pimpinan',
                'name' => 'Kepala BPS Kabupaten Cirebon',
                'email' => 'pimpinan@bps.go.id',
                'jabatan' => 'Kepala BPS Kabupaten Cirebon',
                'golongan' => 'IV/a',
                'status_kepegawaian' => 'PNS',
                'unit_kerja' => 'BPS Kabupaten Cirebon',
                'tim_id' => null,
                'role' => Role::Pimpinan,
                'password' => 'password',
            ],
            [
                'nip' => 'user',
                'username' => 'user',
                'name' => 'Pegawai SIAP-BPS',
                'email' => 'user@bps.go.id',
                'jabatan' => 'Pranata Komputer Ahli Pertama',
                'golongan' => 'III/a',
                'status_kepegawaian' => 'PNS',
                'unit_kerja' => 'BPS Kabupaten Cirebon',
                'tim_id' => $tim?->id,
                'role' => Role::Pegawai,
                'password' => 'user',
            ],
        ];

        foreach ($accounts as $data) {
            $user = User::withTrashed()->firstOrNew(['nip' => $data['nip']]);
            $user->fill([
                'username' => $data['username'],
                'name' => $data['name'],
                'email' => $data['email'],
                'jabatan' => $data['jabatan'],
                'golongan' => $data['golongan'],
                'status_kepegawaian' => $data['status_kepegawaian'],
                'unit_kerja' => $data['unit_kerja'],
                'tim_id' => $data['tim_id'],
                'role' => $data['role'],
                'is_active' => true,
            ]);
            $user->password = Hash::make($data['password']);
            $user->deleted_at = null;
            $user->save();
        }

        $firstTim = Tim::first();
        if ($firstTim && ! $firstTim->kepala_tim_id) {
            $kepala = User::query()->where('role', Role::Pegawai->value)->where('id', '!=', 50)->first();
            if ($kepala) {
                $firstTim->update(['kepala_tim_id' => $kepala->id]);
            }
        }
    }
}
