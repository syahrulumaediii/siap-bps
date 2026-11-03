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

class AdminAgendaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pegawaiA;

    private User $pegawaiB;

    private Tim $timA;

    private Tim $timB;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenisA;

    private JenisKepentingan $jenisB;

    private Kecamatan $kecamatan;

    private Agenda $agendaA;

    private Agenda $agendaB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();

        $this->timA = Tim::factory()->create(['nama' => 'Tim A']);
        $this->timB = Tim::factory()->create(['nama' => 'Tim B']);

        $this->pegawaiA = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->timA->id,
            'name' => 'Pegawai Agenda A',
        ]);
        $this->pegawaiB = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->timB->id,
            'name' => 'Pegawai Agenda B',
            'nip' => '199202022020012003',
        ]);

        $this->kegiatanA = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Filter A',
            'tim_id' => $this->timA->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->kegiatanB = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Filter B',
            'tim_id' => $this->timB->id,
            'periode_mulai' => '2025-01-01',
            'periode_selesai' => '2025-12-31',
            'is_active' => true,
        ]);

        $this->jenisA = JenisKepentingan::factory()->create([
            'nama' => 'Jenis Filter A',
            'is_active' => true,
        ]);
        $this->jenisB = JenisKepentingan::factory()->create([
            'nama' => 'Jenis Filter B',
            'is_active' => true,
        ]);
        $this->kecamatan = Kecamatan::factory()->create();

        $this->agendaA = $this->buatAgenda(
            $this->pegawaiA,
            $this->kegiatanA,
            $this->jenisA,
            '2026-10-10',
            '2026-10-11',
            ['no_surat_tugas' => 'ST-FILTER-A', 'laporan' => null]
        );
        $this->agendaB = $this->buatAgenda(
            $this->pegawaiB,
            $this->kegiatanB,
            $this->jenisB,
            '2025-11-11',
            '2025-11-12',
            ['no_surat_tugas' => 'ST-FILTER-B', 'laporan' => 'Laporan sudah diisi.']
        );
    }

    public function test_admin_dapat_melihat_seluruh_agenda_pegawai(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.agenda.index'));

        $response
            ->assertOk()
            ->assertSee('Manajemen Agenda Pegawai')
            ->assertSee($this->pegawaiA->name)
            ->assertSee($this->pegawaiB->name);

        $ids = $response->viewData('agenda')->getCollection()->pluck('id')->all();

        $this->assertEqualsCanonicalizing(
            [$this->agendaA->id, $this->agendaB->id],
            $ids
        );
    }

    public function test_admin_dapat_membuat_agenda_untuk_pegawai_mana_pun(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.agenda.store'), [
            'user_id' => $this->pegawaiB->id,
            'kegiatan_id' => $this->kegiatanA->id,
            'jenis_kepentingan_id' => $this->jenisA->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-21',
            'no_surat_tugas' => 'ST/ADMIN/2026',
            'keterangan' => 'Dibuat oleh administrator.',
            'laporan' => null,
        ]);

        $agenda = Agenda::query()->where('no_surat_tugas', 'ST/ADMIN/2026')->firstOrFail();

        $response
            ->assertRedirect(route('admin.agenda.show', $agenda))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('agenda', [
            'id' => $agenda->id,
            'user_id' => $this->pegawaiB->id,
            'created_by' => $this->admin->id,
        ]);
    }

    public function test_admin_dapat_membuka_form_dan_detail_agenda_pegawai(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.agenda.create'))
            ->assertOk()
            ->assertSee('Tambah Agenda Pegawai')
            ->assertSee('Pegawai');

        $this->get(route('admin.agenda.show', $this->agendaA))
            ->assertOk()
            ->assertSee('Detail Agenda')
            ->assertSee($this->pegawaiA->name);

        $this->get(route('admin.agenda.edit', $this->agendaA))
            ->assertOk()
            ->assertSee('Ubah Agenda')
            ->assertSee('Dokumentasi Agenda');
    }

    public function test_admin_dapat_mengubah_agenda_milik_pegawai_mana_pun(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.agenda.update', $this->agendaB), [
            'user_id' => $this->pegawaiB->id,
            'kegiatan_id' => $this->kegiatanB->id,
            'jenis_kepentingan_id' => $this->jenisB->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2025-11-11',
            'tanggal_selesai' => '2025-11-12',
            'no_surat_tugas' => 'ST/DIUBAH-ADMIN',
            'keterangan' => 'Diubah administrator.',
            'laporan' => 'Laporan sudah diisi.',
        ]);

        $response
            ->assertRedirect(route('admin.agenda.show', $this->agendaB))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('agenda', [
            'id' => $this->agendaB->id,
            'user_id' => $this->pegawaiB->id,
            'no_surat_tugas' => 'ST/DIUBAH-ADMIN',
        ]);
    }

    public function test_admin_dapat_menghapus_agenda_milik_pegawai_mana_pun(): void
    {
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.agenda.destroy', $this->agendaB));

        $response
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('agenda', ['id' => $this->agendaB->id]);
    }

    public function test_pegawai_ditolak_mengakses_seluruh_route_manajemen_agenda_admin(): void
    {
        $this->actingAs($this->pegawaiA);

        $this->get(route('admin.agenda.index'))->assertForbidden();
        $this->get(route('admin.agenda.create'))->assertForbidden();
        $this->post(route('admin.agenda.store'), [])->assertForbidden();
        $this->get(route('admin.agenda.show', $this->agendaA))->assertForbidden();
        $this->get(route('admin.agenda.edit', $this->agendaA))->assertForbidden();
        $this->put(route('admin.agenda.update', $this->agendaA), [])->assertForbidden();
        $this->delete(route('admin.agenda.destroy', $this->agendaA))->assertForbidden();
    }

    public function test_filter_agenda_admin_berdasarkan_pegawai_tim_kegiatan_dan_jenis(): void
    {
        $this->actingAs($this->admin);

        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['pegawai' => $this->pegawaiA->id]),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['tim' => $this->timA->id]),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['kegiatan' => $this->kegiatanA->id]),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['jenis_kepentingan' => $this->jenisA->id]),
            $this->agendaA
        );
    }

    public function test_filter_agenda_admin_berdasarkan_bulan_tahun_dan_status_laporan(): void
    {
        $this->actingAs($this->admin);

        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['bulan' => 10, 'tahun' => 2026]),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['tahun' => 2025]),
            $this->agendaB
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['status_laporan' => 'belum']),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['status_laporan' => 'sudah']),
            $this->agendaB
        );
    }

    public function test_pencarian_agenda_admin_berdasarkan_nip_pegawai_dan_nama_kegiatan(): void
    {
        $this->actingAs($this->admin);

        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['cari' => $this->pegawaiB->nip]),
            $this->agendaB
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['cari' => $this->kegiatanA->nama]),
            $this->agendaA
        );
        $this->assertAgendaFilterHanyaBerisi(
            route('admin.agenda.index', ['cari' => 'ST-FILTER-B']),
            $this->agendaB
        );
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function buatAgenda(
        User $user,
        Kegiatan $kegiatan,
        JenisKepentingan $jenis,
        string $mulai,
        string $selesai,
        array $overrides = []
    ): Agenda {
        return Agenda::factory()->create(array_merge([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
        ], $overrides));
    }

    private function assertAgendaFilterHanyaBerisi(string $url, Agenda $agenda): void
    {
        $response = $this->get($url);

        $response->assertOk();

        $this->assertSame(
            [$agenda->id],
            $response->viewData('agenda')->getCollection()->pluck('id')->all()
        );
    }
}
