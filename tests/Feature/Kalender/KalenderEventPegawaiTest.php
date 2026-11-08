<?php

namespace Tests\Feature\Kalender;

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
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class KalenderEventPegawaiTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tim = Tim::factory()->create(['nama' => 'Tim Kalender']);
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
            'name' => 'Pegawai Kalender Utama',
            'nip' => '198501012020011001',
        ]);
        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
            'name' => 'Pegawai Kalender Lain',
            'nip' => '198502022020011002',
        ]);
        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Survei Kebutuhan Data Statistik',
            'kode' => 'SKR',
            'tim_id' => $this->tim->id,
            'warna' => '#16A34A',
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create([
            'nama' => 'Dalam Kota',
            'is_active' => true,
        ]);
        $this->kecamatan = Kecamatan::factory()->create([
            'kode' => '010',
            'nama' => 'Sumber',
        ]);
    }

    public function test_pegawai_hanya_menerima_agenda_dan_cuti_miliknya_dengan_format_lengkap(): void
    {
        $agenda = $this->buatAgenda($this->pegawai, '2026-10-10', '2026-10-12');
        $cuti = $this->buatCuti($this->pegawai, '2026-10-20', '2026-10-22');
        $agendaLain = $this->buatAgenda($this->pegawaiLain, '2026-10-11', '2026-10-13');
        $cutiLain = $this->buatCuti($this->pegawaiLain, '2026-10-21', '2026-10-23');

        $response = $this->mintaEvent($this->pegawai, [
            'user_id' => $this->pegawaiLain->id,
        ]);

        $response->assertOk()->assertJsonCount(2);

        $events = collect($response->json());
        $agendaEvent = $events->firstWhere('id', 'agenda-'.$agenda->id);
        $cutiEvent = $events->firstWhere('id', 'cuti-'.$cuti->id);

        $this->assertNotNull($agendaEvent);
        $this->assertNotNull($cutiEvent);
        $this->assertNull($events->firstWhere('id', 'agenda-'.$agendaLain->id));
        $this->assertNull($events->firstWhere('id', 'cuti-'.$cutiLain->id));

        $this->assertSame('SKR', $agendaEvent['title']);
        $this->assertSame('2026-10-10', $agendaEvent['start']);
        $this->assertSame('2026-10-13', $agendaEvent['end']);
        $this->assertTrue($agendaEvent['allDay']);
        $this->assertSame('#16A34A', $agendaEvent['color']);
        $this->assertSame('#FFFFFF', $agendaEvent['textColor']);
        $this->assertSame('agenda', $agendaEvent['type']);
        $this->assertSame(route('agenda.show', $agenda, false), $agendaEvent['url']);
        $this->assertSame($this->pegawai->name, $agendaEvent['extendedProps']['pegawai']);
        $this->assertSame($this->pegawai->nip, $agendaEvent['extendedProps']['nip']);
        $this->assertSame($this->kegiatan->nama, $agendaEvent['extendedProps']['kegiatan']);
        $this->assertSame('SKR', $agendaEvent['extendedProps']['kode_kegiatan']);
        $this->assertSame('Dalam Kota', $agendaEvent['extendedProps']['jenis_kepentingan']);
        $this->assertSame('Sumber', $agendaEvent['extendedProps']['tujuan']);
        $this->assertSame('2026-10-10', $agendaEvent['extendedProps']['tanggal_mulai']);
        $this->assertSame('2026-10-12', $agendaEvent['extendedProps']['tanggal_selesai']);
        $this->assertSame(route('agenda.show', $agenda, false), $agendaEvent['extendedProps']['detail_url']);
        $this->assertArrayNotHasKey('edit_url', $agendaEvent['extendedProps']);

        $this->assertSame('CT', $cutiEvent['title']);
        $this->assertSame('2026-10-20', $cutiEvent['start']);
        $this->assertSame('2026-10-23', $cutiEvent['end']);
        $this->assertTrue($cutiEvent['allDay']);
        $this->assertSame('#9CA3AF', $cutiEvent['color']);
        $this->assertSame('#FFFFFF', $cutiEvent['textColor']);
        $this->assertSame('cuti', $cutiEvent['type']);
        $this->assertSame($cuti->id, $cutiEvent['extendedProps']['cuti_id']);
        $this->assertSame($this->pegawai->name, $cutiEvent['extendedProps']['pegawai']);
        $this->assertSame('Cuti Tahunan', $cutiEvent['extendedProps']['jenis_cuti']);
        $this->assertSame('2026-10-20', $cutiEvent['extendedProps']['tanggal_mulai']);
        $this->assertSame('2026-10-22', $cutiEvent['extendedProps']['tanggal_selesai']);
        $this->assertSame(3, $cutiEvent['extendedProps']['durasi_hari']);
        $this->assertSame('Keperluan keluarga.', $cutiEvent['extendedProps']['keterangan']);
        $this->assertArrayNotHasKey('edit_url', $cutiEvent['extendedProps']);

        $this->assertStringNotContainsString('storage/', $response->getContent());
        $this->assertStringNotContainsString('dokumentasi/', $response->getContent());
    }

    public function test_endpoint_menolak_request_tanpa_start_atau_end_dan_tanggal_tidak_valid(): void
    {
        $this->actingAs($this->pegawai);

        $this->getJson(route('api.kalender.events'))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['start', 'end'])
            ->assertJsonPath('message', 'Parameter kalender tidak valid.');

        $this->getJson(route('api.kalender.events', [
            'start' => 'bukan-tanggal',
            'end' => '2026-11-01',
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['start']);

        $this->getJson(route('api.kalender.events', [
            'start' => '2026-11-01',
            'end' => '2026-10-01',
        ]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['end']);
    }

    public function test_end_agenda_satu_hari_dan_rentang_selalu_eksklusif(): void
    {
        $satuHari = $this->buatAgenda($this->pegawai, '2026-10-10', '2026-10-10');
        $rentang = $this->buatAgenda($this->pegawai, '2026-10-20', '2026-10-22');

        $events = collect($this->mintaEvent($this->pegawai)->json());

        $this->assertSame(
            '2026-10-11',
            $events->firstWhere('id', 'agenda-'.$satuHari->id)['end']
        );
        $this->assertSame(
            '2026-10-23',
            $events->firstWhere('id', 'agenda-'.$rentang->id)['end']
        );
    }

    public function test_agenda_tanpa_kode_memakai_nama_kegiatan_maksimal_dua_puluh_karakter(): void
    {
        $this->kegiatan->update([
            'kode' => null,
            'nama' => 'Nama Kegiatan Yang Sangat Panjang Sekali',
        ]);
        $agenda = $this->buatAgenda($this->pegawai, '2026-10-10', '2026-10-12');

        $events = collect($this->mintaEvent($this->pegawai)->json());
        $judul = $events->firstWhere('id', 'agenda-'.$agenda->id)['title'];

        $this->assertSame('Nama Kegiatan Yang S', $judul);
        $this->assertLessThanOrEqual(20, mb_strlen($judul));
    }

    public function test_agenda_dan_cuti_hanya_tampil_bila_beririsan_dengan_rentang_request(): void
    {
        $agendaAwal = $this->buatAgenda($this->pegawai, '2026-09-28', '2026-10-02');
        $agendaAkhir = $this->buatAgenda($this->pegawai, '2026-10-30', '2026-11-03');
        $agendaDiLuar = $this->buatAgenda($this->pegawai, '2026-11-01', '2026-11-02');
        $agendaHariTerakhir = $this->buatAgenda($this->pegawai, '2026-10-31', '2026-10-31');
        $agendaJauh = $this->buatAgenda($this->pegawai, '2026-09-01', '2026-09-10');
        $cutiDalam = $this->buatCuti($this->pegawai, '2026-10-15', '2026-10-16');
        $cutiDiLuar = $this->buatCuti($this->pegawai, '2026-11-01', '2026-11-02');
        $cutiJauh = $this->buatCuti($this->pegawai, '2026-09-01', '2026-09-02');

        $response = $this->mintaEvent($this->pegawai);
        $events = collect($response->json());

        $response->assertJsonCount(4);
        $this->assertNotNull($events->firstWhere('id', 'agenda-'.$agendaAwal->id));
        $this->assertNotNull($events->firstWhere('id', 'agenda-'.$agendaAkhir->id));
        $this->assertNotNull($events->firstWhere('id', 'agenda-'.$agendaHariTerakhir->id));
        $this->assertNotNull($events->firstWhere('id', 'cuti-'.$cutiDalam->id));
        $this->assertNull($events->firstWhere('id', 'agenda-'.$agendaDiLuar->id));
        $this->assertNull($events->firstWhere('id', 'agenda-'.$agendaJauh->id));
        $this->assertNull($events->firstWhere('id', 'cuti-'.$cutiDiLuar->id));
        $this->assertNull($events->firstWhere('id', 'cuti-'.$cutiJauh->id));
    }

    public function test_parameter_filter_admin_dari_pegawai_tidak_dapat_mengubah_hasil(): void
    {
        $milikSendiri = $this->buatAgenda($this->pegawai, '2026-10-10', '2026-10-12');
        $milikLain = $this->buatAgenda($this->pegawaiLain, '2026-10-10', '2026-10-12');

        $response = $this->mintaEvent($this->pegawai, [
            'user_id' => $this->pegawaiLain->id,
            'tim_id' => 999999,
            'kegiatan_id' => 999999,
        ]);

        $events = collect($response->json());

        $response->assertJsonCount(1);
        $this->assertNotNull($events->firstWhere('id', 'agenda-'.$milikSendiri->id));
        $this->assertNull($events->firstWhere('id', 'agenda-'.$milikLain->id));
    }

    public function test_url_detail_agenda_pegawai_mengarah_ke_agenda_miliknya_dan_akses_lain_tetap_403(): void
    {
        $agenda = $this->buatAgenda($this->pegawai, '2026-10-10', '2026-10-12');
        $agendaLain = $this->buatAgenda($this->pegawaiLain, '2026-10-10', '2026-10-12');
        $dokumentasi = Dokumentasi::factory()->create(['agenda_id' => $agendaLain->id]);

        $events = collect($this->mintaEvent($this->pegawai)->json());
        $item = collect($events->first()['extendedProps']['items'] ?? [])->firstWhere('agenda_id', $agenda->id);
        $url = $item['detail_url'] ?? route('agenda.show', $agenda, false);

        $this->assertSame(route('agenda.show', $agenda, false), $url);

        $this->actingAs($this->pegawai)->get($url)->assertOk();
        $this->actingAs($this->pegawai)->get(route('agenda.show', $agendaLain))->assertForbidden();
        $this->actingAs($this->pegawai)->get(route('dokumentasi.download', $dokumentasi))->assertForbidden();
    }

    public function test_rentang_tanpa_event_menghasilkan_array_json_kosong(): void
    {
        $response = $this->mintaEvent($this->pegawai, [
            'start' => '2027-01-01',
            'end' => '2027-02-01',
        ]);

        $response->assertOk()->assertExactJson([]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function buatAgenda(User $user, string $mulai, string $selesai, array $overrides = []): Agenda
    {
        return Agenda::factory()->create(array_merge([
            'user_id' => $user->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'laporan' => null,
        ], $overrides));
    }

    private function buatCuti(User $user, string $mulai, string $selesai): Cuti
    {
        return Cuti::factory()->create([
            'user_id' => $user->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => 'Keperluan keluarga.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $parameterTambahan
     */
    private function mintaEvent(User $user, array $parameterTambahan = []): TestResponse
    {
        return $this->actingAs($user)->getJson(route('api.kalender.events', array_merge([
            'start' => '2026-10-01',
            'end' => '2026-11-01',
        ], $parameterTambahan)));
    }
}
