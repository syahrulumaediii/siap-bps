<?php

namespace Tests\Feature\Approval;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ApprovalWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private ApprovalWorkflowService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);
        $this->service = app(ApprovalWorkflowService::class);
    }

    public function test_alur_lengkap_pengajuan_sampai_disetujui(): void
    {
        $flow = \App\Models\ApprovalFlow::query()->where('modul', 'agenda')->first();
        $flow->steps()->delete();
        $flow->steps()->create(['urutan' => 1, 'role_penyetuju' => Role::Admin, 'nama_tahap' => 'Tahap Verifikasi', 'is_required' => true]);
        $flow->steps()->create(['urutan' => 2, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan', 'is_required' => true]);

        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $pimpinan = User::factory()->pimpinan()->create();

        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // Status awal adalah Draft
        $this->assertEquals(ApprovalStatus::Draft, $this->service->getStatusSaatIni('agenda', $agenda));

        // 1. Submit (Pegawai mengajukan dokumen)
        $history1 = $this->service->submit('agenda', $agenda, $pegawai, 'Mengajukan surat tugas dan agenda');
        $this->assertEquals(ApprovalStatus::Diajukan, $history1->status);
        $this->assertEquals(ApprovalStatus::Diajukan, $this->service->getStatusSaatIni('agenda', $agenda));

        // Audit log tercatat
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'approval',
            'aksi' => 'submit',
            'user_id' => $pegawai->id,
        ]);

        // 2. Verifikasi oleh Verifikator (Tahap 1)
        $history2 = $this->service->proses('agenda', $agenda, $verifikator, 'Dokumen lengkap dan valid');
        $this->assertEquals(ApprovalStatus::Diperiksa, $history2->status);
        $this->assertEquals(ApprovalStatus::Diperiksa, $this->service->getStatusSaatIni('agenda', $agenda));

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'approval',
            'aksi' => 'verifikasi',
            'user_id' => $verifikator->id,
        ]);

        // 3. Persetujuan oleh Pimpinan (Tahap 2 - tahap akhir)
        $history3 = $this->service->setujui('agenda', $agenda, $pimpinan, 'Disetujui untuk dilaksanakan');
        $this->assertEquals(ApprovalStatus::Disetujui, $history3->status);
        $this->assertEquals(ApprovalStatus::Disetujui, $this->service->getStatusSaatIni('agenda', $agenda));

        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'approval',
            'aksi' => 'setujui',
            'user_id' => $pimpinan->id,
        ]);

        // Pastikan seluruh riwayat tersimpan berurutan
        $riwayat = $this->service->getRiwayat('agenda', $agenda);
        $this->assertCount(3, $riwayat);
    }

    public function test_pegawai_tidak_dapat_menyetujui_dokumen_sendiri(): void
    {
        // Pimpinan membuat agenda miliknya sendiri
        $pimpinan = User::factory()->pimpinan()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pimpinan->id]);

        $this->service->submit('agenda', $agenda, $pimpinan, 'Pengajuan sendiri');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Anda tidak dapat menyetujui dokumen milik sendiri.');

        $this->service->setujui('agenda', $agenda, $pimpinan, 'Mencoba setujui sendiri');
    }

    public function test_dokumen_tidak_dapat_meloncat_status(): void
    {
        $pegawai = User::factory()->create();
        $pimpinan = User::factory()->pimpinan()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // Mencoba langsung menyetujui saat status masih draft
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Dokumen tidak dapat disetujui dari status Draft.');

        $this->service->setujui('agenda', $agenda, $pimpinan, 'Loncat persetujuan');
    }

    public function test_dokumen_ditolak_wajib_mempunyai_catatan(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $this->service->submit('agenda', $agenda, $pegawai, 'Mengajukan dokumen');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Catatan penolakan wajib diisi.');

        $this->service->tolak('agenda', $agenda, $verifikator, '');
    }

    public function test_dokumen_revisi_wajib_mempunyai_catatan(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $this->service->submit('agenda', $agenda, $pegawai, 'Mengajukan dokumen');

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Catatan revisi wajib diisi.');

        $this->service->kembalikanUntukRevisi('agenda', $agenda, $verifikator, '   ');
    }

    public function test_alur_revisi_dan_pengajuan_ulang(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $this->service->submit('agenda', $agenda, $pegawai, 'Pengajuan awal');
        $this->service->kembalikanUntukRevisi('agenda', $agenda, $verifikator, 'Perbaiki nomor surat tugas.');

        $this->assertEquals(ApprovalStatus::Revisi, $this->service->getStatusSaatIni('agenda', $agenda));

        // Pegawai mengajukan kembali setelah diperbaiki
        $this->service->submit('agenda', $agenda, $pegawai, 'Sudah diperbaiki.');
        $this->assertEquals(ApprovalStatus::Diajukan, $this->service->getStatusSaatIni('agenda', $agenda));
    }

    public function test_riwayat_persetujuan_tidak_dapat_diubah_pengguna_biasa(): void
    {
        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $this->service->submit('agenda', $agenda, $pegawai, 'Pengajuan');
        $history = ApprovalHistory::query()->firstOrFail();

        // Verifikasi tidak ada rute update / delete untuk approval history (Method Not Allowed)
        $responsePut = $this->actingAs($pegawai)->put("/panel/persetujuan/agenda/{$agenda->id}", [
            'status' => 'disetujui',
        ]);
        $this->assertTrue(in_array($responsePut->status(), [404, 405], true));

        $responseDelete = $this->actingAs($pegawai)->delete("/panel/persetujuan/agenda/{$agenda->id}");
        $this->assertTrue(in_array($responseDelete->status(), [404, 405], true));

        // Data di DB tetap utuh
        $this->assertDatabaseHas('approval_histories', [
            'id' => $history->id,
            'status' => 'diajukan',
        ]);
    }

    public function test_endpoint_persetujuan_http(): void
    {
        $flow = \App\Models\ApprovalFlow::query()->where('modul', 'agenda')->first();
        $flow->steps()->delete();
        $flow->steps()->create(['urutan' => 1, 'role_penyetuju' => Role::Admin, 'nama_tahap' => 'Tahap Verifikasi', 'is_required' => true]);
        $flow->steps()->create(['urutan' => 2, 'role_penyetuju' => Role::Pimpinan, 'nama_tahap' => 'Persetujuan Pimpinan', 'is_required' => true]);

        $pegawai = User::factory()->create();
        $verifikator = User::factory()->verifikator()->create();
        $pimpinan = User::factory()->pimpinan()->create();
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // 1. Pegawai ajukan lewat route agenda.persetujuan.ajukan
        $this->actingAs($pegawai)
            ->post(route('agenda.persetujuan.ajukan', $agenda), [
                'catatan' => 'Mohon diverifikasi.',
            ])
            ->assertRedirect();

        $this->assertEquals(ApprovalStatus::Diajukan, $this->service->getStatusSaatIni('agenda', $agenda));

        // 2. Verifikator buka halaman show detail di panel
        $this->actingAs($verifikator)
            ->get(route('panel.persetujuan.show', ['agenda', $agenda->id]))
            ->assertOk()
            ->assertSee('Detail Persetujuan Agenda')
            ->assertSee('Diajukan');

        // 3. Verifikator verifikasi lewat route panel.persetujuan.verifikasi
        $this->actingAs($verifikator)
            ->post(route('panel.persetujuan.verifikasi', ['agenda', $agenda->id]), [
                'catatan' => 'Verifikasi selesai.',
            ])
            ->assertRedirect(route('panel.persetujuan.show', ['agenda', $agenda->id]));

        $this->assertEquals(ApprovalStatus::Diperiksa, $this->service->getStatusSaatIni('agenda', $agenda));

        // 4. Pimpinan menyetujui lewat route panel.persetujuan.setujui
        $this->actingAs($pimpinan)
            ->post(route('panel.persetujuan.setujui', ['agenda', $agenda->id]), [
                'catatan' => 'Dokumen disetujui.',
            ])
            ->assertRedirect(route('panel.persetujuan.show', ['agenda', $agenda->id]));

        $this->assertEquals(ApprovalStatus::Disetujui, $this->service->getStatusSaatIni('agenda', $agenda));
    }

    public function test_admin_dapat_mengatur_alur_persetujuan(): void
    {
        $admin = User::factory()->admin()->create();
        $flow = \App\Models\ApprovalFlow::query()->where('modul', 'agenda')->with('steps')->firstOrFail();
        $step = $flow->steps->first();

        // 1. Admin buka halaman alur persetujuan
        $this->actingAs($admin)
            ->get(route('admin.persetujuan.flows.index'))
            ->assertOk()
            ->assertSee('Alur Persetujuan')
            ->assertSee($flow->nama);

        // 2. Admin buka edit alur
        $this->actingAs($admin)
            ->get(route('admin.persetujuan.flows.edit', $flow))
            ->assertOk()
            ->assertSee('Ubah Alur Persetujuan');

        // 3. Admin simpan perubahan alur
        $payload = [
            'nama' => 'Alur Persetujuan Agenda Terpadu',
            'is_active' => '1',
            'steps' => [
                $step->id => [
                    'nama_tahap' => 'Tahap Verifikasi Awal',
                    'role_penyetuju' => Role::Admin->value,
                    'is_required' => '1',
                ],
            ],
        ];

        $this->actingAs($admin)
            ->put(route('admin.persetujuan.flows.update', $flow), $payload)
            ->assertRedirect(route('admin.persetujuan.flows.index'));

        $this->assertEquals('Alur Persetujuan Agenda Terpadu', $flow->fresh()->nama);
        $this->assertEquals('Tahap Verifikasi Awal', $step->fresh()->nama_tahap);
    }

    public function test_pegawai_tidak_dapat_mengatur_alur_persetujuan(): void
    {
        $pegawai = User::factory()->create();
        $flow = \App\Models\ApprovalFlow::query()->firstOrFail();

        $this->actingAs($pegawai)
            ->get(route('admin.persetujuan.flows.index'))
            ->assertForbidden();

        $this->actingAs($pegawai)
            ->get(route('admin.persetujuan.flows.edit', $flow))
            ->assertForbidden();
    }
}
