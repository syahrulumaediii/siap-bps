<?php

namespace Tests\Feature\Agenda;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Dokumentasi;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DokumentasiAgendaTest extends TestCase
{
    use RefreshDatabase;

    private User $pegawai;

    private User $pegawaiLain;

    private User $admin;

    private Tim $tim;

    private Kegiatan $kegiatan;

    private JenisKepentingan $jenisKepentingan;

    private Kecamatan $kecamatan;

    private Agenda $agenda;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('dokumentasi');

        $this->tim = Tim::factory()->create();
        $this->admin = User::factory()->admin()->create();
        $this->pegawai = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
        ]);
        $this->pegawaiLain = User::factory()->create([
            'role' => Role::Pegawai,
            'is_active' => true,
            'tim_id' => $this->tim->id,
        ]);
        $this->kegiatan = Kegiatan::factory()->create([
            'tim_id' => $this->tim->id,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'is_active' => true,
        ]);
        $this->jenisKepentingan = JenisKepentingan::factory()->create(['is_active' => true]);
        $this->kecamatan = Kecamatan::factory()->create();

        $this->agenda = $this->buatAgenda($this->pegawai);
    }

    public function test_pemilik_agenda_dapat_mengunggah_dokumentasi_yang_valid(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->from(route('agenda.show', $this->agenda))
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('foto-kegiatan.pdf', 350, 'application/pdf'),
                    UploadedFile::fake()->create('laporan-kegiatan.pdf', 700, 'application/pdf'),
                ],
            ]);

        $response
            ->assertRedirect(route('agenda.show', $this->agenda))
            ->assertSessionHas('success');

        $dokumentasi = Dokumentasi::query()->orderBy('id')->get();

        $this->assertCount(2, $dokumentasi);
        $this->assertSame('foto-kegiatan.pdf', $dokumentasi[0]->nama_file);
        $this->assertSame('laporan-kegiatan.pdf', $dokumentasi[1]->nama_file);

        $slugPegawai = Str::slug(explode(',', (string) $this->pegawai->name)[0]);
        $tglKegiatan = $this->agenda->tanggal_mulai->format('d-m-Y');

        $this->assertSame(
            'dokumentasi/'.$slugPegawai.'/'.$tglKegiatan.'.pdf',
            $dokumentasi[0]->path
        );
        $this->assertSame(
            'dokumentasi/'.$slugPegawai.'/'.$tglKegiatan.'-1.pdf',
            $dokumentasi[1]->path
        );
        $this->assertSame('application/pdf', $dokumentasi[0]->tipe_file);
        $this->assertGreaterThan(0, $dokumentasi[0]->ukuran);

        Storage::disk('dokumentasi')->assertExists($dokumentasi[0]->path);
        Storage::disk('dokumentasi')->assertExists($dokumentasi[1]->path);
    }

    public function test_dokumentasi_disimpan_pada_disk_dokumentasi(): void
    {
        $this->actingAs($this->pegawai)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                ],
            ])
            ->assertSessionHas('success');

        $dokumentasi = Dokumentasi::query()->firstOrFail();

        Storage::disk('dokumentasi')->assertExists($dokumentasi->path);
    }

    public function test_ekstensi_file_tersimpan_mengikuti_mime_bukan_nama_asli(): void
    {
        $gambarValid = UploadedFile::fake()->image('gambar-valid.png', 100, 100);
        $file = new UploadedFile(
            $gambarValid->getPathname(),
            'dokumentasi.zip',
            'image/png',
            null,
            true
        );

        $response = $this->actingAs($this->pegawai)
            ->from(route('agenda.show', $this->agenda))
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [$file],
            ]);

        $response
            ->assertRedirect(route('agenda.show', $this->agenda))
            ->assertSessionHas('success');

        $dokumentasi = Dokumentasi::query()->firstOrFail();

        $this->assertStringEndsWith('.png', $dokumentasi->path);
        $this->assertStringNotContainsString('.php', $dokumentasi->path);
        Storage::disk('dokumentasi')->assertExists($dokumentasi->path);
    }

    public function test_admin_dapat_mengunggah_dokumentasi_pada_agenda_pegawai_mana_pun(): void
    {
        $response = $this->actingAs($this->admin)
            ->from(route('admin.agenda.show', $this->agenda))
            ->post(route('admin.agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('dokumentasi-admin.pdf', 120, 'application/pdf'),
                ],
            ]);

        $response
            ->assertRedirect(route('admin.agenda.show', $this->agenda))
            ->assertSessionHas('success');

        $dokumentasi = Dokumentasi::query()->firstOrFail();

        $this->assertSame($this->agenda->id, $dokumentasi->agenda_id);
        Storage::disk('dokumentasi')->assertExists($dokumentasi->path);
    }

    public function test_pegawai_lain_tidak_dapat_mengunggah_dokumentasi_pada_agenda_orang_lain(): void
    {
        $response = $this->actingAs($this->pegawaiLain)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('tidak-berhak.pdf', 100, 'application/pdf'),
                ],
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('dokumentasi', 0);
        $this->assertSame([], Storage::disk('dokumentasi')->allFiles());
    }

    public function test_file_selain_jpg_jpeg_png_dan_pdf_ditolak(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
                ],
            ]);

        $response->assertSessionHasErrors('dokumentasi.0');

        $this->assertDatabaseCount('dokumentasi', 0);
        $this->assertSame([], Storage::disk('dokumentasi')->allFiles());
    }

    public function test_file_lebih_dari_2_mb_ditolak(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('dokumen-besar.pdf', 2049, 'application/pdf'),
                ],
            ]);

        $response->assertSessionHasErrors('dokumentasi.0');

        $this->assertDatabaseCount('dokumentasi', 0);
        $this->assertSame([], Storage::disk('dokumentasi')->allFiles());
    }

    public function test_upload_yang_membuat_jumlah_dokumentasi_lebih_dari_lima_ditolak(): void
    {
        foreach (range(1, 4) as $nomor) {
            $this->buatDokumentasi($this->agenda, "dokumentasi-{$nomor}.pdf");
        }

        $response = $this->actingAs($this->pegawai)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => [
                    UploadedFile::fake()->create('tambahan-1.pdf', 100, 'application/pdf'),
                    UploadedFile::fake()->create('tambahan-2.pdf', 100, 'application/pdf'),
                ],
            ]);

        $response->assertSessionHasErrors('dokumentasi');
        $this->assertDatabaseCount('dokumentasi', 4);
    }

    public function test_upload_lebih_dari_lima_file_sekaligus_ditolak(): void
    {
        $files = [];

        foreach (range(1, 6) as $nomor) {
            $files[] = UploadedFile::fake()->create("file-{$nomor}.pdf", 50, 'application/pdf');
        }

        $response = $this->actingAs($this->pegawai)
            ->post(route('agenda.dokumentasi.store', $this->agenda), [
                'dokumentasi' => $files,
            ]);

        $response->assertSessionHasErrors('dokumentasi');
        $this->assertDatabaseCount('dokumentasi', 0);
    }

    public function test_pemilik_agenda_dapat_menghapus_dokumentasi_dan_file_fisiknya(): void
    {
        $dokumentasi = $this->buatDokumentasi($this->agenda, 'file-untuk-dihapus.pdf');

        Storage::disk('dokumentasi')->assertExists($dokumentasi->path);

        $response = $this->actingAs($this->pegawai)
            ->from(route('agenda.show', $this->agenda))
            ->delete(route('agenda.dokumentasi.destroy', [$this->agenda, $dokumentasi]));

        $response
            ->assertRedirect(route('agenda.show', $this->agenda))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasi->id]);
        Storage::disk('dokumentasi')->assertMissing($dokumentasi->path);
    }

    public function test_pegawai_lain_tidak_dapat_menghapus_dokumentasi_agenda_orang_lain(): void
    {
        $dokumentasi = $this->buatDokumentasi($this->agenda, 'milik-orang-lain.pdf');

        $response = $this->actingAs($this->pegawaiLain)
            ->delete(route('agenda.dokumentasi.destroy', [$this->agenda, $dokumentasi]));

        $response->assertForbidden();

        $this->assertDatabaseHas('dokumentasi', ['id' => $dokumentasi->id]);
        Storage::disk('dokumentasi')->assertExists($dokumentasi->path);
    }

    public function test_admin_dapat_menghapus_dokumentasi_pada_agenda_mana_pun(): void
    {
        $dokumentasi = $this->buatDokumentasi($this->agenda, 'dihapus-admin.pdf');

        $response = $this->actingAs($this->admin)
            ->from(route('admin.agenda.show', $this->agenda))
            ->delete(route('admin.agenda.dokumentasi.destroy', [$this->agenda, $dokumentasi]));

        $response
            ->assertRedirect(route('admin.agenda.show', $this->agenda))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasi->id]);
        Storage::disk('dokumentasi')->assertMissing($dokumentasi->path);
    }

    public function test_unduh_dokumentasi_hanya_untuk_admin_atau_pemilik_agenda(): void
    {
        $dokumentasi = $this->buatDokumentasi($this->agenda, 'unduh-laporan.pdf');

        $this->actingAs($this->pegawai)
            ->get(route('dokumentasi.download', $dokumentasi))
            ->assertOk()
            ->assertDownload('unduh-laporan.pdf');

        $this->actingAs($this->admin)
            ->get(route('dokumentasi.download', $dokumentasi))
            ->assertOk()
            ->assertDownload('unduh-laporan.pdf');

        $this->actingAs($this->pegawaiLain)
            ->get(route('dokumentasi.download', $dokumentasi))
            ->assertForbidden();
    }

    public function test_menghapus_agenda_menghapus_seluruh_dokumentasi_dan_file_fisiknya(): void
    {
        $dokumentasiSatu = $this->buatDokumentasi($this->agenda, 'pertama.pdf');
        $dokumentasiDua = $this->buatDokumentasi($this->agenda, 'kedua.pdf');

        $response = $this->actingAs($this->pegawai)
            ->delete(route('agenda.destroy', $this->agenda));

        $response
            ->assertRedirect(route('agenda.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('agenda', ['id' => $this->agenda->id]);
        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasiSatu->id]);
        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasiDua->id]);
        Storage::disk('dokumentasi')->assertMissing($dokumentasiSatu->path);
        Storage::disk('dokumentasi')->assertMissing($dokumentasiDua->path);
    }

    public function test_dokumentasi_yang_diunggah_tampil_pada_halaman_detail_agenda(): void
    {
        $dokumentasi = $this->buatDokumentasi($this->agenda, 'tampil-di-detail.pdf');

        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.show', $this->agenda));

        $response
            ->assertOk()
            ->assertSee('tampil-di-detail.pdf')
            ->assertSee('Unduh')
            ->assertSee($dokumentasi->ukuranLabel());
    }

    private function buatDokumentasi(Agenda $agenda, string $namaFile): Dokumentasi
    {
        $path = 'dokumentasi/'.$agenda->id.'/'.Str::uuid()->toString().'.pdf';
        Storage::disk('dokumentasi')->put($path, 'konten dokumentasi');

        return Dokumentasi::factory()->create([
            'agenda_id' => $agenda->id,
            'nama_file' => $namaFile,
            'path' => $path,
            'tipe_file' => 'application/pdf',
            'ukuran' => 1024,
        ]);
    }

    private function buatAgenda(User $user): Agenda
    {
        return Agenda::factory()->create([
            'user_id' => $user->id,
            'kegiatan_id' => $this->kegiatan->id,
            'jenis_kepentingan_id' => $this->jenisKepentingan->id,
            'kecamatan_id' => $this->kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-10-10',
            'tanggal_selesai' => '2026-10-12',
            'laporan' => null,
        ]);
    }
}
