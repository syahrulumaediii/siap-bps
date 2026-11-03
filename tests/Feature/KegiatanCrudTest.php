<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KegiatanCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(Tim $tim, User $ketua, array $overrides = []): array
    {
        return array_merge([
            'kode' => 'KSA-P',
            'nama' => 'Survei Kerangka Sampel Area Padi',
            'tim_id' => $tim->id,
            'ketua_tim_id' => $ketua->id,
            'tahun' => '2026',
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'jadwal_teks' => '25 - 30 setiap bulan',
            'warna' => '#2563EB',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_dapat_menambah_kegiatan(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $ketua = User::factory()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.kegiatan.store'), $this->payload($tim, $ketua));

        $response
            ->assertRedirect(route('admin.kegiatan.index'))
            ->assertSessionHas('success', 'Data kegiatan berhasil ditambahkan.');

        $this->assertDatabaseHas('kegiatan', [
            'kode' => 'KSA-P',
            'nama' => 'Survei Kerangka Sampel Area Padi',
            'tim_id' => $tim->id,
            'ketua_tim_id' => $ketua->id,
            'tahun' => 2026,
            'warna' => '#2563EB',
        ]);
    }

    public function test_kegiatan_wajib_memiliki_tim(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $ketua = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.kegiatan.create'))
            ->post(route('admin.kegiatan.store'), $this->payload($tim, $ketua, ['tim_id' => '']))
            ->assertSessionHasErrors('tim_id');

        $this->assertDatabaseCount('kegiatan', 0);
    }

    public function test_periode_selesai_sebelum_periode_mulai_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $ketua = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.kegiatan.create'))
            ->post(route('admin.kegiatan.store'), $this->payload($tim, $ketua, [
                'periode_mulai' => '2026-10-20',
                'periode_selesai' => '2026-10-01',
            ]))
            ->assertSessionHasErrors([
                'periode_selesai' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            ]);

        $this->assertDatabaseCount('kegiatan', 0);
    }

    public function test_ketua_tim_harus_merujuk_ke_pegawai_yang_tersedia(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $ketua = User::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.kegiatan.create'))
            ->post(route('admin.kegiatan.store'), $this->payload($tim, $ketua, ['ketua_tim_id' => 999999]))
            ->assertSessionHasErrors('ketua_tim_id');

        $pegawaiNonaktif = User::factory()->inactive()->create();

        $this->actingAs($admin)
            ->from(route('admin.kegiatan.create'))
            ->post(route('admin.kegiatan.store'), $this->payload($tim, $pegawaiNonaktif))
            ->assertSessionHasErrors('ketua_tim_id');

        $this->assertDatabaseCount('kegiatan', 0);
    }

    public function test_admin_dapat_mengubah_kegiatan(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $ketua = User::factory()->create();
        $kegiatan = Kegiatan::factory()->create([
            'tim_id' => $tim->id,
            'ketua_tim_id' => null,
            'nama' => 'Nama Lama',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.kegiatan.update', $kegiatan),
            $this->payload($tim, $ketua, ['nama' => 'Nama Baru'])
        );

        $response
            ->assertRedirect(route('admin.kegiatan.index'))
            ->assertSessionHas('success', 'Data kegiatan berhasil diperbarui.');

        $this->assertDatabaseHas('kegiatan', [
            'id' => $kegiatan->id,
            'nama' => 'Nama Baru',
            'ketua_tim_id' => $ketua->id,
        ]);
    }

    public function test_soft_delete_kegiatan_bekerja(): void
    {
        $admin = User::factory()->admin()->create();
        $kegiatan = Kegiatan::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.kegiatan.destroy', $kegiatan));

        $response
            ->assertRedirect(route('admin.kegiatan.index'))
            ->assertSessionHas('success', 'Data kegiatan berhasil dihapus.');

        $this->assertSoftDeleted('kegiatan', ['id' => $kegiatan->id]);
    }

    public function test_kegiatan_dapat_dinonaktifkan(): void
    {
        $admin = User::factory()->admin()->create();
        $kegiatan = Kegiatan::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.kegiatan.toggle-status', $kegiatan))
            ->assertRedirect(route('admin.kegiatan.index'));

        $this->assertFalse($kegiatan->refresh()->is_active);
    }

    public function test_pencarian_dan_filter_kegiatan_bekerja(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create(['nama' => 'Tim IPDS']);
        $otherTim = Tim::factory()->create(['nama' => 'Tim Sosial']);

        Kegiatan::factory()->create([
            'nama' => 'Kegiatan Pencarian Unik',
            'tim_id' => $tim->id,
            'tahun' => 2026,
            'is_active' => true,
        ]);
        Kegiatan::factory()->create([
            'nama' => 'Kegiatan Lain',
            'tim_id' => $otherTim->id,
            'tahun' => 2025,
            'is_active' => false,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.kegiatan.index', [
            'cari' => 'Pencarian Unik',
            'tim' => $tim->id,
            'tahun' => 2026,
            'status' => 'aktif',
        ]));

        $response
            ->assertOk()
            ->assertSee('Kegiatan Pencarian Unik')
            ->assertDontSee('Kegiatan Lain');
    }
}
