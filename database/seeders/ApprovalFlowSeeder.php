<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\ApprovalFlow;
use Illuminate\Database\Seeder;

class ApprovalFlowSeeder extends Seeder
{
    /**
     * Seed the default approval flows for travel and correspondence modules.
     */
    public function run(): void
    {
        $flows = [
            'agenda' => [
                'nama' => 'Persetujuan Agenda Perjalanan Dinas',
                'steps' => [
                    ['urutan' => 1, 'role_penyetuju' => Role::Verifikator, 'nama_tahap' => 'Verifikasi Kelengkapan Dokumen'],
                    ['urutan' => 2, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan'],
                ],
            ],
            'sppd' => [
                'nama' => 'Persetujuan SPPD',
                'steps' => [
                    ['urutan' => 1, 'role_penyetuju' => Role::Verifikator, 'nama_tahap' => 'Verifikasi Kelengkapan SPPD'],
                    ['urutan' => 2, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan'],
                ],
            ],
            'spj' => [
                'nama' => 'Persetujuan SPJ',
                'steps' => [
                    ['urutan' => 1, 'role_penyetuju' => Role::Verifikator, 'nama_tahap' => 'Verifikasi Kelengkapan SPJ'],
                    ['urutan' => 2, 'role_penyetuju' => Role::AdminKeuangan, 'nama_tahap' => 'Pemeriksaan Keuangan'],
                    ['urutan' => 3, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan'],
                ],
            ],
            'surat' => [
                'nama' => 'Persetujuan Surat',
                'steps' => [
                    ['urutan' => 1, 'role_penyetuju' => Role::AdminUmum, 'nama_tahap' => 'Verifikasi Administrasi'],
                    ['urutan' => 2, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan'],
                ],
            ],
        ];

        foreach ($flows as $modul => $data) {
            $flow = ApprovalFlow::query()->updateOrCreate(
                ['modul' => $modul],
                ['nama' => $data['nama'], 'is_active' => true]
            );

            foreach ($data['steps'] as $step) {
                $flow->steps()->updateOrCreate(
                    ['urutan' => $step['urutan']],
                    [
                        'role_penyetuju' => $step['role_penyetuju']->value,
                        'nama_tahap' => $step['nama_tahap'],
                        'is_required' => true,
                    ]
                );
            }
        }
    }
}
