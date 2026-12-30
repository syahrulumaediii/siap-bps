<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\Concerns\ReadsCsv;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PegawaiSeeder extends Seeder
{
    use ReadsCsv;

    /**
     * Password default akun pegawai.
     */
    public const DEFAULT_PASSWORD = 'password';

    /**
     * Seed employee accounts from CSV.
     */
    public function run(): void
    {
        foreach ($this->readCsv('pegawai.csv') as $row) {
            $nip = $this->csvValue($row, 'nip');

            if ($nip === '') {
                continue;
            }

            if ($nip === AdminSeeder::NIP) {
                Log::info('PegawaiSeeder: NIP administrator dilewati.', ['nip' => $nip]);

                continue;
            }

            $pegawai = User::withTrashed()->firstOrNew(['nip' => $nip]);
            $baru = ! $pegawai->exists;
            $username = $this->csvValue($row, 'username');
            $golongan = $this->csvValue($row, 'golongan');
            $statusKepegawaian = $this->csvValue($row, 'status_kepegawaian');
            $unitKerja = $this->csvValue($row, 'unit_kerja');

            $pegawai->fill([
                'username' => $username !== '' ? $username : $pegawai->username,
                'name' => $this->csvValue($row, 'nama'),
                'jabatan' => $this->csvValue($row, 'jabatan') ?: null,
                'golongan' => $golongan !== '' ? $golongan : null,
                'status_kepegawaian' => $statusKepegawaian !== '' ? $statusKepegawaian : null,
                'unit_kerja' => $unitKerja !== '' ? $unitKerja : null,
            ]);

            if ($baru) {
                $pegawai->role = Role::Pegawai;
                $pegawai->is_active = true;
                $pegawai->tim_id = null;
                $pegawai->password = Hash::make(self::DEFAULT_PASSWORD);
            }

            $pegawai->save();
        }
    }
}
