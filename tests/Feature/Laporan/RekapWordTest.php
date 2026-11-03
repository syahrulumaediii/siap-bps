<?php

namespace Tests\Feature\Laporan;

use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;

class RekapWordTest extends LaporanTestCase
{
    private User $admin;

    private User $pegawaiA;

    private User $pegawaiB;

    private Tim $timA;

    private Tim $timB;

    private Kegiatan $kegiatanA;

    private Kegiatan $kegiatanB;

    private JenisKepentingan $jenis;

    private Kecamatan $kecamatan;

    private Agenda $agendaA;

    private Agenda $agendaB;

    private Agenda $agendaJanuari;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->timA = $this->buatTim('Tim Rekap Word A');
        $this->timB = $this->buatTim('Tim Rekap Word B');
        $this->pegawaiA = $this->buatPegawai('Pegawai Word A', $this->timA);
        $this->pegawaiB = $this->buatPegawai('Pegawai Word B', $this->timB);
        $this->kegiatanA = $this->buatKegiatan('Kegiatan Alpha', $this->timA, ['kode' => 'ALA']);
        $this->kegiatanB = $this->buatKegiatan('Kegiatan Beta', $this->timB, ['kode' => 'BET']);
        $this->jenis = $this->buatJenisKepentingan('Dalam Kota');
        $this->kecamatan = $this->buatKecamatan('Sumber', '010');

