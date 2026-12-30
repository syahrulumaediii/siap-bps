<?php

namespace Tests\Feature\EndToEnd;

use App\Models\Agenda;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\PengaturanLaporan;
use App\Models\User;
use App\Services\LaporanWordService;
use App\Services\TemplateLaporanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Rekap\BuildsRekapData;
use Tests\TestCase;

class StageSevenEndToEndTest extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        Storage::fake('dokumentasi');
        Storage::fake('templates');
        Storage::fake('laporan_temp');

        app(TemplateLaporanService::class)->pastikanTemplateDefault();
        PengaturanLaporan::factory()->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_alur_admin_lengkap_dari_login_sampai_unduh_laporan(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = $this->buatTim('Tim Alur Admin');
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Sumber', '010');

        $this->post('/login', [
            'username' => $admin->username,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        $this->post(route('admin.pegawai.store'), [
            'nip' => '199001012015011001',
            'username' => 'pegawai.alur',
            'name' => 'Pegawai Alur Admin',
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
            'tim_id' => $tim->id,
            'role' => 'pegawai',
            'is_active' => 1,
        ])->assertRedirect(route('admin.pegawai.index'));

        $pegawai = User::query()->where('nip', '199001012015011001')->firstOrFail();

        $this->post(route('admin.kegiatan.store'), [
            'kode' => 'SE-E2E',
            'nama' => 'Kegiatan Alur Admin',
            'tim_id' => $tim->id,
            'ketua_tim_id' => $pegawai->id,
            'tahun' => 2026,
            'periode_mulai' => '2026-01-01',
            'periode_selesai' => '2026-12-31',
            'warna' => '#2563EB',
            'is_active' => 1,
        ])->assertRedirect(route('admin.kegiatan.index'));

        $kegiatan = Kegiatan::query()->where('kode', 'SE-E2E')->firstOrFail();

        $this->post(route('admin.cuti.store'), [
            'user_id' => $pegawai->id,
            'tanggal_mulai' => '2026-11-02',
            'tanggal_selesai' => '2026-11-03',
            'jenis_cuti' => 'Cuti Tahunan',
            'keterangan' => 'Cuti pengujian alur admin.',
        ])->assertRedirect(route('admin.cuti.index'));

        $this->post(route('admin.agenda.store'), [
            'user_id' => $pegawai->id,
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-11-04',
            'tanggal_selesai' => '2026-11-05',
            'no_surat_tugas' => 'ST/E2E/001',
            'keterangan' => 'Agenda pengujian alur admin.',
            'laporan' => 'Laporan pengujian alur admin.',
        ])->assertRedirect();

        $agenda = Agenda::query()->where('no_surat_tugas', 'ST/E2E/001')->firstOrFail();

        $this->from(route('admin.agenda.create'))
            ->post(route('admin.agenda.store'), [
                'user_id' => $pegawai->id,
                'kegiatan_id' => $kegiatan->id,
                'jenis_kepentingan_id' => $jenis->id,
                'kecamatan_id' => $kecamatan->id,
                'tujuan_lain' => null,
                'tanggal_mulai' => '2026-11-04',
                'tanggal_selesai' => '2026-11-04',
                'no_surat_tugas' => 'ST/E2E/KONFLIK',
                'keterangan' => null,
                'laporan' => null,
            ])
            ->assertRedirect(route('admin.agenda.create'))
            ->assertSessionHasErrors('tanggal_mulai');

        $this->assertDatabaseCount('agenda', 1);

        $this->get(route('admin.kalender.index'))->assertOk();

        $this->getJson(route('api.kalender.events', [
            'start' => '2026-11-01',
            'end' => '2026-12-01',
            'user_id' => $pegawai->id,
        ]))
            ->assertOk()
            ->assertJsonFragment(['type' => 'agenda'])
            ->assertJsonFragment(['type' => 'cuti']);

        $this->get(route('admin.rekap.kegiatan', [
            'tahun' => 2026,
            'bulan' => 11,
        ]))->assertOk();

        $laporan = app(LaporanWordService::class);

        $this->get(route('admin.agenda.laporan-kegiatan', $agenda))
            ->assertOk()
            ->assertDownload($laporan->namaFileLaporanKegiatan($agenda))
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $this->get(route('admin.rekap.kegiatan.word', [
            'tahun' => 2026,
            'bulan' => 11,
        ]))
            ->assertOk()
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $this->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_alur_pegawai_lengkap_dari_login_sampai_unduh_dan_hapus_dokumentasi(): void
    {
        $tim = $this->buatTim('Tim Alur Pegawai');
        $pegawai = $this->buatPegawai('Pegawai Alur Lengkap', $tim);
        $kegiatan = $this->buatKegiatan('Kegiatan Alur Pegawai', $tim, ['kode' => 'SE-PGW']);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Waled', '020');

        $this->post('/login', [
            'username' => $pegawai->username,
            'password' => 'password',
        ])->assertRedirect(route('dashboard', absolute: false));

        $this->post(route('agenda.store'), [
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-11-10',
            'tanggal_selesai' => '2026-11-11',
            'no_surat_tugas' => null,
            'keterangan' => null,
            'laporan' => null,
        ])->assertRedirect();

        $agenda = Agenda::query()->firstOrFail();

        $this->put(route('agenda.update', $agenda), [
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'tujuan_lain' => null,
            'tanggal_mulai' => '2026-11-10',
            'tanggal_selesai' => '2026-11-11',
            'no_surat_tugas' => 'ST/PGW/001',
            'keterangan' => 'Keterangan alur pegawai.',
            'laporan' => "Laporan baris pertama.\nLaporan baris kedua.",
        ])->assertRedirect(route('agenda.show', $agenda));

        $agenda->refresh();
        $this->assertSame('ST/PGW/001', $agenda->no_surat_tugas);
        $this->assertStringContainsString('Laporan baris pertama.', (string) $agenda->laporan);

        $this->buatCuti($pegawai, '2026-11-12', '2026-11-12');

        $this->post(route('agenda.dokumentasi.store', $agenda), [
            'dokumentasi' => [
                UploadedFile::fake()->image('foto.jpg', 300, 200),
                UploadedFile::fake()->create('berkas.pdf', 200, 'application/pdf'),
            ],
        ])->assertRedirect();

        $this->assertSame(2, Dokumentasi::query()->count());

        $this->get(route('kalender.index'))->assertOk();

        $this->getJson(route('api.kalender.events', [
            'start' => '2026-11-01',
            'end' => '2026-12-01',
        ]))
            ->assertOk()
            ->assertJsonFragment(['type' => 'agenda'])
            ->assertJsonFragment(['type' => 'cuti']);

        $this->get(route('agenda.show', $agenda))->assertOk();

        $laporan = app(LaporanWordService::class);

        $this->get(route('agenda.laporan-kegiatan', $agenda))
            ->assertOk()
            ->assertDownload($laporan->namaFileLaporanKegiatan($agenda));

        $this->get(route('agenda.laporan-translok', $agenda))
            ->assertOk()
            ->assertDownload($laporan->namaFileLaporanTranslok($agenda));

        $dokumentasi = Dokumentasi::query()->orderBy('id')->firstOrFail();

        $this->delete(route('agenda.dokumentasi.destroy', [$agenda, $dokumentasi]))
            ->assertRedirect();

        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasi->id]);
        $this->assertFalse(Storage::disk('dokumentasi')->exists($dokumentasi->path));

        $this->delete(route('agenda.destroy', $agenda))
            ->assertRedirect(route('agenda.index'));

        $this->assertDatabaseMissing('agenda', ['id' => $agenda->id]);
        $this->assertDatabaseCount('dokumentasi', 0);
        $this->assertSame([], Storage::disk('dokumentasi')->allFiles());
    }

    public function test_pegawai_tidak_dapat_mengakses_data_dan_route_pegawai_lain(): void
    {
        $tim = $this->buatTim('Tim Isolasi');
        $pegawaiA = $this->buatPegawai('Pegawai Isolasi A', $tim);
        $pegawaiB = $this->buatPegawai('Pegawai Isolasi B', $tim);
        $kegiatan = $this->buatKegiatan('Kegiatan Isolasi', $tim);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Ciledug', '030');
        $agendaA = $this->buatAgenda($pegawaiA, $kegiatan, '2026-11-12', '2026-11-12', [
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'no_surat_tugas' => 'ST/ISOLASI/A',
        ]);
        $agendaB = $this->buatAgenda($pegawaiB, $kegiatan, '2026-11-13', '2026-11-13', [
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'no_surat_tugas' => 'ST/ISOLASI/B',
        ]);

        $dokumentasiB = Dokumentasi::factory()->create([
            'agenda_id' => $agendaB->id,
            'nama_file' => 'milik-b.pdf',
            'path' => 'dokumentasi/' . $agendaB->id . '/milik-b.pdf',
            'tipe_file' => 'application/pdf',
            'ukuran' => 100,
        ]);
        Storage::disk('dokumentasi')->put($dokumentasiB->path, 'dokumen milik b');

        $this->actingAs($pegawaiA);

        $this->get(route('agenda.show', $agendaB))->assertForbidden();
        $this->get(route('agenda.edit', $agendaB))->assertForbidden();
        $this->put(route('agenda.update', $agendaB), [])->assertForbidden();
        $this->delete(route('agenda.destroy', $agendaB))->assertForbidden();
        $this->get(route('agenda.laporan-kegiatan', $agendaB))->assertForbidden();
        $this->get(route('agenda.laporan-translok', $agendaB))->assertForbidden();
        $this->get(route('dokumentasi.download', $dokumentasiB))->assertForbidden();

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.rekap.kegiatan'))->assertForbidden();
        $this->get(route('admin.template-laporan.index'))->assertForbidden();

        $this->getJson(route('api.kalender.events', [
            'start' => '2026-11-01',
            'end' => '2026-12-01',
            'user_id' => $pegawaiB->id,
        ]))
            ->assertOk()
            ->assertJsonFragment(['agenda_id' => $agendaA->id])
            ->assertJsonMissing(['agenda_id' => $agendaB->id]);
    }

    public function test_filter_tahun_menyertakan_agenda_dan_cuti_lintas_tahun(): void
    {
        $admin = User::factory()->admin()->create();
        $tim = $this->buatTim('Tim Lintas Tahun');
        $pegawai = $this->buatPegawai('Pegawai Lintas Tahun', $tim);
        $kegiatan = $this->buatKegiatan('Kegiatan Lintas Tahun', $tim);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Babakan', '050');

        $this->buatAgenda($pegawai, $kegiatan, '2025-12-31', '2026-01-02', [
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'no_surat_tugas' => 'ST/LINTAS/2026',
        ]);

        $pegawaiCuti = $this->buatPegawai('Pegawai Cuti Lintas', $tim);
        $this->buatCuti($pegawaiCuti, '2025-12-30', '2026-01-01', [
            'jenis_cuti' => 'Cuti Lintas Tahun',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.agenda.index', ['tahun' => 2026]))
            ->assertOk()
            ->assertSee('ST/LINTAS/2026');

        $this->get(route('admin.cuti.index', ['tahun' => 2026]))
            ->assertOk()
            ->assertSee('Cuti Lintas Tahun');
    }

    public function test_file_dokumentasi_valid_ditolak_sesuai_aturan_dan_file_fisik_terhapus(): void
    {
        $tim = $this->buatTim('Tim File');
        $pegawai = $this->buatPegawai('Pegawai File', $tim);
        $kegiatan = $this->buatKegiatan('Kegiatan File', $tim);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Losari', '040');
        $agenda = $this->buatAgenda($pegawai, $kegiatan, '2026-11-20', '2026-11-20', [
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
        ]);

        $this->actingAs($pegawai);

        $this->post(route('agenda.dokumentasi.store', $agenda), [
            'dokumentasi' => [
                UploadedFile::fake()->image('foto.png', 100, 100),
                UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ],
        ])->assertRedirect();

        $this->assertSame(2, Dokumentasi::query()->count());

        foreach (
            [
                UploadedFile::fake()->create('catatan.txt', 10, 'text/plain'),
                UploadedFile::fake()->create('program.exe', 10, 'application/x-msdownload'),
                UploadedFile::fake()->create('skrip.php', 10, 'text/x-php'),
                UploadedFile::fake()->create('arsip.zip', 10, 'application/zip'),
            ] as $file
        ) {
            $this->post(route('agenda.dokumentasi.store', $agenda), [
                'dokumentasi' => [$file],
            ])->assertSessionHasErrors('dokumentasi.0');
        }

        $this->post(route('agenda.dokumentasi.store', $agenda), [
            'dokumentasi' => [
                UploadedFile::fake()->create('besar.pdf', 2049, 'application/pdf'),
            ],
        ])->assertSessionHasErrors('dokumentasi.0');

        $this->assertSame(2, Dokumentasi::query()->count());

        $dokumentasi = Dokumentasi::query()->orderBy('id')->firstOrFail();
        $path = $dokumentasi->path;

        $this->delete(route('agenda.dokumentasi.destroy', [$agenda, $dokumentasi]))
            ->assertRedirect();

        $this->assertDatabaseMissing('dokumentasi', ['id' => $dokumentasi->id]);
        $this->assertFalse(Storage::disk('dokumentasi')->exists($path));

        $this->delete(route('agenda.destroy', $agenda))
            ->assertRedirect(route('agenda.index'));

        $this->assertSame([], Storage::disk('dokumentasi')->allFiles());
    }
}
