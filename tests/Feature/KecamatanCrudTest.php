<?php

namespace Tests\Feature;

use App\Models\Kecamatan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KecamatanCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_kecamatan_dan_kode_010_tetap_sebagai_string(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.kecamatan.store'), [
            'kode' => '010',
            'nama' => 'WALED',
        ]);

        $response
            ->assertRedirect(route('admin.kecamatan.index'))
            ->assertSessionHas('success', 'Data kecamatan berhasil ditambahkan.');

        $this->assertDatabaseHas('kecamatan', [
            'kode' => '010',
            'nama' => 'WALED',
        ]);

        $kecamatan = Kecamatan::query()->where('kode', '010')->firstOrFail();
        $this->assertSame('010', $kecamatan->kode);

        $this->actingAs($admin)
            ->get(route('admin.kecamatan.index'))
            ->assertOk()
            ->assertSee('010');
    }

    public function test_kode_kecamatan_harus_tepat_tiga_digit_angka(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['01', '0010', 'ABC'] as $kode) {
            $this->actingAs($admin)
                ->from(route('admin.kecamatan.create'))
                ->post(route('admin.kecamatan.store'), ['kode' => $kode, 'nama' => 'NAMA '.$kode])
                ->assertSessionHasErrors('kode');
        }

        $this->assertDatabaseCount('kecamatan', 0);
    }

    public function test_kode_atau_nama_kecamatan_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        Kecamatan::factory()->create(['kode' => '010', 'nama' => 'WALED']);

        $this->actingAs($admin)
            ->from(route('admin.kecamatan.create'))
            ->post(route('admin.kecamatan.store'), ['kode' => '010', 'nama' => 'NAMA BARU'])
            ->assertSessionHasErrors(['kode' => 'Kode kecamatan sudah digunakan.']);

        $this->actingAs($admin)
            ->from(route('admin.kecamatan.create'))
            ->post(route('admin.kecamatan.store'), ['kode' => '011', 'nama' => 'WALED'])
            ->assertSessionHasErrors(['nama' => 'Nama kecamatan sudah digunakan.']);

        $this->assertDatabaseCount('kecamatan', 1);
    }

    public function test_data_kecamatan_diurutkan_berdasarkan_kode(): void
    {
        $admin = User::factory()->admin()->create();
        Kecamatan::factory()->create(['kode' => '231', 'nama' => 'KALIWEDI']);
        Kecamatan::factory()->create(['kode' => '010', 'nama' => 'WALED']);
        Kecamatan::factory()->create(['kode' => '100', 'nama' => 'BEBER']);

        $response = $this->actingAs($admin)->get(route('admin.kecamatan.index'));

        $response->assertSeeInOrder(['010', '100', '231']);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_kecamatan_yang_belum_dipakai(): void
    {
        $admin = User::factory()->admin()->create();
        $kecamatan = Kecamatan::factory()->create(['kode' => '010', 'nama' => 'WALED']);

        $this->actingAs($admin)
            ->put(route('admin.kecamatan.update', $kecamatan), ['kode' => '010', 'nama' => 'WALED BARU'])
            ->assertSessionHas('success', 'Data kecamatan berhasil diperbarui.');

        $this->assertDatabaseHas('kecamatan', ['id' => $kecamatan->id, 'nama' => 'WALED BARU']);

        $this->actingAs($admin)
            ->delete(route('admin.kecamatan.destroy', $kecamatan))
            ->assertSessionHas('success', 'Data kecamatan berhasil dihapus.');

        $this->assertDatabaseMissing('kecamatan', ['id' => $kecamatan->id]);
    }

    public function test_admin_dapat_menyimpan_dan_mengubah_nilai_standar_transport(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.kecamatan.store'), [
            'kode' => '010',
            'nama' => 'WALED',
            'nilai_transport' => '170.000',
        ])->assertRedirect(route('admin.kecamatan.index'));

        $this->assertDatabaseHas('kecamatan', [
            'kode' => '010',
            'nama' => 'WALED',
            'nilai_transport' => 170000,
        ]);

        $kecamatan = Kecamatan::where('kode', '010')->first();
        $this->assertSame('Rp 170.000', $kecamatan->nilaiTransportFormatted());

        $this->actingAs($admin)->put(route('admin.kecamatan.update', $kecamatan), [
            'kode' => '010',
            'nama' => 'WALED UPDATED',
            'nilai_transport' => '175000',
        ])->assertRedirect(route('admin.kecamatan.index'));

        $this->assertDatabaseHas('kecamatan', [
            'kode' => '010',
            'nama' => 'WALED UPDATED',
            'nilai_transport' => 175000,
        ]);
    }
}
