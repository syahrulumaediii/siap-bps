<?php

namespace Tests\Feature\Agenda;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private User $admin;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tim = Tim::factory()->create(['nama' => 'Tim Statistik Produksi']);
        $this->admin = User::factory()->admin()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
            'name' => 'Ahmad Pegawai',
        ]);
        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
            'name' => 'Budi Pegawai Lain',
        ]);
        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Pendataan Sakernas November',
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create([
            'nama' => 'Perjalanan Dinas',
            'is_active' => true,
        ]);
        $this->kecamatan = Kecamatan::factory()->create([
            'kode' => '010',
            'nama' => 'Sumber',
        ]);
    }

    public function test_pegawai_dapat_membuka_daftar_agenda_miliknya(): void
    {
        $milikSendiri = $this->buatAgenda($this->pegawai, [
            'no_surat_tugas' => 'ST/MILIK-SENDIRI/2026',
        ]);
        $milikLain = $this->buatAgenda($this->pegawaiLain, [
            'tanggal_mulai' => '2026-11-10',
            'tanggal_selesai' => '2026-11-11',
            'no_surat_tugas' => 'ST/MILIK-LAIN/2026',
        ]);

        $response = $this->actingAs($this->pegawai)->get(route('agenda.index'));

        $response
            ->assertOk()
            ->assertSee('Agenda Saya')
            ->assertSee($milikSendiri->kegiatan->nama);

        $this->assertSame(
            [$milikSendiri->id],
            $response->viewData('agenda')->getCollection()->pluck('id')->all()
        );
        $this->assertNotContains(
            $milikLain->id,
            $response->viewData('agenda')->getCollection()->pluck('id')->all()
        );
    }

    public function test_pegawai_dapat_membuat_agenda_untuk_dirinya_sendiri(): void
    {
        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda()
        );

        $agenda = Agenda::query()->firstOrFail();

        $response
            ->assertRedirect(route('agenda.show', $agenda))
            ->assertSessionHas('success')
            ->assertSessionMissing('warning');

        $this->assertDatabaseHas('agenda', [
            'id' => $agenda->id,
            'user_id' => $this->pegawai->id,
            'created_by' => $this->pegawai->id,
            'kegiatan_id' => $this->kegiatan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
        ]);
    }

    public function test_agenda_di_luar_periode_kegiatan_tetap_disimpan_dengan_flash_warning(): void
    {
        $kegiatan = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Dengan Periode Pendek',
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-10-10',
            'periode_selesai' => '2026-10-15',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda([
                'kegiatan_id' => $kegiatan->id,
                'tanggal_mulai' => '2026-10-01',
                'tanggal_selesai' => '2026-10-02',
            ])
        );

        $agenda = Agenda::query()->firstOrFail();

        $response
            ->assertRedirect(route('agenda.show', $agenda))
            ->assertSessionHas(
                'warning',
                'Agenda berhasil disimpan, tetapi tanggal pelaksanaan berada di luar periode kegiatan yang dipilih.'
            );

        $this->assertDatabaseHas('agenda', [
            'id' => $agenda->id,
            'kegiatan_id' => $kegiatan->id,
            'tanggal_mulai' => '2026-10-01',
            'tanggal_selesai' => '2026-10-02',
        ]);

        $this->withSession([
            'warning' => 'Agenda berhasil disimpan, tetapi tanggal pelaksanaan berada di luar periode kegiatan yang dipilih.',
        ])
            ->actingAs($this->pegawai)
            ->get(route('agenda.show', $agenda))
            ->assertOk()
            ->assertSee('Perhatian')
            ->assertSee('Agenda berhasil disimpan, tetapi tanggal pelaksanaan berada di luar periode kegiatan yang dipilih.');
    }

    public function test_user_id_dari_browser_tidak_dapat_membuat_agenda_atas_nama_pegawai_lain(): void
    {
        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda(['user_id' => $this->pegawaiLain->id])
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('agenda', [
            'user_id' => $this->pegawai->id,
            'created_by' => $this->pegawai->id,
        ]);
        $this->assertDatabaseMissing('agenda', [
            'user_id' => $this->pegawaiLain->id,
        ]);
    }

    public function test_pegawai_dapat_membuka_detail_agenda_miliknya(): void
    {
        $agenda = $this->buatAgenda($this->pegawai, [
            'no_surat_tugas' => 'ST/DETAIL/2026',
            'laporan' => 'Laporan lengkap kegiatan.',
        ]);

        $response = $this->actingAs($this->pegawai)->get(route('agenda.show', $agenda));

        $response
            ->assertOk()
            ->assertSee('Detail Agenda')
            ->assertSee($this->kegiatan->nama)
            ->assertSee('ST/DETAIL/2026')
            ->assertSee('Laporan lengkap kegiatan.');
    }

    public function test_pegawai_dapat_membuka_form_tambah_dan_ubah_agenda(): void
    {
        $agenda = $this->buatAgenda($this->pegawai);

        $this->actingAs($this->pegawai);

        $this->get(route('agenda.create'))
            ->assertOk()
            ->assertSee('Tambah Agenda')
            ->assertSee('Kegiatan dan Pelaksanaan')
            ->assertSee('Jenis Kepentingan');

        $this->get(route('agenda.edit', $agenda))
            ->assertOk()
            ->assertSee('Ubah Agenda')
            ->assertSee('Dokumentasi Agenda');
    }

    public function test_pegawai_mendapat_403_saat_membuka_detail_agenda_pegawai_lain(): void
    {
        $agendaLain = $this->buatAgenda($this->pegawaiLain);

        $this->actingAs($this->pegawai)
            ->get(route('agenda.show', $agendaLain))
            ->assertForbidden();
    }

    public function test_pegawai_tidak_dapat_mengubah_atau_menghapus_agenda_pegawai_lain(): void
    {
        $agendaLain = $this->buatAgenda($this->pegawaiLain);

        $this->actingAs($this->pegawai);

        $this->get(route('agenda.edit', $agendaLain))->assertForbidden();
        $this->put(route('agenda.update', $agendaLain), $this->payloadAgenda())->assertForbidden();
        $this->delete(route('agenda.destroy', $agendaLain))->assertForbidden();

        $this->assertDatabaseHas('agenda', ['id' => $agendaLain->id]);
    }

    public function test_pegawai_dapat_mengubah_agenda_miliknya_sendiri_tanpa_dianggap_bentrok(): void
    {
        $agenda = $this->buatAgenda($this->pegawai, [
            'no_surat_tugas' => 'ST/AWAL/2026',
        ]);

        $response = $this->actingAs($this->pegawai)->put(
            route('agenda.update', $agenda),
            $this->payloadAgenda([
                'user_id' => $this->pegawaiLain->id,
                'no_surat_tugas' => 'ST/DIUBAH/2026',
                'keterangan' => 'Agenda telah diperbarui.',
            ])
        );

        $response
            ->assertRedirect(route('agenda.show', $agenda))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('agenda', [
            'id' => $agenda->id,
            'user_id' => $this->pegawai->id,
            'no_surat_tugas' => 'ST/DIUBAH/2026',
            'keterangan' => 'Agenda telah diperbarui.',
        ]);
    }

    public function test_pegawai_dapat_menghapus_agenda_miliknya_sendiri(): void
    {
        $agenda = $this->buatAgenda($this->pegawai);

        $response = $this->actingAs($this->pegawai)
            ->delete(route('agenda.destroy', $agenda));

        $response
            ->assertRedirect(route('agenda.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('agenda', ['id' => $agenda->id]);
    }

    public function test_agenda_dengan_tanggal_selesai_sebelum_tanggal_mulai_ditolak(): void
    {
        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda([
                'tanggal_mulai' => '2026-10-12',
                'tanggal_selesai' => '2026-10-10',
            ])
        );

        $response->assertSessionHasErrors('tanggal_selesai');
        $this->assertDatabaseCount('agenda', 0);
    }

    public function test_agenda_tanpa_kecamatan_dan_tujuan_lain_ditolak(): void
    {
        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda([
                'kecamatan_id' => null,
                'tujuan_lain' => null,
            ])
        );

        $response->assertSessionHasErrors('kecamatan_id');
        $this->assertDatabaseCount('agenda', 0);
    }

    public function test_agenda_dengan_kegiatan_nonaktif_ditolak(): void
    {
        $kegiatanNonaktif = Kegiatan::factory()->create([
            'tim_id' => $this->tim->id,
            'is_active' => false,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
        ]);

        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda(['kegiatan_id' => $kegiatanNonaktif->id])
        );

        $response->assertSessionHasErrors('kegiatan_id');
        $this->assertDatabaseCount('agenda', 0);
    }

    public function test_agenda_dengan_jenis_kepentingan_nonaktif_ditolak(): void
    {
        $jenisNonaktif = JenisKepentingan::factory()->create(['is_active' => false]);

        $response = $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda(['jenis_kepentingan_id' => $jenisNonaktif->id])
        );

        $response->assertSessionHasErrors('jenis_kepentingan_id');
        $this->assertDatabaseCount('agenda', 0);
    }

    public function test_pegawai_dapat_mencari_dan_menyaring_agenda_miliknya(): void
    {
        $agendaBelum = $this->buatAgenda($this->pegawai, [
            'no_surat_tugas' => 'ST/CARI-UNIK/2026',
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
            'laporan' => null,
        ]);
        $agendaSudah = $this->buatAgenda($this->pegawai, [
            'no_surat_tugas' => 'ST/LAIN/2025',
            'tanggal_mulai' => '2025-11-10',
            'tanggal_selesai' => '2025-11-11',
            'laporan' => 'Laporan sudah diisi.',
        ]);
        $kegiatanLain = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Lain Untuk Filter',
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $agendaKegiatanLain = $this->buatAgenda($this->pegawai, [
            'kegiatan_id' => $kegiatanLain->id,
            'no_surat_tugas' => 'ST/KEGIATAN-LAIN/2026',
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-11',
        ]);

        $this->actingAs($this->pegawai);

        $responseCari = $this->get(route('agenda.index', ['cari' => 'CARI-UNIK']));
        $responseCari->assertOk();
        $this->assertSame(
            [$agendaBelum->id],
            $responseCari->viewData('agenda')->getCollection()->pluck('id')->all()
        );

        $responseBelum = $this->get(route('agenda.index', ['status_laporan' => 'belum']));
        $responseBelum->assertOk();
        $this->assertSame(
            [$agendaKegiatanLain->id, $agendaBelum->id],
            $responseBelum->viewData('agenda')->getCollection()->pluck('id')->all()
        );

        $responseSudah = $this->get(route('agenda.index', ['status_laporan' => 'sudah']));
        $responseSudah->assertOk();
        $this->assertSame(
            [$agendaSudah->id],
            $responseSudah->viewData('agenda')->getCollection()->pluck('id')->all()
        );

        $responseBulan = $this->get(route('agenda.index', ['bulan' => 10, 'tahun' => 2026]));
        $responseBulan->assertOk();
        $this->assertSame(
            [$agendaBelum->id],
            $responseBulan->viewData('agenda')->getCollection()->pluck('id')->all()
        );

        $responseKegiatan = $this->get(route('agenda.index', ['kegiatan' => $kegiatanLain->id]));
        $responseKegiatan->assertOk();
        $this->assertSame(
            [$agendaKegiatanLain->id],
            $responseKegiatan->viewData('agenda')->getCollection()->pluck('id')->all()
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function payloadAgenda(array $overrides = []): array
    {
        return array_merge([
            'user_id' => $this->pegawai->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
            'no_surat_tugas' => 'ST/001/2026',
            'keterangan' => 'Kegiatan koordinasi lapangan.',
            'laporan' => null,
        ], $overrides);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function buatAgenda(User $user, array $overrides = []): Agenda
    {
        return Agenda::factory()->create(array_merge([
            'user_id' => $user->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
            'laporan' => null,
        ], $overrides));
    }
}
