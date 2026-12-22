<?php

namespace Tests\Feature\Notification;

use App\Contracts\WhatsAppGatewayInterface;
use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\Agenda;
use App\Models\AuditLog;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\PreferensiNotifikasi;
use App\Models\Tim;
use App\Models\User;
use App\Notifications\AgendaChangedNotification;
use App\Notifications\CutiStatusNotification;
use App\Services\WhatsApp\Drivers\FakeWhatsAppGateway;
use App\Services\WhatsApp\WhatsAppNotificationService;
use Carbon\Carbon;
use Database\Seeders\ApprovalFlowSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $pegawaiA;

    protected User $pegawaiB;

    protected Tim $tim;

    protected Kegiatan $kegiatan;

    protected Kecamatan $kecamatan;

    protected JenisKepentingan $jenisKepentingan;

    protected FakeWhatsAppGateway $fakeWhatsApp;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(ApprovalFlowSeeder::class);

        $this->fakeWhatsApp = new FakeWhatsAppGateway();
        $this->app->instance(WhatsAppGatewayInterface::class, $this->fakeWhatsApp);

        $this->tim = Tim::factory()->create();
        $this->kecamatan = Kecamatan::factory()->create();
        $this->jenisKepentingan = JenisKepentingan::factory()->create();

        $this->admin = User::factory()->create([
            'role' => Role::Admin,
            'email' => 'admin@bps.go.id',
            'no_whatsapp' => '081234567890',
        ]);

        $this->pegawaiA = User::factory()->create([
            'role' => Role::Pegawai,
            'email' => 'pegawai.a@bps.go.id',
            'no_whatsapp' => '081298765432',
        ]);

        $this->pegawaiB = User::factory()->create([
            'role' => Role::Pegawai,
            'email' => 'pegawai.b@bps.go.id',
            'no_whatsapp' => '081311223344',
        ]);

        $this->kegiatan = Kegiatan::factory()->create(['tim_id' => $this->tim->id]);
    }

    /**
     * Test notifikasi internal dibuat saat admin membuat agenda untuk pegawai.
     */
    public function test_admin_membuat_agenda_memicu_notifikasi_internal_ke_pegawai(): void
    {
        $payload = [
            'user_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => Carbon::now()->addDays(3)->toDateString(),
            'tanggal_selesai' => Carbon::now()->addDays(4)->toDateString(),
            'no_surat_tugas' => 'ST/NOTIF/001',
            'keterangan' => 'Penugasan lapangan dari admin',
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.agenda.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->pegawaiA->id,
            'notifiable_type' => User::class,
            'type' => AgendaChangedNotification::class,
        ]);

        $notif = $this->pegawaiA->notifications()->first();
        $this->assertNotNull($notif);
        $this->assertSame('dibuat', $notif->data['aksi']);
    }

    /**
     * Test notifikasi internal dibuat saat admin membuat data cuti pegawai.
     */
    public function test_admin_mencatat_cuti_memicu_notifikasi_ke_pegawai(): void
    {
        $payload = [
            'user_id' => $this->pegawaiA->id,
            'tanggal_mulai' => Carbon::now()->addDays(10)->toDateString(),
            'tanggal_selesai' => Carbon::now()->addDays(12)->toDateString(),
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => 'Cuti keluarga tahunan',
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.cuti.store'), $payload)
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->pegawaiA->id,
            'type' => CutiStatusNotification::class,
        ]);
    }
    
    /**
     * Test pengguna hanya dapat melihat dan membaca notifikasi miliknya sendiri.
     */
    public function test_pengguna_hanya_melihat_dan_mengakses_notifikasi_miliknya(): void
    {
        $agendaA = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $agendaB = Agenda::factory()->create(['user_id' => $this->pegawaiB->id]);

        $this->pegawaiA->notify(new AgendaChangedNotification($agendaA, 'dibuat'));
        $this->pegawaiB->notify(new AgendaChangedNotification($agendaB, 'dibuat'));

        $notifA = $this->pegawaiA->notifications()->first();
        $notifB = $this->pegawaiB->notifications()->first();

        // Pegawai A melihat daftarnya
        $response = $this->actingAs($this->pegawaiA)->get(route('notifications.index'));
        $response->assertOk();
        $response->assertSee($agendaA->kegiatan?->nama);
        $response->assertDontSee($agendaB->kegiatan?->nama);

        // Pegawai A tidak dapat menandai dibaca notifikasi milik Pegawai B (404 / ModelNotFound)
        $this->actingAs($this->pegawaiA)
            ->post(route('notifications.read', $notifB->id))
            ->assertNotFound();

        // Pegawai A sukses menandai notifikasi miliknya dibaca
        $this->actingAs($this->pegawaiA)
            ->post(route('notifications.read', $notifA->id))
            ->assertRedirect();

        $this->assertNotNull($notifA->fresh()->read_at);

        // Tandai semua dibaca
        $this->actingAs($this->pegawaiB)
            ->post(route('notifications.read-all'))
            ->assertRedirect();

        $this->assertNotNull($notifB->fresh()->read_at);
    }

    /**
     * Test saluran Email aktif ketika preferensi email diaktifkan oleh pengguna.
     */
    public function test_email_dikirim_saat_preferensi_email_diaktifkan(): void
    {
        Notification::fake();

        // Aktifkan preferensi email untuk Pegawai A
        $this->pegawaiA->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $this->pegawaiA->id],
            [
                'internal_enabled' => true,
                'email_enabled' => true,
                'agenda_enabled' => true,
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $notif = new AgendaChangedNotification($agenda, 'dibuat');

        $this->pegawaiA->notify($notif);

        Notification::assertSentTo(
            $this->pegawaiA,
            AgendaChangedNotification::class,
            function ($notification, $channels) {
                return in_array('mail', $channels, true) && in_array('database', $channels, true);
            }
        );
    }

    /**
     * Test email tidak dikirim jika preferensi email pengguna tidak diaktifkan.
     */
    public function test_email_tidak_dikirim_jika_preferensi_email_mati(): void
    {
        Notification::fake();

        // Preferensi email dinonaktifkan
        $this->pegawaiA->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $this->pegawaiA->id],
            [
                'email_enabled' => false,
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $this->pegawaiA->notify(new AgendaChangedNotification($agenda, 'dibuat'));

        Notification::assertSentTo(
            $this->pegawaiA,
            AgendaChangedNotification::class,
            function ($notification, $channels) {
                return ! in_array('mail', $channels, true);
            }
        );
    }

    /**
     * Test pengiriman notifikasi WhatsApp dengan gateway fake.
     */
    public function test_whatsapp_dikirim_saat_seluruh_syarat_terpenuhi(): void
    {
        config(['services.whatsapp.enabled' => true]);

        // Aktifkan preferensi WhatsApp
        $this->pegawaiA->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $this->pegawaiA->id],
            [
                'whatsapp_enabled' => true,
                'agenda_enabled' => true,
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $this->pegawaiA->notify(new AgendaChangedNotification($agenda, 'dibuat'));

        // Cek pengiriman ke FakeWhatsAppGateway
        $this->assertGreaterThan(0, $this->fakeWhatsApp->count());
        $this->assertTrue($this->fakeWhatsApp->hasSentTo('6281298765432'));

        // Cek pencatatan audit log
        $this->assertDatabaseHas('audit_logs', [
            'modul' => 'notifikasi',
            'aksi' => 'kirim whatsapp',
        ]);
    }

    /**
     * Test WhatsApp tidak dikirim jika WHATSAPP_ENABLED = false.
     */
    public function test_whatsapp_tidak_dikirim_jika_fitur_dinonaktifkan_global(): void
    {
        config(['services.whatsapp.enabled' => false]);

        $this->pegawaiA->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $this->pegawaiA->id],
            [
                'whatsapp_enabled' => true,
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $this->pegawaiA->notify(new AgendaChangedNotification($agenda, 'dibuat'));

        $this->assertSame(0, $this->fakeWhatsApp->count());
    }

    /**
     * Test WhatsApp tidak dikirim jika nomor telepon pegawai tidak valid atau kosong.
     */
    public function test_whatsapp_tidak_dikirim_jika_nomor_telepon_kosong_atau_tidak_valid(): void
    {
        config(['services.whatsapp.enabled' => true]);

        $pegawaiTanpaNomor = User::factory()->create([
            'no_whatsapp' => null,
        ]);

        $pegawaiTanpaNomor->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $pegawaiTanpaNomor->id],
            [
                'whatsapp_enabled' => true,
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $pegawaiTanpaNomor->id]);
        $pegawaiTanpaNomor->notify(new AgendaChangedNotification($agenda, 'dibuat'));

        $this->assertSame(0, $this->fakeWhatsApp->count());
    }

    /**
     * Test WhatsApp tidak dikirim jika pengguna menonaktifkan kategori terkait (misal agenda_enabled = false).
     */
    public function test_whatsapp_tidak_dikirim_jika_kategori_modul_dinonaktifkan(): void
    {
        config(['services.whatsapp.enabled' => true]);

        $this->pegawaiA->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $this->pegawaiA->id],
            [
                'whatsapp_enabled' => true,
                'agenda_enabled' => false, // agenda dimatikan
            ]
        );

        $agenda = Agenda::factory()->create(['user_id' => $this->pegawaiA->id]);
        $this->pegawaiA->notify(new AgendaChangedNotification($agenda, 'dibuat'));

        $this->assertSame(0, $this->fakeWhatsApp->count());
    }

    /**
     * Test pembaruan preferensi notifikasi dan kontak melalui halaman profil.
     */
    public function test_pembaruan_kontak_dan_preferensi_notifikasi_melalui_profil(): void
    {
        $payload = [
            'email' => 'andi.stat@bps.go.id',
            'no_whatsapp' => '082199887766',
            'internal_enabled' => '1',
            'email_enabled' => '1',
            'whatsapp_enabled' => '1',
            'agenda_enabled' => '1',
            'cuti_enabled' => '1',
            'sppd_enabled' => '1',
            'spj_enabled' => '0',
            'surat_enabled' => '1',
        ];

        $this->actingAs($this->pegawaiA)
            ->patch(route('profile.update'), $payload)
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $this->assertSame('andi.stat@bps.go.id', $this->pegawaiA->fresh()->email);
        $this->assertSame('082199887766', $this->pegawaiA->fresh()->no_whatsapp);

        $pref = $this->pegawaiA->preferensiNotifikasi()->first();
        $this->assertTrue((bool) $pref->email_enabled);
        $this->assertTrue((bool) $pref->whatsapp_enabled);
        $this->assertFalse((bool) $pref->spj_enabled);
    }

    /**
     * Test validasi profil menolak nomor WhatsApp tidak berformat Indonesia.
     */
    public function test_profil_menolak_nomor_whatsapp_tidak_valid(): void
    {
        $payload = [
            'email' => 'valid@bps.go.id',
            'no_whatsapp' => '123456', // Tidak sesuai format nomor ponsel Indonesia
        ];

        $this->actingAs($this->pegawaiA)
            ->patch(route('profile.update'), $payload)
            ->assertSessionHasErrors(['no_whatsapp']);
    }
}
