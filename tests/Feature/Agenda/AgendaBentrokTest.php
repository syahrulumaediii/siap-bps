<?php

namespace Tests\Feature\Agenda;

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

class AgendaBentrokTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private User $admin;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    private Agenda $agendaLama;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tim = Tim::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
        ]);
        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
        ]);
        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Pendataan Sakernas November',
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create(['is_active' => true]);
        $this->kecamatan = Kecamatan::factory()->create();

        $this->agendaLama = $this->buatAgenda($this->pegawai, [
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
        ]);
    }

    public function test_agenda_bentrok_pada_tanggal_yang_sama_ditolak_dan_pesan_menyebut_kegiatan(): void
    {
        $response = $this->postAgenda([
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-10',
        ]);

        $response->assertSessionHasErrors('tanggal_mulai');

        $pesan = (string) session('errors')->first('tanggal_mulai');
        $this->assertStringContainsString('sudah digunakan untuk kegiatan', $pesan);
        $this->assertStringContainsString('Pendataan Sakernas November', $pesan);
        $this->assertStringContainsString('10 Oktober 2026', $pesan);

        $this->assertDatabaseCount('agenda', 1);
    }

    public function test_rentang_agenda_yang_beririsan_sebagian_dan_mencakup_agenda_lama_ditolak(): void
    {
        $this->actingAs($this->pegawai);

        foreach ([
            ['2026-10-12', '2026-10-14'],
            ['2026-10-09', '2026-10-11'],
            ['2026-10-09', '2026-10-13'],
        ] as [$mulai, $selesai]) {
            $response = $this->post(route('agenda.store'), $this->payloadAgenda([
                'tanggal_mulai' => $mulai,
                'tanggal_selesai' => $selesai,
            ]));

            $response->assertSessionHasErrors('tanggal_mulai');
            $this->assertDatabaseCount('agenda', 1);
        }
    }

    public function test_agenda_yang_dimulai_setelah_agenda_lama_berakhir_diterima(): void
    {
        $response = $this->postAgenda([
            'tanggal_mulai' => '2026-10-13',
            'tanggal_selesai' => '2026-10-15',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseCount('agenda', 2);
        $this->assertDatabaseHas('agenda', [
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-13',
            'tanggal_selesai' => '2026-10-15',
        ]);
    }

    public function test_pegawai_tidak_dapat_membuat_agenda_pada_tanggal_cuti(): void
    {
        Cuti::factory()->create([
            'user_id' => $this->pegawai->id,
            'tanggal_mulai' => '2026-10-20',
            'tanggal_selesai' => '2026-10-22',
            'jenis_cuti' => 'Cuti Tahunan',
        ]);

        $response = $this->postAgenda([
            'tanggal_mulai' => '2026-10-21',
            'tanggal_selesai' => '2026-10-23',
        ]);

        $response->assertSessionHasErrors('tanggal_mulai');

        $pesan = (string) session('errors')->first('tanggal_mulai');
        $this->assertStringContainsString('jadwal cuti pegawai', $pesan);
        $this->assertStringContainsString('20 Oktober 2026', $pesan);
        $this->assertDatabaseCount('agenda', 1);
    }

    public function test_agenda_milik_pegawai_lain_pada_tanggal_yang_sama_tidak_dianggap_bentrok(): void
    {
        $this->agendaLama->delete();

        $this->buatAgenda($this->pegawaiLain, [
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
        ]);

        $response = $this->postAgenda([
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseCount('agenda', 2);
    }

    public function test_agenda_yang_sedang_diedit_tidak_dianggap_bentrok_dengan_dirinya_sendiri(): void
    {
        $response = $this->actingAs($this->pegawai)->put(
            route('agenda.update', $this->agendaLama),
            $this->payloadAgenda([
                'tanggal_mulai' => '2026-10-10',
                'tanggal_selesai' => '2026-10-12',
                'keterangan' => 'Tetap pada rentang yang sama.',
            ])
        );

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('agenda', [
            'id' => $this->agendaLama->id,
            'keterangan' => 'Tetap pada rentang yang sama.',
        ]);
    }

    public function test_bentrok_dengan_cuti_menyebut_jenis_konflik_cuti(): void
    {
        Cuti::factory()->create([
            'user_id' => $this->pegawaiLain->id,
            'tanggal_mulai' => '2026-11-02',
            'tanggal_selesai' => '2026-11-04',
        ]);

        $response = $this->actingAs($this->pegawaiLain)->post(route('agenda.store'), $this->payloadAgenda([
            'user_id' => $this->pegawaiLain->id,
            'tanggal_mulai' => '2026-11-03',
            'tanggal_selesai' => '2026-11-05',
        ]));

        $response->assertSessionHasErrors('tanggal_mulai');

        $pesan = (string) session('errors')->first('tanggal_mulai');
        $this->assertStringContainsString('cuti', $pesan);
        $this->assertStringNotContainsString('kegiatan', $pesan);
    }

    private function postAgenda(array $overrides = []): TestResponse
    {
        return $this->actingAs($this->pegawai)->post(
            route('agenda.store'),
            $this->payloadAgenda($overrides)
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
            'no_surat_tugas' => 'ST/BENTROK/2026',
            'keterangan' => null,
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
            'laporan' => null,
        ], $overrides));
    }
}
