<?php

namespace Tests\Feature;

use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'kode' => 'ipds',
            'nama' => 'Tim IPDS',
            'warna' => '#2563EB',
            'keterangan' => 'Tim Integrasi Pengolahan Data Statistik.',
        ], $overrides);
    }

    public function test_admin_dapat_menambah_tim(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.tim.store'), $this->payload());

        $response
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('success', 'Data tim berhasil ditambahkan.');

        $this->assertDatabaseHas('tim', [
            'kode' => 'ipds',
            'nama' => 'Tim IPDS',
            'warna' => '#2563EB',
        ]);
    }

    public function test_kode_tim_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        Tim::factory()->create(['kode' => 'ipds']);

        $this->actingAs($admin)
            ->from(route('admin.tim.create'))
            ->post(route('admin.tim.store'), $this->payload(['nama' => 'Tim Lain']))
            ->assertSessionHasErrors('kode');

        $this->assertSame(1, Tim::query()->where('kode', 'ipds')->count());
    }

    public function test_format_warna_selain_hexadecimal_ditolak(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.tim.create'))
            ->post(route('admin.tim.store'), $this->payload(['warna' => 'biru']))
            ->assertSessionHasErrors('warna');

        $this->assertDatabaseCount('tim', 0);
    }

    public function test_admin_dapat_mengubah_tim(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create([
            'kode' => 'ipds',
            'nama' => 'Tim IPDS',
            'warna' => '#2563EB',
        ]);

        $response = $this->actingAs($admin)->put(
            route('admin.tim.update', $tim),
            $this->payload(['nama' => 'Tim IPDS Baru', 'warna' => '#1D4ED8'])
        );

        $response
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('success', 'Data tim berhasil diperbarui.');

        $this->assertDatabaseHas('tim', [
            'id' => $tim->id,
            'nama' => 'Tim IPDS Baru',
            'warna' => '#1D4ED8',
        ]);
    }

    public function test_tim_yang_memiliki_pegawai_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        User::factory()->create(['tim_id' => $tim->id]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.tim.destroy', $tim));

        $response
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('error', 'Tim tidak dapat dihapus karena masih digunakan oleh pegawai atau kegiatan.');

        $this->assertDatabaseHas('tim', ['id' => $tim->id]);
    }

    public function test_tim_yang_memiliki_kegiatan_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        Kegiatan::factory()->create(['tim_id' => $tim->id]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.tim.destroy', $tim));

        $response
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('error', 'Tim tidak dapat dihapus karena masih digunakan oleh pegawai atau kegiatan.');

        $this->assertDatabaseHas('tim', ['id' => $tim->id]);
    }

    public function test_tim_tanpa_relasi_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.tim.destroy', $tim))
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('success', 'Data tim berhasil dihapus.');

        $this->assertDatabaseMissing('tim', ['id' => $tim->id]);
    }

    public function test_admin_dapat_menunjuk_kepala_tim(): void
    {
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.tim.store'), $this->payload([
                'kode' => 'ipds-lead',
                'kepala_tim_id' => $pegawai->id,
            ]));

        $response
            ->assertRedirect(route('admin.tim.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tim', [
            'kode' => 'ipds-lead',
            'kepala_tim_id' => $pegawai->id,
        ]);

        $this->assertTrue($pegawai->fresh()->isKepalaTim());
    }
}
