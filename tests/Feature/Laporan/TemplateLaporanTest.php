<?php

namespace Tests\Feature\Laporan;

use App\Models\User;
use App\Services\TemplateLaporanService;
use Database\Seeders\PengaturanLaporanSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use ZipArchive;

class TemplateLaporanTest extends LaporanTestCase
{
    private User $admin;

    private User $pegawai;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->pegawai = $this->buatPegawai('Pegawai Template');
        $this->siapkanTemplateDefault();
    }

    public function test_admin_dapat_membuka_halaman_template_dan_melihat_placeholder(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.template-laporan.index'));

        $response
            ->assertOk()
            ->assertSee('Template Laporan Word')
            ->assertSee('Template Laporan Kegiatan')
            ->assertSee('Template Laporan Translok')
            ->assertSee('Tersedia')
            ->assertSee('Unduh Template Aktif')
            ->assertSee('Simpan Template')
            ->assertSee('nama_pegawai')
            ->assertSee('tanggal_pelaksanaan')
            ->assertSee('nama_penandatangan')
            ->assertDontSee($this->templateRoot)
            ->assertDontSee(storage_path('app/templates'));
    }

    public function test_pegawai_mendapat_403_pada_seluruh_route_template(): void
    {
        $this->actingAs($this->pegawai)
            ->get(route('admin.template-laporan.index'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->post(route('admin.template-laporan.kegiatan.update'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->post(route('admin.template-laporan.translok.update'))
            ->assertForbidden();

        $this->actingAs($this->pegawai)
            ->get(route('admin.template-laporan.download', ['jenis' => 'kegiatan']))
            ->assertForbidden();
    }

    public function test_template_default_kegiatan_dan_translok_tersedia_dan_valid_setelah_seed(): void
    {
        $this->seed(PengaturanLaporanSeeder::class);

        $pathKegiatan = Storage::disk('templates')->path('laporan_kegiatan.docx');
        $pathTranslok = Storage::disk('templates')->path('laporan_translok.docx');

        $this->assertFileExists($pathKegiatan);
        $this->assertFileExists($pathTranslok);

        $variabelKegiatan = (new TemplateProcessor($pathKegiatan))->getVariables();
        $variabelTranslok = (new TemplateProcessor($pathTranslok))->getVariables();

        $this->assertEqualsCanonicalizing(
            [
                'nomor_surat_tugas',
                'tanggal_surat_tugas',
                'nama_kegiatan',
                'tujuan_lokasi',
                'tanggal_pelaksanaan',
                'hasil_kegiatan',
                'nama_pegawai_tanpa_gelar',
            ],
            $variabelKegiatan
        );
        $this->assertEqualsCanonicalizing(
            TemplateLaporanService::PLACEHOLDER_TRANSLOK,
            $variabelTranslok
        );

        $this->assertStringContainsString('LAPORAN HASIL PERJALANAN DINAS', $this->teksDocx($pathTranslok));
    }

    public function test_template_translok_default_memakai_logo_baru_dan_empat_bagian_laporan(): void
    {
        $path = Storage::disk('templates')->path('laporan_translok.docx');
        $teks = $this->teksDocx($path);

        foreach ([
            'LAPORAN HASIL PERJALANAN DINAS',
            'SURAT PERNYATAAN',
            'DAFTAR PENGELUARAN RIIL',
            'KWITANSI',
        ] as $judul) {
            $this->assertStringContainsString($judul, $teks);
        }

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path));
        $logo = $zip->getFromName('word/media/image2.png');
        $zip->close();

        $this->assertIsString($logo);
        $this->assertSame(md5_file(base_path('image/logo.png')), md5($logo));
    }

    public function test_admin_dapat_mengunduh_template_aktif_dengan_content_type_docx(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.template-laporan.download', ['jenis' => 'kegiatan']));

        $response
            ->assertOk()
            ->assertDownload('Template_Laporan_Kegiatan.docx')
            ->assertHeader(
                'content-type',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
            );

        $responseTranslok = $this->actingAs($this->admin)
            ->get(route('admin.template-laporan.download', ['jenis' => 'translok']));

        $responseTranslok
            ->assertOk()
            ->assertDownload('Template_Laporan_Translok.docx');
    }

    public function test_admin_dapat_mengunggah_template_docx_valid_untuk_kegiatan_dan_translok(): void
    {
        $pathKegiatan = Storage::disk('templates')->path('laporan_kegiatan.docx');
        $pathTranslok = Storage::disk('templates')->path('laporan_translok.docx');
        $hashKegiatan = md5_file($pathKegiatan);
        $hashTranslok = md5_file($pathTranslok);

        $kegiatan = $this->buatTemplateKustom('TEMPLATE KEGIATAN BARU ${nama_pegawai}');
        $translok = $this->buatTemplateKustom('TEMPLATE TRANSLOK BARU ${nama_pegawai}');

        $this->actingAs($this->admin)
            ->post(route('admin.template-laporan.kegiatan.update'), [
                'template' => UploadedFile::fake()->createWithContent(
                    'kegiatan.docx',
                    file_get_contents($kegiatan)
                ),
            ])
            ->assertRedirect(route('admin.template-laporan.index'))
            ->assertSessionHas('success');

        $this->actingAs($this->admin)
            ->post(route('admin.template-laporan.translok.update'), [
                'template' => UploadedFile::fake()->createWithContent(
                    'translok.docx',
                    file_get_contents($translok)
                ),
            ])
            ->assertRedirect(route('admin.template-laporan.index'))
            ->assertSessionHas('success');

        $this->assertNotSame($hashKegiatan, md5_file($pathKegiatan));
        $this->assertNotSame($hashTranslok, md5_file($pathTranslok));
        $this->assertSame('TEMPLATE KEGIATAN BARU ${nama_pegawai}', trim($this->teksDocx($pathKegiatan)));
        $this->assertSame('TEMPLATE TRANSLOK BARU ${nama_pegawai}', trim($this->teksDocx($pathTranslok)));
        $this->assertContains('nama_pegawai', (new TemplateProcessor($pathKegiatan))->getVariables());
        $this->assertContains('nama_pegawai', (new TemplateProcessor($pathTranslok))->getVariables());
    }

    public function test_file_selain_docx_ditolak(): void
    {
        $path = Storage::disk('templates')->path('laporan_kegiatan.docx');
        $hash = md5_file($path);

        $this->actingAs($this->admin)
            ->from(route('admin.template-laporan.index'))
            ->post(route('admin.template-laporan.kegiatan.update'), [
                'template' => UploadedFile::fake()->create('template.pdf', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.template-laporan.index'))
            ->assertSessionHasErrors('template');

        $this->assertSame($hash, md5_file($path));
    }

    public function test_file_lebih_dari_lima_megabyte_ditolak_dan_template_lama_tetap_utuh(): void
    {
        $path = Storage::disk('templates')->path('laporan_kegiatan.docx');
        $hash = md5_file($path);

        $this->actingAs($this->admin)
            ->from(route('admin.template-laporan.index'))
            ->post(route('admin.template-laporan.kegiatan.update'), [
                'template' => UploadedFile::fake()->create(
                    'besar.docx',
                    6000,
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
                ),
            ])
            ->assertRedirect(route('admin.template-laporan.index'))
            ->assertSessionHasErrors('template');

        $this->assertSame($hash, md5_file($path));
    }

    public function test_file_docx_palsu_atau_rusak_ditolak_dan_template_lama_tidak_berubah(): void
    {
        $path = Storage::disk('templates')->path('laporan_kegiatan.docx');
        $hash = md5_file($path);

        $palsu = $this->tempRoot.'/palsu.docx';
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($palsu, ZipArchive::CREATE | ZipArchive::OVERWRITE));
        $zip->addFromString('word/document.xml', '<not-a-valid-word-document');
        $zip->close();

        $this->actingAs($this->admin)
            ->from(route('admin.template-laporan.index'))
            ->post(route('admin.template-laporan.kegiatan.update'), [
                'template' => UploadedFile::fake()->createWithContent(
                    'palsu.docx',
                    file_get_contents($palsu)
                ),
            ])
            ->assertRedirect(route('admin.template-laporan.index'))
            ->assertSessionHasErrors('template');

        $this->assertSame($hash, md5_file($path));
        $this->assertStringContainsString('${nama_pegawai_tanpa_gelar}', $this->teksDocx($path));
    }
}
