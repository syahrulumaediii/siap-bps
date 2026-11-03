<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\Dokumentasi;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StageThreeRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_dan_kolom_tahap_tiga_tersedia(): void
    {
        $this->assertTrue(Schema::hasTable('cuti'));
        $this->assertTrue(Schema::hasTable('agenda'));
        $this->assertTrue(Schema::hasTable('dokumentasi'));

        $this->assertTrue(Schema::hasColumns('cuti', [
            'user_id',
            'tanggal_mulai',
            'tanggal_selesai',
            'jenis_cuti',
            'keterangan',
            'created_by',
        ]));
        $this->assertTrue(Schema::hasColumns('agenda', [
            'user_id',
            'kegiatan_id',
            'jenis_kepentingan_id',
            'kecamatan_id',
            'tujuan_lain',
            'tanggal_mulai',
            'tanggal_selesai',
            'no_surat_tugas',
            'keterangan',
            'laporan',
            'created_by',
        ]));
        $this->assertTrue(Schema::hasColumns('dokumentasi', [
            'agenda_id',
            'nama_file',
            'path',
            'tipe_file',
            'ukuran',
        ]));

        $this->assertFalse(Schema::hasColumn('cuti', 'deleted_at'));
        $this->assertFalse(Schema::hasColumn('agenda', 'deleted_at'));
    }

    public function test_relasi_user_agenda_cuti_dan_dokumentasi_berjalan(): void
    {
        $tim = Tim::factory()->create();
        $admin = User::factory()->admin()->create();
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim->id,
        ]);
        $kegiatan = Kegiatan::factory()->create([
            'tim_id' => $tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $jenis = JenisKepentingan::factory()->create(['is_active' => true]);
        $kecamatan = Kecamatan::factory()->create(['nama' => 'Sumber']);

        $agenda = Agenda::factory()->create([
            'user_id' => $pegawai->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'created_by' => $admin->id,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
            'tujuan_lain' => 'Jakarta',
        ]);
        $cuti = Cuti::factory()->create([
            'user_id' => $pegawai->id,
            'created_by' => $admin->id,
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-24',
        ]);
        $dokumentasi = Dokumentasi::factory()->create([
            'agenda_id' => $agenda->id,
            'nama_file' => 'relasi.pdf',
        ]);

        $this->assertTrue($pegawai->agenda->contains($agenda));
        $this->assertTrue($pegawai->cuti->contains($cuti));
        $this->assertTrue($admin->agendaDibuat->contains($agenda));
        $this->assertTrue($kegiatan->agenda->contains($agenda));
        $this->assertTrue($jenis->agenda->contains($agenda));
        $this->assertTrue($kecamatan->agenda->contains($agenda));

        $this->assertTrue($agenda->user->is($pegawai));
        $this->assertTrue($agenda->kegiatan->is($kegiatan));
        $this->assertTrue($agenda->jenisKepentingan->is($jenis));
        $this->assertTrue($agenda->kecamatan->is($kecamatan));
        $this->assertTrue($agenda->createdBy->is($admin));
        $this->assertTrue($agenda->dokumentasi->contains($dokumentasi));
        $this->assertTrue($dokumentasi->agenda->is($agenda));

        $this->assertTrue($cuti->user->is($pegawai));
        $this->assertTrue($cuti->createdBy->is($admin));

        $this->assertSame(3, $agenda->durasiHari());
        $this->assertSame(3, $cuti->durasiHari());
        $this->assertSame('Sumber', $agenda->kecamatan->nama);
        $this->assertStringContainsString('Sumber - Jakarta', $agenda->tujuanLabel());
    }

    public function test_menghapus_agenda_menghapus_dokumentasi_melalui_cascade_database(): void
    {
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
        ]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $dokumentasi = Dokumentasi::factory()->create([
            'agenda_id' => $agenda->id,
            'nama_file' => 'cascade.pdf',
        ]);

        $this->assertDatabaseHas('dokumentasi', ['id' => $dokumentasi->id]);

        $agenda->delete();

        $this->assertDatabaseMissing('agenda', ['id' => $agenda->id]);
        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasi->id]);
    }

    public function test_data_master_yang_sudah_dipakai_agenda_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = Tim::factory()->create();
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim->id,
        ]);
        $kegiatan = Kegiatan::factory()->create([
            'tim_id' => $tim->id,
            'is_active' => true,
        ]);
        $jenis = JenisKepentingan::factory()->create(['is_active' => true]);
        $kecamatan = Kecamatan::factory()->create();
        Agenda::factory()->create([
            'user_id' => $pegawai->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
        ]);

        $this->actingAs($admin);

        $this->delete(route('admin.kegiatan.destroy', $kegiatan))
            ->assertRedirect(route('admin.kegiatan.index'))
            ->assertSessionHas('error');
        $this->assertNotSoftDeleted('kegiatan', ['id' => $kegiatan->id]);

        $this->delete(route('admin.kecamatan.destroy', $kecamatan))
            ->assertRedirect(route('admin.kecamatan.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kecamatan', ['id' => $kecamatan->id]);

        $this->delete(route('admin.jenis-kepentingan.destroy', $jenis))
            ->assertRedirect(route('admin.jenis-kepentingan.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('jenis_kepentingan', ['id' => $jenis->id]);

        $this->delete(route('admin.pegawai.destroy', $pegawai))
            ->assertRedirect(route('admin.pegawai.index'))
            ->assertSessionHas('error');
        $this->assertNotSoftDeleted('users', ['id' => $pegawai->id]);
    }
}
