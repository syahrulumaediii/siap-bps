<?php

namespace Database\Seeders;

use App\Models\PengaturanLaporan;
use App\Services\TemplateLaporanService;
use Illuminate\Database\Seeder;

class PengaturanLaporanSeeder extends Seeder
{
    /**
     * Seed the single report setting and the two default Word templates.
     */
    public function run(): void
    {
        $pengaturan = PengaturanLaporan::query()->firstOrNew(['id' => 1]);
        $pengaturan->forceFill([
            'nama_penandatangan' => 'Eko Aprianto, SST, M.T.I.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Cirebon',
        ]);
        $pengaturan->save();

        app(TemplateLaporanService::class)->pastikanTemplateDefault();
    }
}
