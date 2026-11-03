<?php

namespace Tests\Feature\Kalender;

use App\Enums\Role;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KalenderPrefillTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private User $pegawaiNonaktif;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $tim = Tim::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim->id,
        ]);
        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $tim->id,
            'nip' => '198703032020011005',
        ]);
        $this->pegawaiNonaktif = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => false,
            'tim_id' => $tim->id,
        ]);

        Kegiatan::factory()->create([
            'tim_id' => $tim->id,
            'is_active' => true,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
        ]);
        JenisKepentingan::factory()->create(['is_active' => true]);
        Kecamatan::factory()->create();
    }

    public function test_form_create_agenda_pegawai_membaca_tanggal_dari_query_string(): void
    {
        $response = $this->actingAs($this->pegawai)->get(route('agenda.create', [
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-22',
        ]));

        $response
            ->assertOk()
            ->assertViewHas('prefillTanggalMulai', '2026-10-22')
            ->assertViewHas('prefillTanggalSelesai', '2026-10-22')
            ->assertViewHas('prefillUserId', null)
            ->assertSee('value="2026-10-22"', false)
            ->assertSessionHasNoErrors();
    }

    public function test_form_create_agenda_pegawai_mengabaikan_user_id_dari_query_string(): void
    {
        $response = $this->actingAs($this->pegawai)->get(route('agenda.create', [
            'tanggal_mulai' => '2026-10-23',
            'tanggal_selesai' => '2026-10-24',
            'user_id' => $this->pegawaiLain->id,
        ]));

        $response
            ->assertOk()
            ->assertViewHas('prefillUserId', null)
            ->assertSee('value="2026-10-23"', false)
            ->assertSee('value="2026-10-24"', false)
            ->assertDontSee($this->pegawaiLain->nip);
    }

    public function test_form_create_agenda_admin_membaca_tanggal_dan_user_id_pegawai_aktif_yang_valid(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.agenda.create', [
            'tanggal_mulai' => '2026-10-25',
            'tanggal_selesai' => '2026-10-26',
            'user_id' => $this->pegawaiLain->id,
        ]));

        $response
            ->assertOk()
            ->assertViewHas('prefillTanggalMulai', '2026-10-25')
            ->assertViewHas('prefillTanggalSelesai', '2026-10-26')
            ->assertViewHas('prefillUserId', $this->pegawaiLain->id)
            ->assertSee('value="2026-10-25"', false)
            ->assertSee('value="2026-10-26"', false)
            ->assertSee($this->pegawaiLain->nip);
    }

    public function test_form_admin_mengabaikan_user_id_yang_tidak_valid_atau_nonaktif(): void
    {
        $responseNonaktif = $this->actingAs($this->admin)->get(route('admin.agenda.create', [
            'user_id' => $this->pegawaiNonaktif->id,
        ]));

        $responseNonaktif
            ->assertOk()
            ->assertViewHas('prefillUserId', null);

        $responseAdmin = $this->actingAs($this->admin)->get(route('admin.agenda.create', [
            'user_id' => $this->admin->id,
        ]));

        $responseAdmin
            ->assertOk()
            ->assertViewHas('prefillUserId', null);

        $responseTidakValid = $this->actingAs($this->admin)->get(route('admin.agenda.create', [
            'user_id' => 'bukan-angka',
        ]));

        $responseTidakValid
            ->assertOk()
            ->assertViewHas('prefillUserId', null);
    }

    public function test_parameter_tanggal_tidak_valid_tidak_menyebabkan_error_halaman(): void
    {
        $response = $this->actingAs($this->pegawai)->get(route('agenda.create', [
            'tanggal_mulai' => '2026-02-30',
            'tanggal_selesai' => 'bukan-tanggal',
        ]));

        $response
            ->assertOk()
            ->assertViewHas('prefillTanggalMulai', null)
            ->assertViewHas('prefillTanggalSelesai', null)
            ->assertSessionHasNoErrors();

        $responseAdmin = $this->actingAs($this->admin)->get(route('admin.agenda.create', [
            'tanggal_mulai' => '2026-13-40',
            'tanggal_selesai' => '2026-10-01',
        ]));

        $responseAdmin
            ->assertOk()
            ->assertViewHas('prefillTanggalMulai', null)
            ->assertViewHas('prefillTanggalSelesai', '2026-10-01');
    }

    public function test_nilai_old_input_tetap_diprioritaskan_daripada_query_string(): void
    {
        $response = $this->withSession([
            '_old_input' => [
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-02',
            ],
        ])->actingAs($this->pegawai)->get(route('agenda.create', [
            'tanggal_mulai' => '2026-10-22',
            'tanggal_selesai' => '2026-10-23',
        ]));

        $response
            ->assertOk()
            ->assertSee('value="2026-12-01"', false)
            ->assertSee('value="2026-12-02"', false)
            ->assertDontSee('value="2026-10-22"', false)
            ->assertDontSee('value="2026-10-23"', false);
    }
}
