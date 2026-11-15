<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Kecamatan;
use App\Models\Kuitansi;
use App\Models\PengeluaranRiil;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAgendaPengeluaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_melihat_detail_agenda_dengan_link_pengeluaran_khusus_admin(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $kecamatan = Kecamatan::factory()->create([
            'nama' => 'SEDONG',
            'nilai_transport' => 160000,
        ]);
        $agenda = Agenda::factory()->create([
            'kecamatan_id' => $kecamatan->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.agenda.show', $agenda));

        $response->assertOk();
        $response->assertSee(route('admin.agenda.pengeluaran.index', $agenda));
        $response->assertDontSee(route('agenda.pengeluaran.index', $agenda));
    }

    public function test_admin_dapat_mengakses_halaman_pengeluaran_agenda_khusus_admin(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $kecamatan = Kecamatan::factory()->create([
            'nama' => 'SEDONG',
            'nilai_transport' => 160000,
        ]);
        $agenda = Agenda::factory()->create([
            'kecamatan_id' => $kecamatan->id,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.agenda.pengeluaran.index', $agenda));

        $response->assertOk();
        $response->assertSee('Pengeluaran Riil & Kuitansi (Admin)');
        $response->assertSee(route('admin.agenda.show', $agenda));
        $response->assertSee(route('admin.agenda.pengeluaran.create', $agenda));
        $response->assertSee('Rp 160.000');
    }

    public function test_admin_dapat_menambah_pengeluaran_riil_pada_agenda(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $agenda = Agenda::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.agenda.pengeluaran.store', $agenda), [
            'tanggal_pengeluaran' => '2026-11-05',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'Tiket Tambahan Kegiatan Dinas',
            'nominal' => 250000,
            'lokasi' => 'SEDONG',
        ]);

        if (session('error')) {
            $this->fail('Session has error: ' . session('error'));
        }

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.agenda.pengeluaran.index', $agenda));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pengeluaran_riil', [
            'agenda_id' => $agenda->id,
            'uraian' => 'Tiket Tambahan Kegiatan Dinas',
            'nominal' => 250000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'created_by' => $admin->id,
        ]);
    }

    public function test_admin_dapat_melihat_pratinjau_kuitansi_khusus_admin(): void
    {
        $admin = User::factory()->create(['role' => Role::Admin]);
        $agenda = Agenda::factory()->create();
        $kuitansi = Kuitansi::where('agenda_id', $agenda->id)->first();

        $this->assertNotNull($kuitansi);

        $response = $this->actingAs($admin)->get(route('admin.agenda.kuitansi.show', [$agenda, $kuitansi]));

        $response->assertOk();
        $response->assertSee('Pratinjau Kuitansi Pembayaran (Admin)');
        $response->assertSee(route('admin.agenda.pengeluaran.index', $agenda));
    }

    public function test_pegawai_tidak_dapat_mengakses_halaman_pengeluaran_admin(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $response = $this->actingAs($pegawai)->get(route('admin.agenda.pengeluaran.index', $agenda));

        $response->assertForbidden();
    }
}