        $this->agendaA = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-10-05', '2026-10-06', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'no_surat_tugas' => 'ST/2026/A',
            'laporan' => 'Laporan Alpha.',
        ]);
        $this->agendaB = $this->buatAgenda($this->pegawaiB, $this->kegiatanB, '2026-10-07', '2026-10-07', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'no_surat_tugas' => 'ST/2026/B',
            'laporan' => null,
        ]);
        $this->agendaJanuari = $this->buatAgenda($this->pegawaiA, $this->kegiatanA, '2026-01-10', '2026-01-11', [
            'jenis_kepentingan_id' => $this->jenis->id,
            'kecamatan_id' => $this->kecamatan->id,
            'laporan' => 'Laporan Januari.',
        ]);
        $this->buatCuti($this->pegawaiB, '2026-10-08', '2026-10-09');
    }

    public function test_admin_dapat_mengunduh_rekap_kegiatan_pegawai_dan_periode_word(): void
    {
        $kegiatan = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.word', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $kegiatan
            ->assertOk()
            ->assertDownload('Rekap_Kegiatan_2026_10.docx')
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $pegawai = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.word', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $pegawai
            ->assertOk()
            ->assertDownload('Rekap_Pegawai_2026_10.docx');

        $periode = $this->actingAs($this->admin)->get(route('admin.rekap.periode.word', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $periode
            ->assertOk()
            ->assertDownload('Rekap_Periode_2026_10.docx');
    }

    public function test_pegawai_mendapat_403_untuk_seluruh_ekspor_rekap_word(): void
    {
        foreach (['kegiatan', 'pegawai', 'periode'] as $jenis) {
            $this->actingAs($this->pegawaiA)
                ->get(route("admin.rekap.{$jenis}.word", ['tahun' => 2026, 'bulan' => 10]))
                ->assertForbidden();
        }
    }

    public function test_rekap_kegiatan_word_mengikuti_filter_dan_memuat_judul_periode_serta_tabel(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.word', [
            'tahun' => 2026,
            'bulan' => 10,
            'pegawai_id' => $this->pegawaiA->id,
        ]));

        $response->assertOk();
        $teks = $this->teksDocx($this->pathUnduhan($response));

        $this->assertStringContainsString('REKAP AGENDA PER KEGIATAN', $teks);
        $this->assertStringContainsString('Periode: Oktober 2026', $teks);
        $this->assertStringContainsString('Dicetak: 25 Oktober 2026', $teks);
        $this->assertStringContainsString('Kegiatan Alpha', $teks);
        $this->assertStringContainsString('Pegawai Word A', $teks);
        $this->assertStringContainsString('ST/2026/A', $teks);
        $this->assertStringNotContainsString('Kegiatan Beta', $teks);
        $this->assertStringNotContainsString('Pegawai Word B', $teks);
        $this->assertStringNotContainsString('Kegiatan Januari', $teks);
        $this->assertStringContainsString('Ringkasan', $teks);
        $this->assertStringContainsString('Total agenda: 1', $teks);
        $this->assertStringContainsString('Total hari kegiatan: 2 hari', $teks);
    }

    public function test_rekap_pegawai_word_mengikuti_filter_dan_memuat_ringkasan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.word', [
            'tahun' => 2026,
            'bulan' => 10,
            'pegawai_id' => $this->pegawaiB->id,
        ]));

        $response->assertOk();
        $teks = $this->teksDocx($this->pathUnduhan($response));

        $this->assertStringContainsString('REKAP AGENDA PER PEGAWAI', $teks);
        $this->assertStringContainsString('Periode: Oktober 2026', $teks);
        $this->assertStringContainsString('Kegiatan Beta', $teks);
        $this->assertStringContainsString('Pegawai Word B', $teks);
        $this->assertStringContainsString('Belum Diisi', $teks);
        $this->assertStringNotContainsString('Kegiatan Alpha', $teks);
        $this->assertStringContainsString('Pegawai dengan agenda terbanyak', $teks);
    }

    public function test_rekap_periode_word_memakai_landscape_dan_memuat_matriks_serta_ct(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode.word', [
            'tahun' => 2026,
            'bulan' => 10,
        ]));

        $response->assertOk();
        $path = $this->pathUnduhan($response);
        $xml = $this->xmlDocx($path);
        $teks = $this->teksDocx($path);

        $this->assertStringContainsString('w:orient="landscape"', $xml);
        $this->assertStringContainsString('REKAP KALENDER PEGAWAI PER PERIODE', $teks);
        $this->assertStringContainsString('Periode: Oktober 2026', $teks);
        $this->assertStringContainsString('ALA', $teks);
        $this->assertStringContainsString('CT', $teks);
        $this->assertStringContainsString('Total Agenda', $teks);
        $this->assertStringContainsString('Total Cuti', $teks);
    }

    public function test_rekap_kosong_tetap_menghasilkan_dokumen_word_valid(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.word', [
            'tahun' => 2030,
            'bulan' => 1,
        ]));

        $response
            ->assertOk()
            ->assertDownload('Rekap_Kegiatan_2030_01.docx');

        $path = $this->pathUnduhan($response);
        $this->assertGreaterThan(0, filesize($path));
        $this->assertStringContainsString(
            'Tidak ada data untuk filter yang dipilih.',
            $this->teksDocx($path)
        );
        $this->assertStringContainsString('REKAP AGENDA PER KEGIATAN', $this->teksDocx($path));
    }

    public function test_nama_file_rekap_tanpa_bulan_menggunakan_tahun(): void
    {
        $kegiatan = $this->actingAs($this->admin)->get(route('admin.rekap.kegiatan.word', [
            'tahun' => 2026,
        ]));

        $kegiatan
            ->assertOk()
            ->assertDownload('Rekap_Kegiatan_2026.docx');

        $pegawai = $this->actingAs($this->admin)->get(route('admin.rekap.pegawai.word', [
            'tahun' => 2026,
        ]));

        $pegawai
            ->assertOk()
            ->assertDownload('Rekap_Pegawai_2026.docx');
    }

    public function test_rekap_kosong_periode_tetap_menghasilkan_file_valid(): void
    {
        $this->pegawaiA->delete();
        $this->pegawaiB->delete();

        $response = $this->actingAs($this->admin)->get(route('admin.rekap.periode.word', [
            'tahun' => 2030,
            'bulan' => 1,
        ]));

        $response
            ->assertOk()
            ->assertDownload('Rekap_Periode_2030_01.docx');

        $path = $this->pathUnduhan($response);
        $this->assertGreaterThan(0, filesize($path));
        $this->assertStringContainsString('REKAP KALENDER PEGAWAI PER PERIODE', $this->teksDocx($path));
    }
}
