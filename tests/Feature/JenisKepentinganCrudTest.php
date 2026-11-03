<?php

namespace Tests\Feature;

use App\Models\JenisKepentingan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JenisKepentinganCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_menambah_jenis_kepentingan(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.jenis-kepentingan.store'), [
            'nama' => 'Dalam Kota',
            'is_active' => '1',
        ]);

        $response
            ->assertRedirect(route('admin.jenis-kepentingan.index'))
            ->assertSessionHas('success', 'Data jenis kepentingan berhasil ditambahkan.');

        $this->assertDatabaseHas('jenis_kepentingan', [
            'nama' => 'Dalam Kota',
            'is_active' => true,
        ]);
    }

    public function test_nama_jenis_kepentingan_duplikat_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        JenisKepentingan::factory()->create(['nama' => 'Dalam Kota']);

        $this->actingAs($admin)
            ->from(route('admin.jenis-kepentingan.create'))
            ->post(route('admin.jenis-kepentingan.store'), ['nama' => 'Dalam Kota', 'is_active' => '1'])
            ->assertSessionHasErrors(['nama' => 'Nama jenis kepentingan sudah digunakan.']);

        $this->assertDatabaseCount('jenis_kepentingan', 1);
    }

    public function test_admin_dapat_mengubah_status_aktif_jenis_kepentingan(): void
    {
        $admin = User::factory()->admin()->create();
        $jenis = JenisKepentingan::factory()->create(['is_active' => true]);

        $this->actingAs($admin)
            ->patch(route('admin.jenis-kepentingan.toggle-status', $jenis))
            ->assertRedirect(route('admin.jenis-kepentingan.index'));

        $this->assertFalse($jenis->refresh()->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.jenis-kepentingan.toggle-status', $jenis));

        $this->assertTrue($jenis->refresh()->is_active);
    }

    public function test_admin_dapat_mengubah_dan_menghapus_jenis_kepentingan(): void
    {
        $admin = User::factory()->admin()->create();
        $jenis = JenisKepentingan::factory()->create(['nama' => 'Dalam Kota']);

        $this->actingAs($admin)
            ->put(route('admin.jenis-kepentingan.update', $jenis), ['nama' => 'Luar Kota', 'is_active' => '0'])
            ->assertSessionHas('success', 'Data jenis kepentingan berhasil diperbarui.');

        $this->assertDatabaseHas('jenis_kepentingan', [
            'id' => $jenis->id,
            'nama' => 'Luar Kota',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.jenis-kepentingan.destroy', $jenis))
            ->assertSessionHas('success', 'Data jenis kepentingan berhasil dihapus.');

        $this->assertDatabaseMissing('jenis_kepentingan', ['id' => $jenis->id]);
    }
}
