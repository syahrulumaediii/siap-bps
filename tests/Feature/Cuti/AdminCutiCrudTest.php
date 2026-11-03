<?php

namespace Tests\Feature\Cuti;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCutiCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
    }

    public function test_admin_dapat_membuat_cuti_untuk_pegawai_dan_mengisi_created_by(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.cuti.store'), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => 'Cuti tahunan yang telah disetujui.',
        ]);

        $response
            ->assertRedirect(route('admin.cuti.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cuti', [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $cuti = Cuti::query()->firstOrFail();

        $this->assertSame(3, $cuti->durasiHari());
    }

    public function test_admin_dapat_mengubah_cuti(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.cuti.update', $cuti), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-23',
            'tanggal_selesai' => '2026-10-25',
            'jenis_cuti' => 'Cuti Alasan Penting',
            'keterangan' => 'Diperbarui.',
        ]);

        $response
            ->assertRedirect(route('admin.cuti.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cuti', [
            'id' => $cuti->id,
            'tanggal_mulai' => '2026-10-23',
            'tanggal_selesai' => '2026-10-25',
            'jenis_cuti' => 'Cuti Alasan Penting',
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_dapat_menghapus_cuti(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.cuti.destroy', $cuti));

        $response
            ->assertRedirect(route('admin.cuti.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('cuti', ['id' => $cuti->id]);
    }

    public function test_cuti_dengan_tanggal_selesai_sebelum_tanggal_mulai_ditolak(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.cuti.store'), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-24',
            'tanggal_selesai' => '2026-10-22',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);

        $response->assertSessionHasErrors('tanggal_selesai');

        $this->assertDatabaseCount('cuti', 0);
    }

    public function test_admin_tidak_dapat_membuat_cuti_yang_bentrok_dengan_agenda_pegawai(): void
    {
        $kegiatan = $this->buatKegiatan('Rapat Koordinasi Tahunan');

        Agenda::factory()->create([
            'user_id' => $this->pegawai->id,
            'kegiatan_id' => $kegiatan->id,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.cuti.store'), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-11',
            'tanggal_selesai' => '2026-10-13',
            'jenis_cuti' => 'Cuti Sakit',
        ]);

        $response->assertSessionHasErrors('tanggal_mulai');

        $pesan = (string) session('errors')->first('tanggal_mulai');
        $this->assertStringContainsString('kegiatan', $pesan);
        $this->assertStringContainsString('Rapat Koordinasi Tahunan', $pesan);

        $this->assertDatabaseCount('cuti', 0);
    }

    public function test_cuti_tidak_dapat_bentrok_dengan_cuti_lain_milik_pegawai_yang_sama(): void
    {
        Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.cuti.store'), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-21',
            'tanggal_selesai' => '2026-10-23',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);

        $response->assertSessionHasErrors('tanggal_mulai');

        $pesan = (string) session('errors')->first('tanggal_mulai');
        $this->assertStringContainsString('cuti', $pesan);
        $this->assertDatabaseCount('cuti', 1);
    }

    public function test_cuti_yang_sedang_diedit_tidak_dianggap_bentrok_dengan_dirinya_sendiri(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.cuti.update', $cuti), [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Alasan Penting',
            'keterangan' => 'Tetap pada rentang yang sama.',
        ]);

        $response
            ->assertRedirect(route('admin.cuti.index'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cuti', [
            'id' => $cuti->id,
            'jenis_cuti' => 'Cuti Alasan Penting',
        ]);
    }

    public function test_daftar_cuti_dapat_dicari_dan_disaring_berdasarkan_jenis_bulan_dan_tahun(): void
    {
        $pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Pegawai Cuti Kedua',
            'nip' => '199001012020011002',
        ]);

        $cutiUtama = Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $cutiLain = Cuti::factory()->create([
            'user_id' => $pegawaiLain->id,
            'tanggal_mulai' => '2025-11-10',
            'tanggal_selesai' => '2025-11-11',
            'jenis_cuti' => 'Cuti Sakit',
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->admin);

        $this->assertCutiFilterHanyaBerisi(
            route('admin.cuti.index', ['cari' => 'Pegawai Cuti Kedua']),
            $cutiLain
        );

        $this->assertCutiFilterHanyaBerisi(
            route('admin.cuti.index', ['jenis_cuti' => 'Cuti Tahunan']),
            $cutiUtama
        );

        $this->assertCutiFilterHanyaBerisi(
            route('admin.cuti.index', ['bulan' => 10, 'tahun' => 2026]),
            $cutiUtama
        );
    }

    public function test_durasi_cuti_dihitung_inklusif_pada_daftar(): void
    {
        Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.cuti.index'));

        $response
            ->assertOk()
            ->assertSee('3 hari');
    }

    private function buatKegiatan(string $nama): Kegiatan
    {
        $tim = Tim::factory()->create();

        return Kegiatan::factory()->create([
            'nama' => $nama,
            'tim_id' => $tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
    }

    private function assertCutiFilterHanyaBerisi(string $url, Cuti $cuti): void
    {
        $response = $this->get($url);

        $response->assertOk();

        $this->assertSame(
            [$cuti->id],
            $response->viewData('cuti')->getCollection()->pluck('id')->all()
        );
    }
}
