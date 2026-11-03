<?php

namespace Tests\Feature\Spj;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\AuditLog;
use App\Models\Spj;
use App\Models\SpjDokumen;
use App\Models\SpjStatusHistory;
use App\Models\Sppd;
use App\Models\Tim;
use App\Models\User;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SpjTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
        Storage::fake('dokumentasi');
    }

    public function test_pegawai_hanya_dapat_melihat_spj_miliknya_pada_daftar_dan_detail(): void
    {
        $pegawaiA = User::factory()->create(['role' => Role::Pegawai]);
        $pegawaiB = User::factory()->create(['role' => Role::Pegawai]);

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $agendaB = Agenda::factory()->create(['user_id' => $pegawaiB->id]);

        $spja = Spj::factory()->create([
            'agenda_id' => $agendaA->id,
            'nomor_spj' => '001/SPJ/PEGAWAI-A',
            'created_by' => $pegawaiA->id,
        ]);

        $spjb = Spj::factory()->create([
            'agenda_id' => $agendaB->id,
            'nomor_spj' => '002/SPJ/PEGAWAI-B',
            'created_by' => $pegawaiB->id,
        ]);

        // Pegawai A membuka daftar SPJ: hanya melihat miliknya
        $responseIndex = $this->actingAs($pegawaiA)->get(route('spj.index'));
        $responseIndex->assertOk();
        $responseIndex->assertSee('001/SPJ/PEGAWAI-A');
        $responseIndex->assertDontSee('002/SPJ/PEGAWAI-B');

        // Pegawai A membuka detail SPJ miliknya: 200 OK
        $this->actingAs($pegawaiA)->get(route('spj.show', $spja))->assertOk();

        // Pegawai A membuka detail SPJ Pegawai B: 403 Forbidden
        $this->actingAs($pegawaiA)->get(route('spj.show', $spjb))->assertForbidden();
    }

    public function test_spj_dapat_dibuat_dari_agenda_dan_sppd_yang_valid_serta_menginisialisasi_checklist_dokumen(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'created_by' => $pegawai->id,
        ]);

        $response = $this->actingAs($pegawai)->post(route('spj.store'), [
            'agenda_id' => $agenda->id,
            'sppd_id' => $sppd->id,
            'nomor_spj' => '077/SPJ/BPS/10/2026',
            'jenis_spj' => 'SPJ Perjalanan Dinas',
            'total_diajukan' => 1250000,
        ]);

        $spj = Spj::where('nomor_spj', '077/SPJ/BPS/10/2026')->first();
        $this->assertNotNull($spj);
        $response->assertRedirect(route('spj.show', $spj));

        $this->assertEquals(Spj::STATUS_DRAFT, $spj->status);
        $this->assertEquals(1250000, (float) $spj->total_diajukan);
        $this->assertEquals($pegawai->id, $spj->created_by);

        // Checklist dokumen otomatis terinisialisasi
        $this->assertGreaterThanOrEqual(4, $spj->dokumen()->count());
        $this->assertTrue($spj->dokumen()->where('jenis_dokumen', 'Surat Tugas Perjalanan Dinas')->exists());
        $this->assertTrue($spj->dokumen()->where('jenis_dokumen', 'Lembar SPPD yang Telah Ditandatangani / Cap')->exists());

        // Status history awal tercatat
        $this->assertDatabaseHas('spj_status_histories', [
            'spj_id' => $spj->id,
            'status' => Spj::STATUS_DRAFT,
            'diproses_oleh' => $pegawai->id,
        ]);
    }

    public function test_alur_transisi_workflow_tracking_spj_berjalan_sesuai_urutan(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();
        $adminKeuangan = User::factory()->withRole(Role::AdminKeuangan)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $spj = Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'created_by' => $pegawai->id,
            'status' => Spj::STATUS_DRAFT,
            'total_diajukan' => 1500000,
        ]);

        // 1. Pegawai mengajukan SPJ
        $this->actingAs($pegawai)->post(route('spj.ajukan', $spj))
            ->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DIAJUKAN, $spj->status);
        $this->assertNotNull($spj->tanggal_pengajuan);

        // 2. Verifikator memulai pemeriksaan dokumen
        $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DOKUMEN_DIPERIKSA,
        ])->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DOKUMEN_DIPERIKSA, $spj->status);

        // 3. Verifikator memverifikasi kelengkapan berkas
        $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DIVERIFIKASI,
            'catatan' => 'Semua dokumen dan kuitansi lengkap',
        ])->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DIVERIFIKASI, $spj->status);

        // 4. Admin Keuangan / Pimpinan menyetujui SPJ
        $this->actingAs($adminKeuangan)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DISETUJUI,
            'total_disetujui' => 1450000,
            'catatan' => 'Disetujui sebesar Rp 1.450.000 setelah penyesuaian tarif',
        ])->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DISETUJUI, $spj->status);
        $this->assertEquals(1450000, (float) $spj->total_disetujui);

        // 5. Admin Keuangan memproses pencairan
        $this->actingAs($adminKeuangan)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_PROSES_PENCAIRAN,
        ])->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_PROSES_PENCAIRAN, $spj->status);

        // 6. Admin Keuangan mencairkan dana
        $this->actingAs($adminKeuangan)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DICAIRKAN,
            'tanggal_pencairan' => '2026-10-26',
            'catatan' => 'Ditransfer via Rekening Bank BJB',
        ])->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DICAIRKAN, $spj->status);
        $this->assertEquals('2026-10-26', $spj->tanggal_pencairan->format('Y-m-d'));
    }

    public function test_status_perlu_revisi_dan_ditolak_wajib_memiliki_catatan(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $spj = Spj::factory()->diajukan()->create([
            'agenda_id' => $agenda->id,
            'created_by' => $pegawai->id,
        ]);

        // Uji coba perlu revisi tanpa catatan -> gagal validasi
        $responseRevisiTanpaCatatan = $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_PERLU_REVISI,
            'catatan' => '',
        ]);
        $responseRevisiTanpaCatatan->assertSessionHasErrors(['catatan']);

        // Uji coba ditolak tanpa catatan -> gagal validasi
        $responseTolakTanpaCatatan = $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DITOLAK,
            'catatan' => '',
        ]);
        $responseTolakTanpaCatatan->assertSessionHasErrors(['catatan']);

        // Dengan catatan -> berhasil
        $responseRevisi = $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_PERLU_REVISI,
            'catatan' => 'Mohon lampirkan foto dokumentasi dengan stempel waktu',
        ]);
        $responseRevisi->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_PERLU_REVISI, $spj->status);
    }

    public function test_status_dicairkan_wajib_menyimpan_tanggal_pencairan(): void
    {
        $adminKeuangan = User::factory()->withRole(Role::AdminKeuangan)->create();

        $agenda = Agenda::factory()->create();
        $spj = Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_PROSES_PENCAIRAN,
        ]);

        // Dicairkan tanpa tanggal -> error validasi
        $responseTanpaTanggal = $this->actingAs($adminKeuangan)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DICAIRKAN,
            'tanggal_pencairan' => '',
        ]);
        $responseTanpaTanggal->assertSessionHasErrors(['tanggal_pencairan']);

        // Dicairkan dengan tanggal -> sukses
        $responseSukses = $this->actingAs($adminKeuangan)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_DICAIRKAN,
            'tanggal_pencairan' => '2026-10-27',
        ]);
        $responseSukses->assertRedirect();
        $spj->refresh();
        $this->assertEquals(Spj::STATUS_DICAIRKAN, $spj->status);
        $this->assertEquals('2026-10-27', $spj->tanggal_pencairan->format('Y-m-d'));
    }

    public function test_setiap_perubahan_status_mencatat_spj_status_histories_approval_histories_audit_log_dan_notifikasi(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $spj = Spj::factory()->diajukan()->create([
            'agenda_id' => $agenda->id,
            'nomor_spj' => '999/SPJ/BPS/10/2026',
            'created_by' => $pegawai->id,
        ]);

        // Verifikator mengembalikan untuk revisi
        $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_PERLU_REVISI,
            'catatan' => 'Lengkapi tanda tangan kwitansi',
        ]);

        // 1. Tercatat di spj_status_histories
        $this->assertDatabaseHas('spj_status_histories', [
            'spj_id' => $spj->id,
            'status' => Spj::STATUS_PERLU_REVISI,
            'catatan' => 'Lengkapi tanda tangan kwitansi',
            'diproses_oleh' => $verifikator->id,
        ]);

        // 2. Tercatat di approval_histories
        $this->assertDatabaseHas('approval_histories', [
            'modul' => 'spj',
            'reference_id' => $spj->id,
            'status' => \App\Enums\ApprovalStatus::Revisi->value,
            'acted_by' => $verifikator->id,
        ]);

        // 3. Tercatat di audit_logs
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'spj',
            'aksi' => 'revisi',
            'user_id' => $verifikator->id,
        ]);

        // 4. Notifikasi internal dibuat untuk pemilik SPJ
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $pegawai->id,
        ]);
        $this->assertCount(1, $pegawai->unreadNotifications);
        $notifData = $pegawai->unreadNotifications->first()->data;
        $this->assertEquals('999/SPJ/BPS/10/2026', $notifData['nomor_spj']);
        $this->assertEquals('perlu_revisi', $notifData['status_baru']);
    }

    public function test_dokumen_spj_bersifat_privat_dan_hanya_dapat_diunduh_oleh_pihak_berwenang(): void
    {
        $pegawaiA = User::factory()->create(['role' => Role::Pegawai]);
        $pegawaiB = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $spj = Spj::factory()->create([
            'agenda_id' => $agendaA->id,
            'created_by' => $pegawaiA->id,
        ]);

        $filePath = 'spj/'.$spj->id.'/spt_privat.pdf';
        Storage::disk('dokumentasi')->put($filePath, 'konten file privat');

        $dokumen = SpjDokumen::create([
            'spj_id' => $spj->id,
            'jenis_dokumen' => 'Surat Tugas Perjalanan Dinas',
            'nama_file' => 'spt_privat.pdf',
            'path' => $filePath,
            'tipe_file' => 'application/pdf',
            'ukuran' => 1024,
            'is_required' => true,
        ]);

        // Tamu (guest) -> redirect login
        $this->get(route('spj.dokumen.download', [$spj, $dokumen]))
            ->assertRedirect(route('login'));

        // Pegawai B (bukan pemilik) -> 403 Forbidden
        $this->actingAs($pegawaiB)
            ->get(route('spj.dokumen.download', [$spj, $dokumen]))
            ->assertForbidden();

        // Pegawai A (pemilik) -> 200 OK
        $this->actingAs($pegawaiA)
            ->get(route('spj.dokumen.download', [$spj, $dokumen]))
            ->assertOk();

        // Verifikator -> 200 OK
        $this->actingAs($verifikator)
            ->get(route('spj.dokumen.download', [$spj, $dokumen]))
            ->assertOk();
    }

    public function test_dashboard_tracking_menghitung_statistik_dan_filter_dengan_benar(): void
    {
        $timStatistik = Tim::factory()->create(['nama' => 'Tim Statistik Sosial']);
        $pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'tim_id' => $timStatistik->id,
        ]);
        $adminKeuangan = User::factory()->withRole(Role::AdminKeuangan)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // Buat aneka SPJ
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_DRAFT,
            'created_by' => $pegawai->id,
        ]);
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_DIAJUKAN,
            'created_by' => $pegawai->id,
        ]);
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_PERLU_REVISI,
            'created_by' => $pegawai->id,
        ]);
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_DIVERIFIKASI,
            'created_by' => $pegawai->id,
        ]);
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_PROSES_PENCAIRAN,
            'created_by' => $pegawai->id,
        ]);
        Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'status' => Spj::STATUS_DICAIRKAN,
            'total_disetujui' => 2000000,
            'created_by' => $pegawai->id,
        ]);

        // Buka dashboard tracking sebagai Admin Keuangan
        $response = $this->actingAs($adminKeuangan)->get(route('spj.tracking'));
        $response->assertOk();
        $response->assertSee('Dashboard Pelacakan SPJ (Tracking)');
        $response->assertSee('SPJ Draft');
        $response->assertSee('SPJ Diajukan');
        $response->assertSee('Perlu Revisi');
        $response->assertSee('Diverifikasi');
        $response->assertSee('Pencairan');
        $response->assertSee('SPJ Dicairkan');

        // Uji filter per tim
        $responseFilterTim = $this->actingAs($adminKeuangan)->get(route('spj.tracking', ['tim_id' => $timStatistik->id]));
        $responseFilterTim->assertOk();
    }

    public function test_notifikasi_dapat_dibaca_dan_ditandai_semua_dibaca(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $verifikator = User::factory()->withRole(Role::Verifikator)->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $spj = Spj::factory()->diajukan()->create([
            'agenda_id' => $agenda->id,
            'created_by' => $pegawai->id,
        ]);

        // Verifikator memicu notifikasi
        $this->actingAs($verifikator)->post(route('spj.update-status', $spj), [
            'status' => Spj::STATUS_PERLU_REVISI,
            'catatan' => 'Perbaiki lampiran',
        ]);

        $this->assertEquals(1, $pegawai->unreadNotifications()->count());
        $notif = $pegawai->unreadNotifications()->first();

        // Pegawai membuka daftar notifikasi
        $this->actingAs($pegawai)->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Perbaiki lampiran');

        // Tandai dibaca
        $this->actingAs($pegawai)->post(route('notifications.read', $notif->id))
            ->assertRedirect(route('spj.show', $spj));

        $this->assertEquals(0, $pegawai->unreadNotifications()->count());
    }
}
