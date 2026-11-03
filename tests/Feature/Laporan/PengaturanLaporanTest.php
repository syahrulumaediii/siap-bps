<?php

namespace Tests\Feature\Laporan;

use App\Models\PengaturanLaporan;
use App\Models\User;
use App\Services\LaporanWordService;
use Database\Seeders\PengaturanLaporanSeeder;
use Illuminate\Support\Facades\Storage;

class PengaturanLaporanTest extends LaporanTestCase
{
    public function test_admin_dapat_membuka_halaman_pengaturan_laporan(): void
    {
        $admin = User::factory()->admin()->create();
        $this->buatPengaturanLaporan([
            'nama_penandatangan' => 'Eko Aprianto, SST, M.T.I.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Cirebon',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengaturan-laporan.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Laporan')
            ->assertSee('Nama Penanda Tangan')
            ->assertSee('Jabatan Penanda Tangan')
            ->assertSee('Tempat Cetak')
            ->assertSee('Simpan Pengaturan')
            ->assertSee('Pengaturan ini digunakan pada seluruh laporan Word yang dibuat dari aplikasi.')
            ->assertSee('Eko Aprianto, SST, M.T.I.')
            ->assertSee('Kepala BPS Kabupaten Cirebon');
    }

    public function test_pegawai_mendapat_403_pada_pengaturan_laporan(): void
    {
        $pegawai = $this->buatPegawai('Pegawai Pengaturan');

        $this->actingAs($pegawai)
            ->get(route('admin.pengaturan-laporan.edit'))
            ->assertForbidden();

        $this->actingAs($pegawai)
            ->put(route('admin.pengaturan-laporan.update'), [
                'nama_penandatangan' => 'Tidak Boleh',
                'jabatan_penandatangan' => 'Tidak Boleh',
            ])
            ->assertForbidden();
    }

    public function test_admin_dapat_memperbarui_nama_jabatan_dan_tempat_penanda_tangan(): void
    {
        $admin = User::factory()->admin()->create();
        $this->buatPengaturanLaporan();

        $response = $this->actingAs($admin)->put(route('admin.pengaturan-laporan.update'), [
            'nama_penandatangan' => 'Nama Baru, S.ST.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Sumber',
        ]);

        $response
            ->assertRedirect(route('admin.pengaturan-laporan.edit'))
            ->assertSessionHas('success', 'Pengaturan laporan berhasil diperbarui.');

        $this->assertDatabaseCount('pengaturan_laporan', 1);
        $this->assertDatabaseHas('pengaturan_laporan', [
            'nama_penandatangan' => 'Nama Baru, S.ST.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Sumber',
        ]);
    }

    public function test_nama_dan_jabatan_penanda_tangan_wajib_diisi(): void
    {
        $admin = User::factory()->admin()->create();
        $pengaturan = $this->buatPengaturanLaporan();

        $this->actingAs($admin)
            ->from(route('admin.pengaturan-laporan.edit'))
            ->put(route('admin.pengaturan-laporan.update'), [
                'nama_penandatangan' => '',
                'jabatan_penandatangan' => '',
                'tempat_cetak' => '',
            ])
            ->assertRedirect(route('admin.pengaturan-laporan.edit'))
            ->assertSessionHasErrors(['nama_penandatangan', 'jabatan_penandatangan']);

        $this->assertSame($pengaturan->nama_penandatangan, $pengaturan->fresh()->nama_penandatangan);
    }

    public function test_seeder_membuat_satu_pengaturan_awal_dan_dua_template_default(): void
    {
        $this->seed(PengaturanLaporanSeeder::class);

        $this->assertDatabaseCount('pengaturan_laporan', 1);
        $this->assertDatabaseHas('pengaturan_laporan', [
            'nama_penandatangan' => 'Eko Aprianto, SST, M.T.I.',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Cirebon',
        ]);

        $this->assertFileExists(Storage::disk('templates')->path('laporan_kegiatan.docx'));
        $this->assertFileExists(Storage::disk('templates')->path('laporan_translok.docx'));
        $this->assertGreaterThan(0, Storage::disk('templates')->size('laporan_kegiatan.docx'));
        $this->assertGreaterThan(0, Storage::disk('templates')->size('laporan_translok.docx'));
    }

    public function test_service_memakai_fallback_aman_jika_pengaturan_belum_ada(): void
    {
        $pengaturan = app(LaporanWordService::class)->getPengaturanLaporan();

        $this->assertInstanceOf(PengaturanLaporan::class, $pengaturan);
        $this->assertSame('-', $pengaturan->nama_penandatangan);
        $this->assertSame('-', $pengaturan->jabatan_penandatangan);
        $this->assertSame('Cirebon', $pengaturan->tempat_cetak);
        $this->assertFalse($pengaturan->exists);
    }
}
