<?php

namespace Tests\Feature\Pengeluaran;

use App\Enums\Role;
use App\Models\Agenda;
use App\Models\Kuitansi;
use App\Models\PengaturanLaporan;
use App\Models\PengeluaranRiil;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgendaPengeluaranRiilTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('dokumentasi');
    }

    public function test_detail_agenda_menampilkan_kartu_pengeluaran_riil_dan_kuitansi(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $response = $this->actingAs($pegawai)->get(route('agenda.show', $agenda));

        $response->assertOk();
        $response->assertSee('Pengeluaran Riil & Kuitansi', false);
        $response->assertSee('Kelola Pengeluaran & Kuitansi', false);
        $response->assertSee(route('agenda.pengeluaran.index', $agenda));
        $response->assertDontSee('Surat Perintah Perjalanan Dinas (SPPD)');
    }

    public function test_pegawai_dapat_mencatat_pengeluaran_riil_langsung_pada_agenda_kegiatan(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        $fileBukti = UploadedFile::fake()->create('nota_bensin.jpg', 200, 'image/jpeg');

        // Buka form tambah
        $formResponse = $this->actingAs($pegawai)->get(route('agenda.pengeluaran.create', $agenda));
        $formResponse->assertOk();

        // Submit form
        $postResponse = $this->actingAs($pegawai)->post(route('agenda.pengeluaran.store', $agenda), [
            'tanggal_pengeluaran' => '2026-11-05',
            'jenis_pengeluaran' => 'Transport',
            'uraian' => 'BBM Mobil Operasional Sensus',
            'nominal' => 150000,
            'lokasi' => 'Kecamatan Ciledug',
            'bukti' => [$fileBukti],
        ]);

        $postResponse->assertRedirect(route('agenda.pengeluaran.index', $agenda));
        $postResponse->assertSessionHas('success');

        $this->assertDatabaseHas('pengeluaran_riil', [
            'agenda_id' => $agenda->id,
            'jenis_pengeluaran' => 'Transport',
            'nominal' => 150000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DRAFT,
            'created_by' => $pegawai->id,
        ]);

        $pengeluaran = PengeluaranRiil::where('agenda_id', $agenda->id)
            ->where('uraian', 'BBM Mobil Operasional Sensus')
            ->first();
        $this->assertNotNull($pengeluaran);
        $this->assertCount(1, $pengeluaran->bukti);
        Storage::disk('dokumentasi')->assertExists($pengeluaran->bukti->first()->path);

        // Halaman indeks agenda pengeluaran menampilkan item
        $indexResponse = $this->actingAs($pegawai)->get(route('agenda.pengeluaran.index', $agenda));
        $indexResponse->assertOk();
        $indexResponse->assertSee('BBM Mobil Operasional Sensus');
        $indexResponse->assertSee('Rp 150.000');
    }

    public function test_pegawai_dapat_membuat_kuitansi_langsung_pada_agenda_kegiatan(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        // Catat pengeluaran dulu
        PengeluaranRiil::factory()->create([
            'agenda_id' => $agenda->id,
            'nominal' => 200000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'created_by' => $pegawai->id,
        ]);

        // Buka form kuitansi
        $createResponse = $this->actingAs($pegawai)->get(route('agenda.kuitansi.create', $agenda));
        $createResponse->assertOk();

        // Simpan kuitansi
        $storeResponse = $this->actingAs($pegawai)->post(route('agenda.kuitansi.store', $agenda), [
            'nomor_kuitansi' => '009/KUIT/11/2026',
            'tanggal' => '2026-11-06',
            'penerima' => $pegawai->name,
            'nominal' => 200000,
            'keterangan' => 'Biaya Pelaksanaan Kegiatan Sensus Lapangan',
        ]);

        $storeResponse->assertRedirect(route('agenda.pengeluaran.index', $agenda));
        $storeResponse->assertSessionHas('success');

        $this->assertDatabaseHas('kuitansi', [
            'agenda_id' => $agenda->id,
            'nomor_kuitansi' => '009/KUIT/11/2026',
            'nominal' => 200000,
            'penerima' => $pegawai->name,
        ]);

        $kuitansi = Kuitansi::where('agenda_id', $agenda->id)
            ->where('nomor_kuitansi', '009/KUIT/11/2026')
            ->first();
        $this->assertNotNull($kuitansi);

        // Pratinjau kuitansi
        $showResponse = $this->actingAs($pegawai)->get(route('agenda.kuitansi.show', [$agenda, $kuitansi]));
        $showResponse->assertOk();
        $showResponse->assertSee('009/KUIT/11/2026');
        $showResponse->assertSee('KWITANSI');
    }

    public function test_unduh_word_dan_pdf_pengeluaran_dan_kuitansi_agenda(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $agenda = Agenda::factory()->create(['user_id' => $pegawai->id]);

        PengaturanLaporan::create([
            'nama_penandatangan' => 'Drs. Ahmad Dahlan, M.Si',
            'jabatan_penandatangan' => 'Kepala BPS Kabupaten Cirebon',
            'tempat_cetak' => 'Sumber, Cirebon',
        ]);

        PengeluaranRiil::factory()->create([
            'agenda_id' => $agenda->id,
            'nominal' => 125000,
            'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'created_by' => $pegawai->id,
        ]);

        $kuitansi = Kuitansi::create([
            'agenda_id' => $agenda->id,
            'nomor_kuitansi' => '012/KUIT/11/2026',
            'tanggal' => '2026-11-06',
            'penerima' => $pegawai->name,
            'nominal' => 125000,
            'keterangan' => 'Biaya Transport Lokal Kegiatan',
            'status' => Kuitansi::STATUS_DRAFT,
            'created_by' => $pegawai->id,
        ]);

        // Unduh Word Pengeluaran Riil
        $wordPengeluaran = $this->actingAs($pegawai)->get(route('agenda.pengeluaran.unduh-word', $agenda));
        $wordPengeluaran->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $wordPengeluaran->headers->get('content-type')
        );

        // Unduh Word Kuitansi
        $wordKuitansi = $this->actingAs($pegawai)->get(route('agenda.kuitansi.unduh-word', [$agenda, $kuitansi]));
        $wordKuitansi->assertOk();
        $this->assertEquals(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            $wordKuitansi->headers->get('content-type')
        );
    }

    public function test_agenda_baru_otomatis_membuat_pengeluaran_riil_dan_kuitansi_sesuai_kecamatan(): void
    {
        $pegawai = User::factory()->create(['role' => Role::Pegawai]);
        $kecamatan = \App\Models\Kecamatan::factory()->create([
            'nama' => 'SEDONG',
            'nilai_transport' => 160000,
        ]);
        $kegiatan = \App\Models\Kegiatan::factory()->create([
            'nama' => 'Pelatihan Singkat Seruti',
        ]);
        $jenisKepentingan = \App\Models\JenisKepentingan::factory()->create([
            'nama' => 'Dalam Kota',
        ]);

        $postData = [
            'kegiatan_id' => $kegiatan->id,
            'jenis_kepentingan_id' => $jenisKepentingan->id,
            'kecamatan_id' => $kecamatan->id,
            'tanggal_mulai' => '2026-11-22',
            'tanggal_selesai' => '2026-11-23',
            'no_surat_tugas' => 'B-2365/32090/KP.650/2026',
        ];

        $response = $this->actingAs($pegawai)->post(route('agenda.store'), $postData);
        $response->assertSessionHasNoErrors();

        $agenda = Agenda::where('no_surat_tugas', 'B-2365/32090/KP.650/2026')->first();
        $this->assertNotNull($agenda);

        // Pengeluaran Riil otomatis terbuat dan nominal sesuai nilai transport kecamatan
        $this->assertDatabaseHas('pengeluaran_riil', [
            'agenda_id' => $agenda->id,
            'jenis_pengeluaran' => 'Transport',
            'nominal' => 160000,
            'lokasi' => 'SEDONG',
        ]);

        // Kuitansi otomatis terbuat dan nominal sinkron
        $this->assertDatabaseHas('kuitansi', [
            'agenda_id' => $agenda->id,
            'nominal' => 160000,
            'penerima' => $pegawai->name,
        ]);

        $detailResponse = $this->actingAs($pegawai)->get(route('agenda.show', $agenda));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Rp 160.000');
    }
}
