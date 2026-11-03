<?php

namespace Tests\Feature\Rekap;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RekapFilterValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_tahun_di_luar_rentang_dan_bulan_tidak_valid_ditolak(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.rekap.kegiatan'))
            ->get(route('admin.rekap.kegiatan', ['tahun' => 2019]))
            ->assertRedirect(route('admin.rekap.kegiatan'))
            ->assertSessionHasErrors('tahun');

        $this->actingAs($admin)
            ->from(route('admin.rekap.kegiatan'))
            ->get(route('admin.rekap.kegiatan', ['tahun' => 2101]))
            ->assertRedirect(route('admin.rekap.kegiatan'))
            ->assertSessionHasErrors('tahun');

        foreach ([0, 13] as $bulan) {
            $this->actingAs($admin)
                ->from(route('admin.rekap.kegiatan'))
                ->get(route('admin.rekap.kegiatan', ['tahun' => 2026, 'bulan' => $bulan]))
                ->assertRedirect(route('admin.rekap.kegiatan'))
                ->assertSessionHasErrors('bulan');
        }
    }

    public function test_filter_tim_pegawai_kegiatan_dan_jenis_kepentingan_tidak_valid_ditolak(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.rekap.kegiatan'))
            ->get(route('admin.rekap.kegiatan', [
                'tahun' => 2026,
                'tim_id' => 999999,
                'pegawai_id' => 999999,
                'kegiatan_id' => 999999,
                'jenis_kepentingan_id' => 999999,
            ]))
            ->assertRedirect(route('admin.rekap.kegiatan'))
            ->assertSessionHasErrors(['tim_id', 'pegawai_id', 'kegiatan_id', 'jenis_kepentingan_id']);
    }

    public function test_filter_kosong_menggunakan_tahun_berjalan_dan_tidak_menyebabkan_error(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ([
            'admin.rekap.kegiatan',
            'admin.rekap.pegawai',
            'admin.rekap.periode',
            'admin.rekap.tujuan',
            'admin.rekap.jenis-kepentingan',
        ] as $route) {
            $response = $this->actingAs($admin)->get(route($route));

            $response
                ->assertOk()
                ->assertViewHas('filter', fn (array $filter): bool => $filter['tahun'] === 2026);
        }
    }

    public function test_filter_tidak_valid_tidak_menghasilkan_error_500(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.rekap.tujuan'))
            ->get(route('admin.rekap.tujuan', [
                'tahun' => 'bukan-angka',
                'bulan' => 99,
                'tim_id' => 'x',
            ]));

        $response->assertRedirect(route('admin.rekap.tujuan'));
        $this->assertNotSame(500, $response->getStatusCode());
        $response->assertSessionHasErrors(['tahun', 'bulan', 'tim_id']);
    }
}
