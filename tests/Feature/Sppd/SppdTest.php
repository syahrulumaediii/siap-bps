<?php

namespace Tests\Feature\Sppd;

use App\Enums\ApprovalStatus;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\AuditLog;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SppdTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
    }

    public function test_pegawai_hanya_dapat_melihat_sppd_miliknya_pada_daftar_dan_detail(): void
    {
        $pegawaiA = User::factory()->create();
        $pegawaiB = User::factory()->create();

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $agendaB = Agenda::factory()->create(['user_id' => $pegawaiB->id]);

        $sppdA = Sppd::factory()->withBiaya()->create([
            'agenda_id' => $agendaA->id,
            'user_id' => $pegawaiA->id,
            'created_by' => $pegawaiA->id,
            'maksud_perjalanan' => 'Perjalanan dinas Pegawai A',
        ]);

        $sppdB = Sppd::factory()->withBiaya()->create([
            'agenda_id' => $agendaB->id,
            'user_id' => $pegawaiB->id,
            'created_by' => $pegawaiB->id,
            'maksud_perjalanan' => 'Perjalanan dinas Pegawai B',
        ]);

        // Pegawai A buka daftar SPPD: hanya melihat SPPD A
        $responseIndex = $this->actingAs($pegawaiA)->get(route('sppd.index'));
        $responseIndex->assertOk();
        $responseIndex->assertSee('Perjalanan dinas Pegawai A');
        $responseIndex->assertDontSee('Perjalanan dinas Pegawai B');

        // Pegawai A buka detail SPPD A: berhasil
        $this->actingAs($pegawaiA)
            ->get(route('sppd.show', $sppdA))
            ->assertOk()
            ->assertSee($sppdA->nomor_sppd);

        // Pegawai A buka detail SPPD B: dilarang (403)
        $this->actingAs($pegawaiA)
            ->get(route('sppd.show', $sppdB))
            ->assertForbidden();

        // Admin dapat melihat seluruh SPPD
        $admin = User::factory()->admin()->create();
        $responseAdmin = $this->actingAs($admin)->get(route('sppd.index'));
        $responseAdmin->assertOk();
        $responseAdmin->assertSee('Perjalanan dinas Pegawai A');
        $responseAdmin->assertSee('Perjalanan dinas Pegawai B');
    }

    public function test_sppd_hanya_dapat_dibuat_dari_agenda_yang_diizinkan(): void
    {
        $pegawaiA = User::factory()->create();
        $pegawaiB = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $agendaA = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $agendaB = Agenda::factory()->create(['user_id' => $pegawaiB->id]);

        // 1. Pegawai A membuat SPPD dari agenda miliknya: berhasil
        $payloadA = [
            'agenda_id' => $agendaA->id,
            'user_id' => $pegawaiA->id,
            'kota_asal' => 'Sumber, Cirebon',
            'kota_tujuan' => 'Kecamatan Ciledug, Kabupaten Cirebon',
            'tanggal_berangkat' => $agendaA->tanggal_mulai->format('Y-m-d'),
            'tanggal_kembali' => $agendaA->tanggal_selesai->format('Y-m-d'),
            'alat_angkut' => 'Kendaraan Dinas',
            'maksud_perjalanan' => 'Koordinasi data statistik desa',
            'biaya' => [
                ['jenis_biaya' => 'Transport', 'volume' => 1, 'satuan' => 'PP', 'tarif' => 100000],
            ],
        ];

        $this->actingAs($pegawaiA)
            ->post(route('sppd.store'), $payloadA)
            ->assertRedirect();

        $this->assertDatabaseHas('sppd', [
            'agenda_id' => $agendaA->id,
            'user_id' => $pegawaiA->id,
            'kota_tujuan' => 'Kecamatan Ciledug, Kabupaten Cirebon',
        ]);

        // 2. Pegawai A mencoba membuat SPPD dari agenda Pegawai B: gagal
        $payloadB = [
            'agenda_id' => $agendaB->id,
            'user_id' => $pegawaiA->id,
            'kota_asal' => 'Sumber, Cirebon',
            'kota_tujuan' => 'Kecamatan Losari',
            'tanggal_berangkat' => $agendaB->tanggal_mulai->format('Y-m-d'),
            'tanggal_kembali' => $agendaB->tanggal_selesai->format('Y-m-d'),
            'maksud_perjalanan' => 'Mencoba ambil agenda orang lain',
        ];

        $responseForbidden = $this->actingAs($pegawaiA)->post(route('sppd.store'), $payloadB);
        $this->assertTrue(in_array($responseForbidden->status(), [302, 403], true));
        if ($responseForbidden->status() === 302) {
            $responseForbidden->assertSessionHasErrors('agenda_id');
        }

        // 3. Satu agenda tidak dapat memiliki lebih dari satu SPPD (duplikasi ditolak)
        $responseDuplicate = $this->actingAs($pegawaiA)->post(route('sppd.store'), $payloadA);
        $this->assertTrue(in_array($responseDuplicate->status(), [302, 403], true));
        if ($responseDuplicate->status() === 302) {
            $responseDuplicate->assertSessionHasErrors('agenda_id');
        }

        // 4. Admin dapat membuat SPPD untuk agenda siapa pun
        $agendaC = Agenda::factory()->create(['user_id' => $pegawaiB->id]);
        $payloadAdmin = [
            'agenda_id' => $agendaC->id,
            'user_id' => $pegawaiB->id,
            'kota_asal' => 'Sumber, Cirebon',
            'kota_tujuan' => 'Kecamatan Gebang',
            'tanggal_berangkat' => $agendaC->tanggal_mulai->format('Y-m-d'),
            'tanggal_kembali' => $agendaC->tanggal_selesai->format('Y-m-d'),
            'maksud_perjalanan' => 'Supervisi lapangan admin',
        ];

        $this->actingAs($admin)
            ->post(route('sppd.store'), $payloadAdmin)
            ->assertRedirect();

        $this->assertDatabaseHas('sppd', [
            'agenda_id' => $agendaC->id,
            'user_id' => $pegawaiB->id,
        ]);
    }

    public function test_total_biaya_sppd_dihitung_tepat(): void
    {
        $pegawai = User::factory()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
        ]);

        $biaya1 = SppdBiaya::query()->create([
            'sppd_id' => $sppd->id,
            'jenis_biaya' => 'Transport',
            'volume' => 2,
            'satuan' => 'Tiket',
            'tarif' => 175000,
        ]);

        $biaya2 = SppdBiaya::query()->create([
            'sppd_id' => $sppd->id,
            'jenis_biaya' => 'Uang Harian',
            'volume' => 3,
            'satuan' => 'OH',
            'tarif' => 150000,
        ]);

        // Kalkulasi per baris: volume x tarif
        $this->assertEquals(350000, (float) $biaya1->fresh()->jumlah);
        $this->assertEquals(450000, (float) $biaya2->fresh()->jumlah);

        // Kalkulasi total biaya SPPD: 350.000 + 450.000 = 800.000
        $this->assertEquals(800000, (float) $sppd->totalBiaya());
        $this->assertEquals('Rp 800.000', $sppd->totalBiayaFormatted());
    }

    public function test_status_workflow_sppd_berjalan_sesuai_urutan(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $pimpinan = User::factory()->pimpinan()->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->withBiaya()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'status' => ApprovalStatus::Draft,
        ]);

        $workflow = app(ApprovalWorkflowService::class);

        // 1. Pegawai mengajukan SPPD
        $this->actingAs($pegawai)
            ->post(route('sppd.ajukan', $sppd), ['catatan' => 'Mengajukan SPPD perjalanan dinas'])
            ->assertRedirect(route('sppd.show', $sppd));

        $sppd->refresh();
        $this->assertEquals(ApprovalStatus::Diajukan, $sppd->status);
        $this->assertNotNull($sppd->submitted_at);

        // 2. Verifikator memverifikasi SPPD (tahap 1 flow sppd)
        $this->actingAs($verifikator)
            ->post(route('panel.persetujuan.verifikasi', ['sppd', $sppd->id]), [
                'catatan' => 'Rincian anggaran telah diverifikasi',
            ])
            ->assertRedirect();

        $sppd->refresh();
        $this->assertEquals(ApprovalStatus::Diperiksa, $sppd->status);

        // 3. Pimpinan menyetujui SPPD (tahap akhir flow sppd)
        $this->actingAs($pimpinan)
            ->post(route('panel.persetujuan.setujui', ['sppd', $sppd->id]), [
                'catatan' => 'SPPD disetujui untuk diterbitkan',
            ])
            ->assertRedirect();

        $sppd->refresh();
        $this->assertEquals(ApprovalStatus::Disetujui, $sppd->status);
        $this->assertNotNull($sppd->approved_at);
    }

    public function test_persetujuan_sppd_tercatat_dalam_audit_log_dan_approval_history(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);
        $sppd = Sppd::factory()->withBiaya()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'status' => ApprovalStatus::Draft,
        ]);

        $workflow = app(ApprovalWorkflowService::class);

        // Ajukan
        $workflow->submit('sppd', $sppd, $pegawai, 'Catatan pengajuan SPPD');

        $this->assertDatabaseHas('approval_histories', [
            'modul' => 'sppd',
            'reference_id' => $sppd->id,
            'status' => 'diajukan',
            'catatan' => 'Catatan pengajuan SPPD',
            'acted_by' => $pegawai->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'approval',
            'aksi' => 'submit',
            'user_id' => $pegawai->id,
        ]);

        // Verifikasi
        $workflow->proses('sppd', $sppd, $verifikator, 'Catatan verifikasi selesai');

        $this->assertDatabaseHas('approval_histories', [
            'modul' => 'sppd',
            'reference_id' => $sppd->id,
            'status' => 'diperiksa',
            'catatan' => 'Catatan verifikasi selesai',
            'acted_by' => $verifikator->id,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'approval',
            'aksi' => 'verifikasi',
            'user_id' => $verifikator->id,
        ]);
    }

    public function test_dokumen_word_sppd_dapat_diunduh_oleh_pihak_berwenang(): void
    {
        $pegawaiA = User::factory()->create();
        $pegawaiB = User::factory()->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawaiA->id]);
        $sppd = Sppd::factory()->withBiaya()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawaiA->id,
            'nomor_sppd' => '099/SPPD/3209/2026',
        ]);

        // 1. Pegawai A (pemilik) dapat mengunduh dokumen Word
        $responseA = $this->actingAs($pegawaiA)->get(route('sppd.unduh-word', $sppd));
        $responseA->assertOk();
        $responseA->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        // 2. Pegawai B (orang lain tanpa akses) dilarang mengunduh (403)
        $responseB = $this->actingAs($pegawaiB)->get(route('sppd.unduh-word', $sppd));
        $responseB->assertForbidden();

        // 3. Admin dapat mengunduh dokumen Word
        $admin = User::factory()->admin()->create();
        $responseAdmin = $this->actingAs($admin)->get(route('sppd.unduh-word', $sppd));
        $responseAdmin->assertOk();
    }

    public function test_peringatan_rentang_tanggal_sppd_dan_agenda(): void
    {
        $pegawai = User::factory()->create();
        $agenda = Agenda::factory()->create([
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2026-10-15',
            'tanggal_selesai' => '2026-10-17',
        ]);

        // SPPD dalam rentang agenda: tidak ada peringatan
        $sppdValid = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'tanggal_berangkat' => '2026-10-15',
            'tanggal_kembali' => '2026-10-16',
        ]);
        $this->assertTrue($sppdValid->isRentangSesuaiAgenda());
        $this->assertNull($sppdValid->pesanPeringatanRentang());

        // SPPD di luar rentang agenda: terdeteksi berbeda
        $sppdInvalid = Sppd::factory()->make([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
            'tanggal_berangkat' => '2026-10-14',
            'tanggal_kembali' => '2026-10-18',
        ]);
        $sppdInvalid->setRelation('agenda', $agenda);

        $this->assertFalse($sppdInvalid->isRentangSesuaiAgenda());
        $this->assertStringContainsString('Peringatan: Tanggal pelaksanaan SPPD', $sppdInvalid->pesanPeringatanRentang());
    }

    public function test_tombol_sppd_pada_detail_agenda(): void
    {
        $pegawai = User::factory()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // Sebelum ada SPPD: muncul tombol Buat SPPD
        $response1 = $this->actingAs($pegawai)->get(route('agenda.show', $agenda));
        $response1->assertOk();
        $response1->assertSee('Buat SPPD');

        // Buat SPPD untuk agenda ini
        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $pegawai->id,
        ]);

        // Setelah ada SPPD: muncul tombol Lihat SPPD
        $response2 = $this->actingAs($pegawai)->get(route('agenda.show', $agenda));
        $response2->assertOk();
        $response2->assertSee('Lihat SPPD');
    }
}
