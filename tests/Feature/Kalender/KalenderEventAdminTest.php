<?php

namespace Tests\Feature\Kalender;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class KalenderEventAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pegawaiA;

    private User $pegawaiB;

    private Tim $timA;

    private Tim $timB;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    private Agenda $agendaA;

    private Agenda $agendaB;

    private Cuti $cutiA;

    private Cuti $cutiB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->timA = Tim::factory()->create(['nama' => 'Tim Kalender A']);
        $this->timB = Tim::factory()->create(['nama' => 'Tim Kalender B']);
        $this->pegawaiA = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->timA->id,
            'name' => 'Pegawai Kalender A',
            'nip' => '198601012020011003',
        ]);
        $this->pegawaiB = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->timB->id,
            'name' => 'Pegawai Kalender B',
            'nip' => '198602022020011004',
        ]);
        $this->kegiatanA = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Kalender A',
            'kode' => 'KKA',
            'tim_id' => $this->timA->id,
            'warna' => '#2563EB',
            'is_active' => true,
        ]);
        $this->kegiatanB = Kegiatan::factory()->create([
            'nama' => 'Kegiatan Kalender B',
            'kode' => 'KKB',
            'tim_id' => $this->timB->id,
            'warna' => '#F97316',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create([
            'nama' => 'Luar Kota',
            'is_active' => true,
        ]);
        $this->kecamatan = Kecamatan::factory()->create(['nama' => 'Sumber']);

        $this->agendaA = $this->buatAgenda(
            $this->pegawaiA,
            $this->kegiatanA,
            '2026-10-10',
            '2026-10-11'
        );
        $this->agendaB = $this->buatAgenda(
            $this->pegawaiB,
            $this->kegiatanB,
            '2026-10-12',
            '2026-10-13'
        );
        $this->cutiA = $this->buatCuti($this->pegawaiA, '2026-10-20', '2026-10-21');
        $this->cutiB = $this->buatCuti($this->pegawaiB, '2026-10-22', '2026-10-23');
    }

    public function test_admin_melihat_seluruh_agenda_dan_cuti_tanpa_filter(): void
    {
        $response = $this->mintaEvent();

        $response->assertOk()->assertJsonCount(8);

        $events = collect($response->json());
        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);
        $agendaA = $items->firstWhere('id', 'agenda-'.$this->agendaA->id);
        $agendaB = $items->firstWhere('id', 'agenda-'.$this->agendaB->id);
        $cutiA = $items->firstWhere('id', 'cuti-'.$this->cutiA->id);
        $cutiB = $items->firstWhere('id', 'cuti-'.$this->cutiB->id);

        $this->assertNotNull($agendaA);
        $this->assertNotNull($agendaB);
        $this->assertNotNull($cutiA);
        $this->assertNotNull($cutiB);
        $this->assertSame('Pegawai Kalender A', $agendaA['pegawai']);
        $this->assertSame('Pegawai Kalender B', $agendaB['pegawai']);
        $this->assertSame(route('admin.agenda.show', $this->agendaA, false), $agendaA['detail_url']);
        $this->assertSame(route('admin.cuti.edit', $this->cutiA, false), $cutiA['edit_url']);
        $this->assertSame(route('admin.cuti.edit', $this->cutiB, false), $cutiB['edit_url']);
    }

    public function test_filter_user_id_admin_hanya_menampilkan_agenda_dan_cuti_pegawai_tersebut(): void
    {
        $events = collect($this->mintaEvent([
            'user_id' => $this->pegawaiA->id,
        ])->assertOk()->assertJsonCount(4)->json());

        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);

        $this->assertNotNull($items->firstWhere('id', 'agenda-'.$this->agendaA->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiA->id));
        $this->assertNull($items->firstWhere('id', 'agenda-'.$this->agendaB->id));
        $this->assertNull($items->firstWhere('id', 'cuti-'.$this->cutiB->id));
    }

    public function test_filter_tim_hanya_memfilter_agenda_dan_tidak_menghapus_event_cuti(): void
    {
        $events = collect($this->mintaEvent([
            'tim_id' => $this->timA->id,
        ])->assertOk()->assertJsonCount(6)->json());

        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);

        $this->assertNotNull($items->firstWhere('id', 'agenda-'.$this->agendaA->id));
        $this->assertNull($items->firstWhere('id', 'agenda-'.$this->agendaB->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiA->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiB->id));
    }

    public function test_filter_kegiatan_hanya_memfilter_agenda_dan_tidak_menghapus_event_cuti(): void
    {
        $events = collect($this->mintaEvent([
            'kegiatan_id' => $this->kegiatanA->id,
        ])->assertOk()->assertJsonCount(6)->json());

        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);

        $this->assertNotNull($items->firstWhere('id', 'agenda-'.$this->agendaA->id));
        $this->assertNull($items->firstWhere('id', 'agenda-'.$this->agendaB->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiA->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiB->id));
    }

    public function test_kombinasi_filter_user_tim_dan_kegiatan_dapat_digunakan_bersamaan(): void
    {
        $events = collect($this->mintaEvent([
            'user_id' => $this->pegawaiA->id,
            'tim_id' => $this->timA->id,
            'kegiatan_id' => $this->kegiatanA->id,
        ])->assertOk()->assertJsonCount(4)->json());

        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);

        $this->assertNotNull($items->firstWhere('id', 'agenda-'.$this->agendaA->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiA->id));
    }

    public function test_parameter_filter_tidak_valid_ditolak_dengan_validation_json(): void
    {
        $response = $this->mintaEvent([
            'user_id' => 999999,
            'tim_id' => 999999,
            'kegiatan_id' => 999999,
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors(['user_id', 'tim_id', 'kegiatan_id'])
            ->assertJsonPath('message', 'Parameter kalender tidak valid.');
    }

    public function test_filter_pegawai_tetap_membatasi_cuti_dan_kegiatan_aktif_saja_dapat_dipilih(): void
    {
        $kegiatanNonaktif = Kegiatan::factory()->create([
            'tim_id' => $this->timA->id,
            'is_active' => false,
        ]);

        $response = $this->mintaEvent([
            'user_id' => $this->pegawaiB->id,
        ]);

        $events = collect($response->assertOk()->assertJsonCount(4)->json());
        $items = $events->flatMap(fn (array $event): array => $event['extendedProps']['items'] ?? []);

        $this->assertNotNull($items->firstWhere('id', 'agenda-'.$this->agendaB->id));
        $this->assertNotNull($items->firstWhere('id', 'cuti-'.$this->cutiB->id));
        $this->assertNull($items->firstWhere('id', 'agenda-'.$this->agendaA->id));
        $this->assertNull($items->firstWhere('id', 'cuti-'.$this->cutiA->id));

        $this->mintaEvent(['kegiatan_id' => $kegiatanNonaktif->id])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['kegiatan_id']);
    }

    /**
     * @param  array<string, mixed>  $parameterTambahan
     */
    private function mintaEvent(array $parameterTambahan = []): TestResponse
    {
        return $this->actingAs($this->admin)->getJson(route('api.kalender.events', array_merge([
            'start' => '2026-10-01',
            'end' => '2026-11-01',
        ], $parameterTambahan)));
    }

    private function buatAgenda(
        User $user,
        Kegiatan $kegiatan,
        string $mulai,
        string $selesai
    ): Agenda {
        return Agenda::factory()->create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'laporan' => null,
        ]);
    }

    private function buatCuti(User $user, string $mulai, string $selesai): Cuti
    {
        return Cuti::factory()->create([
            'user_id' => $user->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => null,
        ]);
    }
}
