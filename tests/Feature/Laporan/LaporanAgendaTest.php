<?php

namespace Tests\Feature\Laporan;

use App\Models\Agenda;
use App\Models\Kegiatan;
use App\Models\User;
use App\Services\LaporanWordService;
use App\Services\TemplateLaporanService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class LaporanAgendaTest extends LaporanTestCase
{
    private User $admin;

    private User $pegawai;

    private User $pegawaiLain;

    private Kegiatan $kegiatan;

    private Agenda $agenda;

    protected function setUp(): void
    {
        parent::setUp();

        $this->siapkanTemplateDefault();
        $this->buatPengaturanLaporan();

        $this->admin = User::factory()->admin()->create();
        $this->pegawai = $this->buatPegawai('Pegawai Laporan Utama', null, [
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
        ]);
        $tim = $this->buatTim('Tim Laporan Utama');
        $this->pegawai->update(['tim_id' => $tim->id]);
        $this->kegiatan = $this->buatKegiatan('Survei Ekonomi', $tim, [
            'kode' => 'SE',
            'ketua_tim_id' => $this->pegawai->id,
        ]);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Sumber', '010');
        $this->agenda = $this->buatAgendaLaporan($this->pegawai, $this->kegiatan, $jenis, $kecamatan);
        $this->pegawaiLain = $this->buatPegawai('Pegawai Laporan Lain', $tim);
    }

    public function test_pegawai_dapat_mengunduh_laporan_kegiatan_agenda_miliknya(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-kegiatan', $this->agenda));

        $response
            ->assertOk()
            ->assertDownload($this->namaFileKegiatan($this->agenda))
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $path = $this->pathUnduhan($response);
        $this->assertFileExists($path);
        $this->assertGreaterThan(0, filesize($path));
    }

    public function test_pegawai_dapat_mengunduh_laporan_translok_agenda_miliknya(): void
    {
        $response = $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-translok', $this->agenda));

        $response
            ->assertOk()
            ->assertDownload($this->namaFileTranslok($this->agenda))
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $this->assertGreaterThan(0, filesize($this->pathUnduhan($response)));
    }

    public function test_admin_dapat_mengunduh_laporan_kegiatan_dan_translok_agenda_pegawai_mana_pun(): void
    {
        $kegiatanResponse = $this->actingAs($this->admin)
            ->get(route('admin.agenda.laporan-kegiatan', $this->agenda));

        $kegiatanResponse
            ->assertOk()
            ->assertDownload($this->namaFileKegiatan($this->agenda));

        $translokResponse = $this->actingAs($this->admin)
            ->get(route('admin.agenda.laporan-translok', $this->agenda));

        $translokResponse
            ->assertOk()
            ->assertDownload($this->namaFileTranslok($this->agenda));
    }

    public function test_pegawai_mendapat_403_saat_mengunduh_laporan_agenda_pegawai_lain(): void
    {
        $jenis = $this->buatJenisKepentingan('Luar Kota');
        $kecamatan = $this->buatKecamatan('Waled', '020');
        $agendaLain = $this->buatAgendaLaporan(
            $this->pegawaiLain,
            $this->kegiatan,
            $jenis,
            $kecamatan
        );

        $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-kegiatan', $agendaLain))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('agenda.laporan-translok', $agendaLain))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('admin.agenda.laporan-kegiatan', $agendaLain))
            ->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login_untuk_laporan_dan_pengaturan(): void
    {
        $this->get(route('agenda.laporan-kegiatan', $this->agenda))
            ->assertRedirect(route('login'));

        $this->get(route('agenda.laporan-translok', $this->agenda))
            ->assertRedirect(route('login'));

        $this->get(route('admin.pengaturan-laporan.edit'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.template-laporan.index'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.rekap.kegiatan.word'))
            ->assertRedirect(route('login'));
    }

    public function test_dokumen_laporan_kegiatan_berisi_placeholder_yang_sudah_terisi(): void
    {
        $path = app(LaporanWordService::class)->generateLaporanKegiatan($this->agenda);
        $xml = $this->xmlDocx($path);
        $teks = $this->teksDocx($path);

        $this->assertStringNotContainsString('${nama_pegawai}', $xml);
        $this->assertStringNotContainsString('${nama_kegiatan}', $xml);

        foreach (TemplateLaporanService::PLACEHOLDER_KEGIATAN as $placeholder) {
            $this->assertStringNotContainsString('${'.$placeholder.'}', $xml);
        }

        $this->assertStringContainsString('LAPORAN KEGIATAN', $teks);
        $this->assertStringContainsString('Pegawai Laporan Utama', $teks);
        $this->assertStringContainsString($this->pegawai->nip, $teks);
        $this->assertStringContainsString('Statistisi Ahli Muda', $teks);
        $this->assertStringContainsString('III/c', $teks);
        $this->assertStringContainsString('PNS', $teks);
        $this->assertStringContainsString('BPS Kabupaten Cirebon', $teks);
        $this->assertStringContainsString('Survei Ekonomi', $teks);
        $this->assertStringContainsString('SE', $teks);
        $this->assertStringContainsString('Tim Laporan Utama', $teks);
        $this->assertStringContainsString('Dalam Kota', $teks);
        $this->assertStringContainsString('22 Oktober 2026 s.d. 24 Oktober 2026', $teks);
        $this->assertStringContainsString('3 hari', $teks);
        $this->assertStringContainsString('Sumber', $teks);
        $this->assertStringContainsString('ST/2026/001', $teks);
        $this->assertStringContainsString('Keterangan perjalanan dinas.', $teks);
        $this->assertStringContainsString('Laporan baris pertama.', $teks);
        $this->assertStringContainsString('Laporan baris kedua.', $teks);
        $this->assertStringContainsString('Cirebon, 25 Oktober 2026', $teks);
        $this->assertStringContainsString('Eko Aprianto, SST, M.T.I.', $teks);
        $this->assertStringContainsString('Kepala BPS Kabupaten Cirebon', $teks);
    }

    public function test_dokumen_laporan_translok_berisi_data_agenda_yang_benar(): void
    {
        $path = app(LaporanWordService::class)->generateLaporanTranslok($this->agenda);
        $teks = $this->teksDocx($path);

        $this->assertStringContainsString('LAPORAN HASIL PERJALANAN DINAS', $teks);
        $this->assertStringContainsString('SURAT PERNYATAAN', $teks);
        $this->assertStringContainsString('DAFTAR PENGELUARAN RIIL', $teks);
        $this->assertStringContainsString('KWITANSI', $teks);
        $this->assertStringContainsString('Pegawai Laporan Utama', $teks);
        $this->assertStringContainsString($this->pegawai->nip, $teks);
        $this->assertStringContainsString('Statistisi Ahli Muda', $teks);
        $this->assertStringContainsString('Penata / III c', $teks);
        $this->assertStringContainsString('BPS Kabupaten Cirebon', $teks);
        $this->assertStringContainsString('Survei Ekonomi', $teks);
        $this->assertStringContainsString('22 Oktober 2026 s.d. 24 Oktober 2026', $teks);
        $this->assertStringContainsString('Kecamatan Sumber', $teks);
        $this->assertStringContainsString('ST/2026/001', $teks);
        $this->assertStringContainsString('Laporan baris pertama.', $teks);
        $this->assertStringContainsString('25 Oktober 2026', $teks);
        $this->assertStringNotContainsString('Nike Dwi Putri', $teks);
    }

    public function test_laporan_translok_memakai_nama_tanpa_gelar_dan_jabatan_tanpa_unit(): void
    {
        $this->pegawai->update([
            'name' => 'Nike Dwi Putri, SST, M.Si.',
            'jabatan' => 'Statistisi Ahli Muda BPS Kabupaten/Kota',
        ]);
        $this->agenda->unsetRelation('user');

        $service = app(LaporanWordService::class);
        $data = $service->getDataAgenda($this->agenda);

        $this->assertSame('Nike Dwi Putri', $data['nama_pegawai_tanpa_gelar']);
        $this->assertSame('Statistisi Ahli Muda', $data['jabatan_tanpa_unit']);
        $this->assertSame('Penata / III c', $data['pangkat_golongan']);

        $teks = $this->teksDocx($service->generateLaporanTranslok($this->agenda));

        $this->assertStringContainsString('Nike Dwi Putri', $teks);
        $this->assertStringNotContainsString('Nike Dwi Putri, SST, M.Si.', $teks);
    }

    public function test_relasi_nullable_tidak_membuat_laporan_gagal(): void
    {
        $pegawai = $this->buatPegawai('Pegawai Tanpa Relasi', null, [
            'jabatan' => null,
            'golongan' => null,
            'status_kepegawaian' => null,
            'unit_kerja' => null,
        ]);
        $tim = $this->buatTim('Tim Tanpa Ketua');
        $kegiatan = $this->buatKegiatan('Kegiatan Tanpa Relasi', $tim, [
            'kode' => null,
            'ketua_tim_id' => null,
        ]);
        $jenis = $this->buatJenisKepentingan('Tanpa Relasi');
        $kecamatan = $this->buatKecamatan('Palimanan', '030');
        $agenda = $this->buatAgendaLaporan($pegawai, $kegiatan, $jenis, $kecamatan, [
            'kecamatan_id' => null,
            'tujuan_lain' => null,
            'no_surat_tugas' => null,
            'keterangan' => null,
            'laporan' => null,
        ]);

        $data = app(LaporanWordService::class)->getDataAgenda($agenda);

        $this->assertSame('Belum ditentukan', $data['tim_utama']);
        $this->assertSame('Belum ditentukan', $data['ketua_tim']);
        $this->assertSame('-', $data['golongan']);
        $this->assertSame('-', $data['nomor_surat_tugas']);
        $this->assertSame('-', $data['keterangan']);
        $this->assertSame('-', $data['laporan']);
        $this->assertSame('Tujuan Tidak Diketahui', $data['tujuan']);
        $this->assertSame('-', $data['kode_kegiatan']);

        $this->assertFileExists(app(LaporanWordService::class)->generateLaporanKegiatan($agenda));
        $this->assertFileExists(app(LaporanWordService::class)->generateLaporanTranslok($agenda));
    }

    public function test_tujuan_mengikuti_kecamatan_tujuan_lain_atau_gabungan_keduanya(): void
    {
        $service = app(LaporanWordService::class);
        $jenis = $this->buatJenisKepentingan('Tujuan Berganda');

        $this->agenda->update(['kecamatan_id' => null, 'tujuan_lain' => 'Bandung']);
        $this->agenda->unsetRelation('kecamatan');
        $this->assertSame('Bandung', $service->getDataAgenda($this->agenda)['tujuan']);

        $kecamatan = $this->buatKecamatan('Cirebon Utara', '040');
        $this->agenda->update(['kecamatan_id' => $kecamatan->id, 'tujuan_lain' => 'Bandung']);
        $this->agenda->unsetRelation('kecamatan');
        $this->assertSame('Cirebon Utara - Bandung', $service->getDataAgenda($this->agenda)['tujuan']);

        $this->agenda->update(['kecamatan_id' => $kecamatan->id, 'tujuan_lain' => null]);
        $this->agenda->unsetRelation('kecamatan');
        $this->assertSame('Cirebon Utara', $service->getDataAgenda($this->agenda)['tujuan']);
    }

    public function test_tanggal_durasi_dan_tempat_cetak_memakai_format_indonesia(): void
    {
        $data = app(LaporanWordService::class)->getDataAgenda($this->agenda);

        $this->assertSame('22 Oktober 2026', $data['tanggal_mulai']);
        $this->assertSame('24 Oktober 2026', $data['tanggal_selesai']);
        $this->assertSame('22 Oktober 2026 s.d. 24 Oktober 2026', $data['tanggal_pelaksanaan']);
        $this->assertSame('3 hari', $data['durasi_hari']);
        $this->assertSame('Cirebon, 25 Oktober 2026', $data['tanggal_cetak']);
    }

    public function test_tanggal_satu_hari_ditampilkan_tanpa_rentang(): void
    {
        $this->agenda->update(['tanggal_selesai' => '2026-10-22']);
        $this->agenda->unsetRelation('tanggal_selesai');

        $data = app(LaporanWordService::class)->getDataAgenda($this->agenda);

        $this->assertSame('22 Oktober 2026', $data['tanggal_pelaksanaan']);
        $this->assertSame('1 hari', $data['durasi_hari']);
    }

    public function test_nama_file_laporan_aman_dan_memakai_kode_atau_id_agenda(): void
    {
        $service = app(LaporanWordService::class);

        $this->assertSame(
            'Laporan_Kegiatan_'.$this->pegawai->nip.'_SE_2026-10-22.docx',
            $service->namaFileLaporanKegiatan($this->agenda)
        );
        $this->assertSame(
            'Laporan_Translok_'.$this->pegawai->nip.'_SE_2026-10-22.docx',
            $service->namaFileLaporanTranslok($this->agenda)
        );

        $this->kegiatan->update(['kode' => 'SE/2026 01']);
        $this->agenda->unsetRelation('kegiatan');
        $this->assertSame(
            'Laporan_Kegiatan_'.$this->pegawai->nip.'_SE-2026-01_2026-10-22.docx',
            $service->namaFileLaporanKegiatan($this->agenda)
        );

        $this->kegiatan->update(['kode' => null]);
        $this->agenda->unsetRelation('kegiatan');
        $this->assertSame(
            'Laporan_Kegiatan_'.$this->pegawai->nip.'_AGENDA-'.$this->agenda->id.'_2026-10-22.docx',
            $service->namaFileLaporanKegiatan($this->agenda)
        );
    }

    public function test_template_hilang_menghasilkan_pesan_ramah_dan_log_teknis(): void
    {
        $this->siapkanTemplateDefault();
        File::delete(Storage::disk('templates')->path('laporan_kegiatan.docx'));
        Log::spy();

        $response = $this->actingAs($this->pegawai)
            ->from(route('agenda.show', $this->agenda))
            ->get(route('agenda.laporan-kegiatan', $this->agenda));

        $response
            ->assertRedirect(route('agenda.show', $this->agenda))
            ->assertSessionHas(
                'error',
                'Template laporan belum tersedia. Hubungi administrator.'
            );

        Log::shouldHaveReceived('error')->once();
    }

    public function test_template_rusak_menghasilkan_pesan_ramah_dan_log_teknis(): void
    {
        $this->siapkanTemplateDefault();
        File::put(Storage::disk('templates')->path('laporan_kegiatan.docx'), 'bukan file docx');
        Log::spy();

        $response = $this->actingAs($this->pegawai)
            ->from(route('agenda.show', $this->agenda))
            ->get(route('agenda.laporan-kegiatan', $this->agenda));

        $response
            ->assertRedirect(route('agenda.show', $this->agenda))
            ->assertSessionHas(
                'error',
                'Template laporan belum tersedia atau tidak dapat diproses. Hubungi administrator.'
            );

        Log::shouldHaveReceived('error')->once();
    }

    public function test_nilai_dengan_karakter_xml_dan_baris_baru_tetap_menghasilkan_docx_valid(): void
    {
        $this->pegawai->update(['name' => 'Budi & Rekan <Statistik>']);
        $this->agenda->update([
            'laporan' => "Baris pertama & data.\nBaris kedua <penting>.",
            'keterangan' => 'Keterangan & catatan.',
        ]);

        $path = app(LaporanWordService::class)->generateLaporanKegiatan($this->agenda);
        $teks = $this->teksDocx($path);

        $this->assertStringContainsString('Budi & Rekan <Statistik>', $teks);
        $this->assertStringContainsString('Keterangan & catatan.', $teks);
        $this->assertStringContainsString('Baris pertama & data.', $teks);
        $this->assertStringContainsString('Baris kedua <penting>.', $teks);
    }

    /**
     * Expected download name for an activity report.
     */
    private function namaFileKegiatan(Agenda $agenda): string
    {
        return app(LaporanWordService::class)->namaFileLaporanKegiatan($agenda);
    }

    /**
     * Expected download name for a local transport report.
     */
    private function namaFileTranslok(Agenda $agenda): string
    {
        return app(LaporanWordService::class)->namaFileLaporanTranslok($agenda);
    }
}
