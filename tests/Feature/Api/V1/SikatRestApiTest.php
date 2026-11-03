<?php

namespace Tests\Feature\Api\V1;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Models\Agenda;
use App\Models\ApprovalFlow;
use App\Models\ApprovalFlowStep;
use App\Models\Cuti;
use App\Models\Disposisi;
use App\Models\Dokumentasi;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Spj;
use App\Models\SpjDokumen;
use App\Models\Sppd;
use App\Models\Surat;
use App\Models\User;
use App\Notifications\AgendaChangedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SikatRestApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $pegawaiA;

    private User $pegawaiB;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'nip' => '198501012010011001',
            'password' => bcrypt('password123'),
        ]);

        $this->pegawaiA = User::factory()->create([
            'nip' => '199002022015021002',
            'name' => 'Pegawai Satu',
            'role' => Role::Pegawai,
            'is_active' => true,
            'password' => bcrypt('password123'),
        ]);

        $this->pegawaiB = User::factory()->create([
            'nip' => '199203032018032003',
            'name' => 'Pegawai Dua',
            'role' => Role::Pegawai,
            'is_active' => true,
            'password' => bcrypt('password123'),
        ]);

        $this->kegiatan = Kegiatan::factory()->create([
            'nama' => 'Survei Sosial Ekonomi Nasional',
            'kode' => 'SUSENAS',
            'warna' => '#2563EB',
            'is_active' => true,
        ]);

        $this->jenisKepentingan = JenisKepentingan::factory()->create([
            'nama' => 'Pencacahan Lapangan',
            'is_active' => true,
        ]);

        $this->kecamatan = Kecamatan::factory()->create([
            'nama' => 'Sumber',
        ]);
    }

    /**
     * 1. Test login API berhasil dengan NIP dan password valid serta gagal jika kredensial salah.
     */
    public function test_login_api_berhasil_dan_gagal(): void
    {
        // Login Gagal (password salah)
        $failResponse = $this->postJson('/api/v1/login', [
            'nip' => '199002022015021002',
            'password' => 'wrong_password',
        ]);

        $failResponse->assertStatus(422)
            ->assertJsonPath('message', 'Validasi data gagal.')
            ->assertJsonStructure(['message', 'errors' => ['nip']]);

        // Login Berhasil
        $okResponse = $this->postJson('/api/v1/login', [
            'nip' => '199002022015021002',
            'password' => 'password123',
            'device_name' => 'Pixel-8-Pro',
        ]);

        $okResponse->assertOk()
            ->assertJsonPath('message', 'Login berhasil.')
            ->assertJsonStructure([
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => [
                        'id',
                        'nip',
                        'name',
                        'role',
                        'permissions',
                    ],
                ],
            ]);

        // Pastikan tidak membocorkan password atau remember_token
        $userData = $okResponse->json('data.user');
        $this->assertArrayNotHasKey('password', $userData);
        $this->assertArrayNotHasKey('remember_token', $userData);
    }

    /**
     * 2. Test token API diperlukan untuk seluruh endpoint privat & logout mencabut token.
     */
    public function test_token_api_diperlukan_untuk_endpoint_privat_dan_logout(): void
    {
        $this->getJson('/api/v1/me')->assertStatus(401);
        $this->getJson('/api/v1/agenda')->assertStatus(401);
        $this->getJson('/api/v1/notifikasi')->assertStatus(401);

        $token = $this->pegawaiA->createToken('test-device')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/me')
            ->assertOk()
            ->assertJsonPath('data.nip', $this->pegawaiA->nip);

        // Logout mencabut token
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/v1/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * 3. Test pegawai tidak bisa mengakses, mengubah, atau menghapus data agenda pegawai lain lewat API.
     */
    public function test_pegawai_tidak_bisa_mengakses_data_pegawai_lain_dari_api(): void
    {
        $agendaA = Agenda::factory()->create([
            'user_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $agendaB = Agenda::factory()->create([
            'user_id' => $this->pegawaiB->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $tokenA = $this->pegawaiA->createToken('mobile')->plainTextToken;

        // Daftar agenda Pegawai A hanya berisi miliknya sendiri
        $listResponse = $this->withToken($tokenA)->getJson('/api/v1/agenda');
        $listResponse->assertOk();
        $ids = collect($listResponse->json('data'))->pluck('id')->all();
        $this->assertContains($agendaA->id, $ids);
        $this->assertNotContains($agendaB->id, $ids);

        // Pegawai A tidak boleh melihat detail agenda Pegawai B (403)
        $this->withToken($tokenA)
            ->getJson('/api/v1/agenda/'.$agendaB->id)
            ->assertStatus(403);

        // Pegawai A tidak boleh mengubah agenda Pegawai B (403)
        $this->withToken($tokenA)
            ->putJson('/api/v1/agenda/'.$agendaB->id, [
                'kegiatan_id' => $this->kegiatan->id,
                'jenis_kepentingan_id' => $this->jenisKepentingan->id,
                'kecamatan_id' => $this->kecamatan->id,
                'tanggal_mulai' => '2026-11-10',
                'tanggal_selesai' => '2026-11-10',
            ])
            ->assertStatus(403);

        // Pegawai A tidak boleh menghapus agenda Pegawai B (403)
        $this->withToken($tokenA)
            ->deleteJson('/api/v1/agenda/'.$agendaB->id)
            ->assertStatus(403);
    }

    /**
     * 4. Test validasi agenda dan pencegahan bentrok jadwal (agenda & cuti) tetap berlaku lewat API.
     */
    public function test_validasi_agenda_dan_bentrok_jadwal_berlaku_lewat_api(): void
    {
        $tokenA = $this->pegawaiA->createToken('mobile')->plainTextToken;

        // Buat agenda pertama pada 2026-11-05 s.d. 2026-11-06
        $createRes = $this->withToken($tokenA)->postJson('/api/v1/agenda', [
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => '2026-11-05',
            'tanggal_selesai' => '2026-11-06',
            'keterangan' => 'Tugas lapangan hari pertama.',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.user_id', $this->pegawaiA->id);

        // Coba buat agenda kedua di tanggal yang bentrok (2026-11-06) -> harus ditolak 422
        $conflictRes = $this->withToken($tokenA)->postJson('/api/v1/agenda', [
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => '2026-11-06',
            'tanggal_selesai' => '2026-11-07',
        ]);

        $conflictRes->assertStatus(422)
            ->assertJsonPath('message', 'Validasi data gagal.')
            ->assertJsonValidationErrors(['tanggal_mulai']);

        // Buat cuti untuk Pegawai A pada 2026-11-15
        Cuti::factory()->create([
            'user_id' => $this->pegawaiA->id,
            'tanggal_mulai' => '2026-11-15',
            'tanggal_selesai' => '2026-11-16',
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        // Coba buat agenda saat sedang cuti (2026-11-15) -> harus ditolak 422
        $cutiConflictRes = $this->withToken($tokenA)->postJson('/api/v1/agenda', [
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => '2026-11-15',
            'tanggal_selesai' => '2026-11-15',
        ]);

        $cutiConflictRes->assertStatus(422)
            ->assertJsonValidationErrors(['tanggal_mulai']);
    }

    /**
     * 5. Test upload dokumentasi API mengikuti batas tipe, ukuran, jumlah (maks 5), dan tidak membocorkan path storage internal.
     */
    public function test_upload_dokumentasi_api_mengikuti_aturan_dan_tidak_bocor_path(): void
    {
        Storage::fake('dokumentasi');

        $agenda = Agenda::factory()->create([
            'user_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
        ]);

        $tokenA = $this->pegawaiA->createToken('mobile')->plainTextToken;

        // 1) File tidak didukung (.exe / .txt) ditolak
        $badFile = UploadedFile::fake()->create('script.txt', 100, 'text/plain');
        $this->withToken($tokenA)
            ->postJson("/api/v1/agenda/{$agenda->id}/dokumentasi", [
                'dokumentasi' => [$badFile],
            ])
            ->assertStatus(422);

        // 2) File lebih dari 2MB (2048 KB) ditolak
        $bigFile = UploadedFile::fake()->image('besar.jpg')->size(3000);
        $this->withToken($tokenA)
            ->postJson("/api/v1/agenda/{$agenda->id}/dokumentasi", [
                'dokumentasi' => [$bigFile],
            ])
            ->assertStatus(422);

        // 3) Upload file valid berhasil dan tidak mengembalikan field 'path'
        $validImg = UploadedFile::fake()->image('foto_lapangan.jpg', 600, 400)->size(500);
        $uploadRes = $this->withToken($tokenA)
            ->postJson("/api/v1/agenda/{$agenda->id}/dokumentasi", [
                'dokumentasi' => [$validImg],
            ]);

        $uploadRes->assertStatus(201)
            ->assertJsonPath('message', 'Dokumentasi berhasil diunggah.');

        $firstDoc = $uploadRes->json('data.0');
        $this->assertEquals('foto_lapangan.jpg', $firstDoc['nama_file']);
        $this->assertArrayNotHasKey('path', $firstDoc);
        $this->assertArrayHasKey('download_url', $firstDoc);

        // 4) Pegawai B tidak boleh mengunduh atau menghapus dokumentasi milik Pegawai A
        app('auth')->forgetGuards();
        $tokenB = $this->pegawaiB->createToken('mobile')->plainTextToken;
        $docId = $firstDoc['id'];

        $this->withToken($tokenB)
            ->get("/api/v1/dokumentasi/{$docId}/unduh")
            ->assertStatus(403);

        $this->withToken($tokenB)
            ->deleteJson("/api/v1/agenda/{$agenda->id}/dokumentasi/{$docId}")
            ->assertStatus(403);

        // 5) Maksimal 5 file per agenda
        app('auth')->forgetGuards();
        for ($i = 0; $i < 4; $i++) {
            Dokumentasi::factory()->create(['agenda_id' => $agenda->id]);
        }

        $sixthFile = UploadedFile::fake()->image('keenam.jpg')->size(200);
        $this->withToken($tokenA)
            ->postJson("/api/v1/agenda/{$agenda->id}/dokumentasi", [
                'dokumentasi' => [$sixthFile],
            ])
            ->assertStatus(422);
    }

    /**
     * 6. Test pagination, filter agenda, kalender events, cuti saya, dan dashboard API.
     */
    public function test_api_pagination_filter_kalender_cuti_dan_dashboard(): void
    {
        $tokenA = $this->pegawaiA->createToken('mobile')->plainTextToken;

        Agenda::factory()->count(18)->create([
            'user_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'laporan' => 'Sudah selesai dilaksanakan.',
        ]);

        // Cek struktur pagination standar
        $pageRes = $this->withToken($tokenA)->getJson('/api/v1/agenda?per_page=10&status_laporan=sudah');
        $pageRes->assertOk()
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('meta.per_page', 10)
            ->assertJsonPath('meta.total', 18);

        // Cek endpoint cuti-saya
        Cuti::factory()->create([
            'user_id' => $this->pegawaiA->id,
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->toDateString(),
            'jenis_cuti' => 'Cuti Tahunan',
            'created_by' => $this->admin->id,
        ]);

        $this->withToken($tokenA)
            ->getJson('/api/v1/cuti-saya')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        // Cek endpoint kalender events
        $this->withToken($tokenA)
            ->getJson('/api/v1/kalender/events')
            ->assertOk()
            ->assertJsonStructure(['message', 'data']);

        // Cek endpoint dashboard
        $this->withToken($tokenA)
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'message',
                'data' => [
                    'ringkasan',
                    'agenda_terdekat',
                    'cuti_terdekat',
                    'notifikasi_terbaru',
                ],
            ]);
    }

    /**
     * 7. Test endpoint SPPD, SPJ, Surat, Disposisi, dan Notifikasi.
     */
    public function test_endpoint_sppd_spj_surat_disposisi_dan_notifikasi(): void
    {
        $tokenA = $this->pegawaiA->createToken('mobile')->plainTextToken;

        $flow = ApprovalFlow::query()->create([
            'nama' => 'Alur SPPD Default',
            'modul' => 'sppd',
            'is_active' => true,
        ]);
        ApprovalFlowStep::query()->create([
            'approval_flow_id' => $flow->id,
            'urutan' => 1,
            'nama_tahap' => 'Verifikasi',
            'role_penyetuju' => Role::Verifikator->value,
            'is_required' => true,
        ]);

        $agenda = Agenda::factory()->create([
            'user_id' => $this->pegawaiA->id,
            'kegiatan_id' => $this->kegiatan->id,
        ]);

        $sppd = Sppd::factory()->create([
            'agenda_id' => $agenda->id,
            'user_id' => $this->pegawaiA->id,
            'created_by' => $this->pegawaiA->id,
            'status' => ApprovalStatus::Draft->value,
        ]);

        // Daftar & Detail SPPD
        $this->withToken($tokenA)->getJson('/api/v1/sppd')->assertOk()->assertJsonPath('meta.total', 1);
        $this->withToken($tokenA)->getJson("/api/v1/sppd/{$sppd->id}")->assertOk()->assertJsonPath('data.id', $sppd->id);

        // Submit SPPD
        $this->withToken($tokenA)
            ->postJson("/api/v1/sppd/{$sppd->id}/submit", ['catatan' => 'Mohon diperiksa.'])
            ->assertOk()
            ->assertJsonPath('data.status', ApprovalStatus::Diajukan->value);

        // SPJ
        $spj = Spj::factory()->create([
            'agenda_id' => $agenda->id,
            'sppd_id' => $sppd->id,
            'created_by' => $this->pegawaiA->id,
            'status' => Spj::STATUS_DRAFT,
        ]);

        $this->withToken($tokenA)->getJson('/api/v1/spj')->assertOk()->assertJsonPath('meta.total', 1);
        $this->withToken($tokenA)->getJson("/api/v1/spj/{$spj->id}")->assertOk()->assertJsonPath('data.id', $spj->id);

        // Surat & Disposisi
        $surat = Surat::factory()->create([
            'jenis' => Surat::JENIS_MASUK,
            'status' => Surat::STATUS_DIDISPOSISIKAN,
            'created_by' => $this->admin->id,
        ]);

        $disposisi = Disposisi::factory()->create([
            'surat_id' => $surat->id,
            'dari_user_id' => $this->admin->id,
            'kepada_user_id' => $this->pegawaiA->id,
            'status' => Disposisi::STATUS_BARU,
        ]);

        $this->withToken($tokenA)->getJson('/api/v1/surat')->assertOk()->assertJsonPath('meta.total', 1);
        $this->withToken($tokenA)->getJson('/api/v1/disposisi-saya')->assertOk()->assertJsonPath('meta.total', 1);

        // Update status disposisi
        $this->withToken($tokenA)
            ->patchJson("/api/v1/disposisi/{$disposisi->id}/status", [
                'status' => Disposisi::STATUS_DIPROSES,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', Disposisi::STATUS_DIPROSES);

        // Notifikasi
        $this->pegawaiA->notify(new AgendaChangedNotification($agenda, 'dibuat'));
        $notif = $this->pegawaiA->notifications()->first();

        $this->withToken($tokenA)
            ->getJson('/api/v1/notifikasi')
            ->assertOk()
            ->assertJsonPath('meta.unread_count', 2);

        $this->withToken($tokenA)
            ->patchJson("/api/v1/notifikasi/{$notif->id}/dibaca")
            ->assertOk()
            ->assertJsonPath('data.is_read', true);

        $this->withToken($tokenA)
            ->patchJson('/api/v1/notifikasi/dibaca-semua')
            ->assertOk();
    }
}
