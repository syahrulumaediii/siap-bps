<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_profil_menampilkan_semua_bagian_form(): void
    {
        $tim = Tim::factory()->create(['nama' => 'Tim Statistik Sosial']);
        $user = User::factory()->create([
            'name' => 'Siti Aminah',
            'nip' => '198501012010012001',
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
            'tim_id' => $tim->id,
        ]);

        $response = $this->actingAs($user)->get('/profile');

        $response
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Foto Profil')
            ->assertSee('Informasi Pribadi')
            ->assertSee('Informasi Pekerjaan')
            ->assertSee('Ubah kata sandi')
            ->assertSee('Siti Aminah')
            ->assertSee('198501012010012001')
            ->assertSee('Statistisi Ahli Muda')
            ->assertSee('III/c')
            ->assertSee('Tim Statistik Sosial')
            ->assertSee('Data kepegawaian hanya dapat diubah oleh Administrator SIAP-BPS.');
    }

    public function test_halaman_profil_dapat_diakses_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Administrator');
    }

    public function test_pengguna_dapat_memperbarui_informasi_pribadi_dan_pekerjaan(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@bps.go.id',
            'no_whatsapp' => '081200000001',
            'jabatan' => 'Jabatan Lama',
            'golongan' => 'III/a',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'Unit Lama',
        ]);

        $user->preferensiNotifikasi()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'internal_enabled' => true,
                'email_enabled' => true,
                'whatsapp_enabled' => true,
                'agenda_enabled' => false,
            ]
        );

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Nama Baru, S.Stat.',
            'email' => 'baru@bps.go.id',
            'no_whatsapp' => '081234567890',
            'jabatan' => 'Pranata Komputer Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PPPK',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
        ]);

        $response
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru, S.Stat.', $user->name);
        $this->assertSame('baru@bps.go.id', $user->email);
        $this->assertSame('081234567890', $user->no_whatsapp);
        $this->assertSame('Pranata Komputer Ahli Muda', $user->jabatan);
        $this->assertSame('III/c', $user->golongan);
        $this->assertSame('PPPK', $user->status_kepegawaian);
        $this->assertSame('BPS Kabupaten Cirebon', $user->unit_kerja);

        // Preferensi notifikasi yang ada tidak boleh ter-reset saat menyimpan form profil
        $pref = $user->preferensiNotifikasi()->first();
        $this->assertTrue((bool) $pref->email_enabled);
        $this->assertTrue((bool) $pref->whatsapp_enabled);
        $this->assertFalse((bool) $pref->agenda_enabled);
    }

    public function test_pegawai_tidak_dapat_mengubah_nip_role_status_atau_tim(): void
    {
        $timAsal = Tim::factory()->create();
        $timLain = Tim::factory()->create();

        $user = User::factory()->create([
            'nip' => '199001012020121001',
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $timAsal->id,
        ]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Pegawai Uji',
                'nip' => '999999999999999999',
                'role' => Role::Admin->value,
                'is_active' => false,
                'tim_id' => $timLain->id,
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('199001012020121001', $user->nip);
        $this->assertSame(Role::Pegawai, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertSame($timAsal->id, $user->tim_id);
    }

    public function test_admin_dapat_mengubah_tim_sendiri_melalui_profil(): void
    {
        $tim = Tim::factory()->create();
        $admin = User::factory()->admin()->create(['tim_id' => null]);

        $this->actingAs($admin)
            ->patch(route('profile.update'), [
                'name' => $admin->name,
                'tim_id' => $tim->id,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame($tim->id, $admin->refresh()->tim_id);
    }

    public function test_unggah_ganti_tampil_dan_hapus_foto_profil(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['foto_profil' => null]);

        // Unggah foto pertama
        $filePertama = UploadedFile::fake()->image('foto-pertama.jpg', 300, 300);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'foto_profil' => $filePertama,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $user->refresh();
        $pathPertama = $user->foto_profil;
        $this->assertNotNull($pathPertama);
        Storage::disk('public')->assertExists($pathPertama);

        // Foto dapat diakses melalui route terautentikasi
        $this->actingAs($user)
            ->get(route('profile.photo', $user))
            ->assertOk();

        // Ganti dengan foto kedua, foto pertama harus terhapus
        $fileKedua = UploadedFile::fake()->image('foto-kedua.png', 300, 300);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'foto_profil' => $fileKedua,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasNoErrors();

        $user->refresh();
        $pathKedua = $user->foto_profil;
        $this->assertNotNull($pathKedua);
        $this->assertNotSame($pathPertama, $pathKedua);
        Storage::disk('public')->assertMissing($pathPertama);
        Storage::disk('public')->assertExists($pathKedua);

        // Hapus foto profil
        $this->actingAs($user)
            ->delete(route('profile.photo.destroy'))
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success', 'Foto profil berhasil dihapus.');

        $user->refresh();
        $this->assertNull($user->foto_profil);
        Storage::disk('public')->assertMissing($pathKedua);
    }

    public function test_unggah_foto_profil_menolak_file_tidak_valid(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $filePdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'foto_profil' => $filePdf,
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors(['foto_profil']);
    }
}
