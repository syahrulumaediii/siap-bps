<?php

namespace Tests\Feature\Laporan;

use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\PengaturanLaporan;
use App\Models\Tim;
use App\Models\User;
use App\Services\TemplateLaporanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Tests\Feature\Rekap\BuildsRekapData;
use Tests\TestCase;
use ZipArchive;

abstract class LaporanTestCase extends TestCase
{
    use BuildsRekapData;
    use RefreshDatabase;

    protected string $templateRoot;

    protected string $tempRoot;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow('2026-10-25 10:00:00');

        $token = Str::uuid()->toString();
        $this->templateRoot = storage_path('framework/testing/laporan/'.$token.'/templates');
        $this->tempRoot = storage_path('framework/testing/laporan/'.$token.'/temp');

        Storage::forgetDisk(['templates', 'laporan_temp']);
        config([
            'filesystems.disks.templates.root' => $this->templateRoot,
            'filesystems.disks.laporan_temp.root' => $this->tempRoot,
        ]);

        File::ensureDirectoryExists($this->templateRoot);
        File::ensureDirectoryExists($this->tempRoot);
    }

    protected function tearDown(): void
    {
        Storage::forgetDisk(['templates', 'laporan_temp']);

        if (isset($this->templateRoot)) {
            File::deleteDirectory(dirname($this->templateRoot));
        }

        Carbon::setTestNow();

        parent::tearDown();
    }

    /**
     * Create both default templates in the isolated test storage.
     */
    protected function siapkanTemplateDefault(): void
    {
        app(TemplateLaporanService::class)->pastikanTemplateDefault();
    }

    /**
     * Create the initial report setting for a test.
     */
    protected function buatPengaturanLaporan(array $overrides = []): PengaturanLaporan
    {
        return PengaturanLaporan::factory()->create($overrides);
    }

    /**
     * Build a complete agenda with all report relations.
     *
     * @param  array<string, mixed>  $overrides
     */
    protected function buatAgendaLaporan(
        User $pegawai,
        Kegiatan $kegiatan,
        JenisKepentingan $jenis,
        Kecamatan $kecamatan,
        array $overrides = []
    ): Agenda {
        return $this->buatAgenda($pegawai, $kegiatan, '2026-10-22', '2026-10-24', array_merge([
            'jenis_kepentingan_id' => $jenis->id,
            'kecamatan_id' => $kecamatan->id,
            'tujuan_lain' => null,
            'no_surat_tugas' => 'ST/2026/001',
            'keterangan' => 'Keterangan perjalanan dinas.',
            'laporan' => "Laporan baris pertama.\nLaporan baris kedua.",
        ], $overrides));
    }

    /**
     * Build a small valid custom DOCX template.
     */
    protected function buatTemplateKustom(string $isi = 'TEMPLATE KUSTOM ${nama_pegawai}'): string
    {
        $path = $this->tempRoot.'/kustom-'.Str::uuid()->toString().'.docx';
        File::ensureDirectoryExists(dirname($path));

        $document = new PhpWord;
        $section = $document->addSection();
        $section->addText($isi);

        IOFactory::createWriter($document, 'Word2007')->save($path);

        return $path;
    }

    /**
     * Extract readable text from a DOCX package.
     */
    protected function teksDocx(string $path): string
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            $this->fail('Dokumen Word tidak dapat dibuka sebagai arsip DOCX.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        $this->assertIsString($xml);

        $xml = str_replace(
            ['</w:p>', '</w:tr>', '</w:tc>', '<w:br/>'],
            ["\n", "\n", ' | ', "\n"],
            $xml
        );

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    /**
     * Extract raw document XML from a DOCX package.
     */
    protected function xmlDocx(string $path): string
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            $this->fail('Dokumen Word tidak dapat dibuka sebagai arsip DOCX.');
        }

        $xml = $zip->getFromName('word/document.xml');
        $zip->close();

        $this->assertIsString($xml);

        return $xml;
    }

    /**
     * Get the temporary path from a download response.
     */
    protected function pathUnduhan(mixed $response): string
    {
        if ($response instanceof TestResponse) {
            $response = $response->baseResponse;
        }

        $this->assertInstanceOf(BinaryFileResponse::class, $response);

        return $response->getFile()->getPathname();
    }

    /**
     * Create a standard team/employee/activity/destination set.
     *
     * @return array{tim: Tim, pegawai: User, kegiatan: Kegiatan, jenis: JenisKepentingan, kecamatan: Kecamatan}
     */
    protected function dataDasarLaporan(string $namaPegawai = 'Pegawai Laporan'): array
    {
        $tim = $this->buatTim('Tim Laporan');
        $pegawai = $this->buatPegawai($namaPegawai, $tim, [
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/c',
            'status_kepegawaian' => 'PNS',
            'unit_kerja' => 'BPS Kabupaten Cirebon',
        ]);
        $kegiatan = $this->buatKegiatan('Survei Ekonomi', $tim, [
            'kode' => 'SE',
            'ketua_tim_id' => $pegawai->id,
            'warna' => '#2563EB',
        ]);
        $jenis = $this->buatJenisKepentingan('Dalam Kota');
        $kecamatan = $this->buatKecamatan('Sumber', '010');

        return compact('tim', 'pegawai', 'kegiatan', 'jenis', 'kecamatan');
    }
}
