<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_menghasilkan_jumlah_data_master_yang_sesuai(): void
    {
        $this->seed();

        $this->assertSame(5, Tim::query()->count());
        $this->assertSame(41, Kecamatan::query()->count());
        $this->assertSame(4, JenisKepentingan::query()->count());
        $this->assertSame(49, User::query()->where('role', Role::Pegawai->value)->count());
        $this->assertSame(1, User::query()->where('role', Role::Admin->value)->count());
        $this->assertSame(70, Kegiatan::withTrashed()->count());
        $this->assertSame(51, User::withTrashed()->count());

        $this->assertDatabaseHas('users', [
            'nip' => '000000000000000001',
            'name' => 'Administrator SIAP-BPS',
            'role' => 'admin',
        ]);
    }

    public function test_password_seluruh_pegawai_hasil_seeder_menggunakan_password_default(): void
    {
        $this->seed();

        User::query()
            ->where('role', Role::Pegawai->value)
            ->each(function (User $pegawai): void {
                $this->assertNotSame('password', $pegawai->password);
                $this->assertTrue(Hash::check('password', $pegawai->password));
            });
    }

    public function test_data_kecamatan_dan_kegiatan_hasil_seeder_valid(): void
    {
        $this->seed();

        $kecamatan = Kecamatan::query()->where('kode', '010')->firstOrFail();
        $this->assertSame('010', $kecamatan->kode);
        $this->assertSame('WALED', $kecamatan->nama);

        $this->assertSame(70, Kegiatan::query()->where('tahun', 2026)->count());

        $kegiatanTanpaKetua = Kegiatan::query()
            ->whereIn('nama', ['Kegiatan di KPPN', 'Kegiatan di DJPB'])
            ->get();

        $this->assertCount(2, $kegiatanTanpaKetua);
        $this->assertTrue($kegiatanTanpaKetua->every(fn (Kegiatan $kegiatan): bool => $kegiatan->ketua_tim_id === null));

        $kegiatanDenganKetua = Kegiatan::query()
            ->where('nama', 'Pengolahan SSN September 2026 dan Seruti TW III 2026')
            ->firstOrFail();

        $this->assertNotNull($kegiatanDenganKetua->ketua_tim_id);
        $this->assertSame('Tim IPDS', $kegiatanDenganKetua->tim->nama);

        $kegiatanNeraca = Kegiatan::query()
            ->where('nama', 'SKLNP Triwulanan')
            ->firstOrFail();
        $this->assertSame('Tim Neraca', $kegiatanNeraca->tim->nama);
        $this->assertNotNull($kegiatanNeraca->ketua_tim_id);
    }

    public function test_dashboard_admin_menampilkan_statistik_master_data_hasil_seeder(): void
    {
        $this->seed();

        $admin = User::query()->where('role', Role::Admin->value)->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response
            ->assertOk()
            ->assertViewHas('employeeCount', 49)
            ->assertViewHas('teamCount', 5)
            ->assertViewHas('kecamatanCount', 41)
            ->assertViewHas('activeKegiatanCount', 70)
            ->assertViewHas('activeJenisKepentinganCount', 4)
            ->assertSee('Pegawai terbaru')
            ->assertSee('Kegiatan terbaru');
    }
}
