<?php

namespace Tests\Feature\Cuti;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KepalaTimApprovalTest extends TestCase
{
    use RefreshDatabase;

    private Tim $tim;
    private User $kepalaTim;
    private User $anggotaTim;

    protected function setUp(): void
    {
        parent::setUp();

        $this->kepalaTim = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Budi Kepala Tim',
        ]);

        $this->tim = Tim::factory()->create([
            'kode' => 'ipds',
            'nama' => 'Tim IPDS',
            'kepala_tim_id' => $this->kepalaTim->id,
        ]);

        $this->anggotaTim = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'name' => 'Siti Anggota Tim',
            'tim_id' => $this->tim->id,
        ]);
    }

    public function test_pegawai_dapat_mengajukan_cuti_dengan_status_menunggu(): void
    {
        $response = $this->actingAs($this->anggotaTim)->post(route('cuti-saya.store'), [
            'tanggal_mulai' => '2026-11-20',
            'tanggal_selesai' => '2026-11-22',
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => 'Keperluan keluarga',
        ]);

        $response
            ->assertRedirect(route('cuti-saya.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cuti', [
            'user_id' => $this->anggotaTim->id,
            'tanggal_mulai' => '2026-11-20',
            'tanggal_selesai' => '2026-11-22',
            'jenis_cuti' => 'Cuti Tahunan',
            'status' => Cuti::STATUS_MENUNGGU,
        ]);
    }

    public function test_pengajuan_cuti_gagal_jika_jadwal_bentrok(): void
    {
        // Buat cuti yang sudah disetujui pada tanggal 2026-11-20 s.d 2026-11-22
        Cuti::factory()->create([
            'user_id' => $this->anggotaTim->id,
            'tanggal_mulai' => '2026-11-20',
            'tanggal_selesai' => '2026-11-22',
            'status' => Cuti::STATUS_DISETUJUI,
        ]);

        $response = $this->actingAs($this->anggotaTim)
            ->from(route('cuti-saya.create'))
            ->post(route('cuti-saya.store'), [
                'tanggal_mulai' => '2026-11-21',
                'tanggal_selesai' => '2026-11-23',
                'jenis_cuti' => 'Cuti Tahunan',
                'keterangan' => 'Bentrok jadwal',
            ]);

        $response
            ->assertRedirect(route('cuti-saya.create'))
            ->assertSessionHasErrors('tanggal_mulai');
    }

    public function test_kepala_tim_dapat_melihat_pengajuan_cuti_anggota_timnya(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->anggotaTim->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($this->kepalaTim)->get(route('persetujuan-cuti.index'));

        $response
            ->assertOk()
            ->assertSee($this->anggotaTim->name)
            ->assertSee('Perlu ACC');
    }

    public function test_kepala_tim_dapat_meng_acc_cuti(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->anggotaTim->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($this->kepalaTim)
            ->post(route('persetujuan-cuti.setujui', $cuti));

        $response
            ->assertRedirect()
            ->assertSessionHas('success');

        $cutiSegar = $cuti->fresh();
        $this->assertTrue($cutiSegar->isDisetujui());
        $this->assertSame($this->kepalaTim->id, $cutiSegar->disetujui_oleh);
        $this->assertNotNull($cutiSegar->disetujui_pada);
    }

    public function test_kepala_tim_dapat_menolak_cuti_dengan_alasan(): void
    {
        $cuti = Cuti::factory()->create([
            'user_id' => $this->anggotaTim->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($this->kepalaTim)
            ->post(route('persetujuan-cuti.tolak', $cuti), [
                'catatan_penolakan' => 'Ada beban kerja mendesak minggu ini.',
            ]);

        $response
            ->assertRedirect()
            ->assertSessionHas('success');

        $cutiSegar = $cuti->fresh();
        $this->assertTrue($cutiSegar->isDitolak());
        $this->assertSame('Ada beban kerja mendesak minggu ini.', $cutiSegar->catatan_penolakan);
    }

    public function test_pegawai_biasa_bukan_kepala_tim_tidak_dapat_mengakses_persetujuan_cuti(): void
    {
        $response = $this->actingAs($this->anggotaTim)->get(route('persetujuan-cuti.index'));
        $response->assertForbidden();
    }

    public function test_kepala_tim_tidak_dapat_menyetujui_cuti_dirinya_sendiri(): void
    {
        $cutiKepalaTim = Cuti::factory()->create([
            'user_id' => $this->kepalaTim->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($this->kepalaTim)
            ->post(route('persetujuan-cuti.setujui', $cutiKepalaTim));

        $response->assertForbidden();
    }

    public function test_pimpinan_dapat_menyetujui_cuti_kepala_tim(): void
    {
        $pimpinan = User::factory()->create([
            'role' => Role::Pimpinan,
            'is_active' => true,
            'name' => 'Kepala BPS',
        ]);

        $cutiKepalaTim = Cuti::factory()->create([
            'user_id' => $this->kepalaTim->id,
            'status' => Cuti::STATUS_MENUNGGU,
        ]);

        $response = $this->actingAs($pimpinan)
            ->post(route('persetujuan-cuti.setujui', $cutiKepalaTim));

        $response->assertRedirect()->assertSessionHas('success');

        $cutiSegar = $cutiKepalaTim->fresh();
        $this->assertTrue($cutiSegar->isDisetujui());
        $this->assertSame($pimpinan->id, $cutiSegar->disetujui_oleh);
    }
}

