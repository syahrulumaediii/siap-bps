<?php

namespace Tests\Feature\Cuti;

use App\Enums\Role;
use App\Models\Cuti;
use App\Models\Tim;
use App\Models\User;
use App\Notifications\CutiStatusNotification;
use App\Notifications\PengajuanCutiNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationDeliveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifikasi_cuti_masuk_ke_database_secara_langsung_tanpa_antrean(): void
    {
        $kepala = User::factory()->create([
            'role' => Role::Pegawai->value,
            'is_active' => true,
        ]);

        $tim = Tim::factory()->create([
            'kepala_tim_id' => $kepala->id,
        ]);

        $pegawai = User::factory()->create([
            'role' => Role::Pegawai->value,
            'tim_id' => $tim->id,
            'is_active' => true,
        ]);

        $this->assertSame(0, $kepala->unreadNotifications()->count());
        $this->assertSame(0, $pegawai->unreadNotifications()->count());

        // 1. Pegawai ajukan cuti
        $response = $this->actingAs($pegawai)->post(route('cuti-saya.store'), [
            'jenis_cuti' => 'Cuti Tahunan',
            'tanggal_mulai' => now()->addDays(5)->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(7)->format('Y-m-d'),
            'keterangan' => 'Liburan keluarga',
        ]);

        $response->assertRedirect(route('cuti-saya.index'));

        // Pastikan langsung masuk ke lonceng notifikasi Kepala Tim
        $kepala->refresh();
        $this->assertSame(1, $kepala->unreadNotifications()->count());
        $notifKepala = $kepala->unreadNotifications()->first();
        $this->assertSame('pengajuan_cuti', $notifKepala->data['tipe']);
        $this->assertStringContainsString($pegawai->name, $notifKepala->data['pesan']);

        $cuti = Cuti::where('user_id', $pegawai->id)->latest()->first();

        // 2. Kepala Tim ACC cuti
        $accResponse = $this->actingAs($kepala)->post(route('persetujuan-cuti.setujui', $cuti));
        $accResponse->assertRedirect();

        // Pastikan langsung masuk ke lonceng notifikasi Pegawai
        $pegawai->refresh();
        $this->assertSame(1, $pegawai->unreadNotifications()->count());
        $notifPegawai = $pegawai->unreadNotifications()->first();
        $this->assertSame('cuti_status', $notifPegawai->data['tipe']);
        $this->assertSame('disetujui', $notifPegawai->data['aksi']);
        $this->assertStringContainsString('disetujui', $notifPegawai->data['pesan']);
    }
}

