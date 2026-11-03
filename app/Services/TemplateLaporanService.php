<?php

namespace App\Services;

use App\Exceptions\LaporanTemplateException;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;
use Throwable;
use ZipArchive;

class TemplateLaporanService
{
    public const JENIS_KEGIATAN = 'kegiatan';

    public const JENIS_TRANSLOK = 'translok';

    /**
     * Placeholder yang didukung template laporan kegiatan.
     *
     * @var array<int, string>
     */
    public const PLACEHOLDER_KEGIATAN = [
        'nomor_surat_tugas',
        'tanggal_surat_tugas',
        'nama_kegiatan',
        'tujuan_lokasi',
        'tanggal_pelaksanaan',
        'hasil_kegiatan',
        'nama_pegawai_tanpa_gelar',
        'nama_pegawai',
        'nip',
        'jabatan',
        'golongan',
        'status_kepegawaian',
        'unit_kerja',
        'tim_utama',
        'kode_kegiatan',
        'tim_kegiatan',
        'ketua_tim',
        'jenis_kepentingan',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_hari',
        'tujuan',
        'keterangan',
        'laporan',
        'tanggal_cetak',
        'nama_penandatangan',
        'jabatan_penandatangan',
    ];

    /**
     * Placeholder yang didukung template laporan translok.
     *
     * @var array<int, string>
     */
    public const PLACEHOLDER_TRANSLOK = [
        'nama_pegawai_tanpa_gelar',
        'nip',
        'jabatan_tanpa_unit',
        'pangkat_golongan',
        'unit_kerja',
        'nama_kegiatan',
        'nomor_surat_tugas',
        'tanggal_surat_tugas',
        'tanggal_pelaksanaan',
        'tanggal_selesai',
        'tujuan_lokasi',
        'hasil_kegiatan',
        'tanggal_cetak_hari',
    ];

    /**
     * Get the template storage disk.
     */
    public function disk(): Filesystem
    {
        return Storage::disk('templates');
    }

    /**
     * Get the temporary report storage disk.
     */
    public function tempDisk(): Filesystem
    {
        return Storage::disk('laporan_temp');
    }

    /**
     * Get the supported report type label.
     */
    public function label(string $jenis): string
    {
        return match ($jenis) {
            self::JENIS_KEGIATAN => 'Template Laporan Kegiatan',
            self::JENIS_TRANSLOK => 'Template Laporan Translok',
            default => throw new InvalidArgumentException('Jenis template laporan tidak dikenali.'),
        };
    }

    /**
     * Get the fixed active template file name.
     */
    public function namaFile(string $jenis): string
    {
        return match ($jenis) {
            self::JENIS_KEGIATAN => 'laporan_kegiatan.docx',
            self::JENIS_TRANSLOK => 'laporan_translok.docx',
            default => throw new InvalidArgumentException('Jenis template laporan tidak dikenali.'),
        };
    }

    /**
     * Get the absolute path of an active template.
     */
    public function path(string $jenis): string
    {
        return $this->disk()->path($this->namaFile($jenis));
    }

    /**
     * Determine whether an active template exists.
     */
    public function ada(string $jenis): bool
    {
        return $this->disk()->exists($this->namaFile($jenis))
            && filesize($this->path($jenis)) > 0;
    }

    /**
     * Get supported placeholders for a report type.
     *
     * @return array<int, string>
     */
    public function placeholders(string $jenis): array
    {
        return match ($jenis) {
            self::JENIS_KEGIATAN => self::PLACEHOLDER_KEGIATAN,
            self::JENIS_TRANSLOK => self::PLACEHOLDER_TRANSLOK,
            default => throw new InvalidArgumentException('Jenis template laporan tidak dikenali.'),
        };
    }

    /**
     * Get template metadata for the administrator page.
     *
     * @return array<string, mixed>
     */
    public function metadata(string $jenis): array
    {
        $tersedia = $this->ada($jenis);
        $path = $this->path($jenis);

        return [
            'jenis' => $jenis,
            'label' => $this->label($jenis),
            'nama_file' => $this->namaFile($jenis),
            'tersedia' => $tersedia,
            'diperbarui' => $tersedia
                ? $this->formatWaktu(filemtime($path))
                : null,
            'ukuran' => $tersedia ? $this->formatUkuranFile(filesize($path)) : null,
            'unduh_url' => route('admin.template-laporan.download', ['jenis' => $jenis]),
            'update_url' => route(
                $jenis === self::JENIS_KEGIATAN
                    ? 'admin.template-laporan.kegiatan.update'
                    : 'admin.template-laporan.translok.update'
            ),
            'placeholders' => $this->placeholders($jenis),
        ];
    }

    /**
     * Ensure both default templates exist without overwriting custom templates.
     */
    public function pastikanTemplateDefault(): void
    {
        foreach ([self::JENIS_KEGIATAN, self::JENIS_TRANSLOK] as $jenis) {
            if (! $this->ada($jenis)) {
                $this->buatTemplateDefault($jenis, true);
            }
        }
    }

    /**
     * Create a valid default template for the requested report type.
     */
    public function buatTemplateDefault(string $jenis, bool $timpa = false): void
    {
        $this->label($jenis);
        $path = $this->path($jenis);

        if (! $timpa && File::exists($path)) {
            return;
        }

        File::ensureDirectoryExists(dirname($path));

        if ($jenis === self::JENIS_KEGIATAN) {
            $sumber = resource_path('templates/laporan_kegiatan.docx');

            if (File::isFile($sumber) && File::copy($sumber, $path)) {
                clearstatcache(true, $path);

                return;
            }
        }

        if ($jenis === self::JENIS_TRANSLOK) {
            $sumber = resource_path('templates/laporan_translok.docx');

            if (File::isFile($sumber) && File::copy($sumber, $path)) {
                clearstatcache(true, $path);

                return;
            }
        }

        $document = new PhpWord;
        $document->setDefaultFontName('Arial');
        $document->setDefaultFontSize(10);

        $section = $document->addSection([
            'paperSize' => 'A4',
            'marginTop' => 850,
            'marginBottom' => 850,
            'marginLeft' => 1000,
            'marginRight' => 900,
        ]);

        $section->addText('BADAN PUSAT STATISTIK', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addText('KABUPATEN CIREBON', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addText(str_repeat('-', 92), ['size' => 8, 'color' => '64748B'], ['alignment' => 'center']);

        $section->addTextBreak(1);
        $section->addText(
            $jenis === self::JENIS_KEGIATAN ? 'LAPORAN KEGIATAN' : 'LAPORAN HASIL PERJALANAN DINAS',
            ['bold' => true, 'size' => 13, 'underline' => 'single'],
            ['alignment' => 'center']
        );
        $section->addTextBreak(1);

        if ($jenis === self::JENIS_KEGIATAN) {
            $this->tulisTemplateKegiatan($section);
        } else {
            $this->tulisTemplateTranslok($section);
        }

        IOFactory::createWriter($document, 'Word2007')->save($path);
        clearstatcache(true, $path);
    }

    /**
     * Validate and atomically replace one active template with an upload.
     */
    public function simpanUnggahan(string $jenis, UploadedFile $file): void
    {
        $this->label($jenis);

        $namaSementara = 'unggahan-'.Str::uuid()->toString().'.docx';
        $pathSementara = $this->tempDisk()->path($namaSementara);

        File::ensureDirectoryExists(dirname($pathSementara));

        if (! copy($file->getRealPath(), $pathSementara)) {
            throw LaporanTemplateException::unggahanTidakValid();
        }

        try {
            $this->validasiBerkasDocx($pathSementara);

            $pathTujuan = $this->path($jenis);
            File::ensureDirectoryExists(dirname($pathTujuan));

            if (! copy($pathSementara, $pathTujuan)) {
                throw LaporanTemplateException::unggahanTidakValid();
            }
        } finally {
            File::delete($pathSementara);
        }
    }

    /**
     * Validate that a file is a readable DOCX package.
     */
    public function validasiBerkasDocx(string $path): void
    {
        if (! File::isFile($path) || File::size($path) === 0) {
            throw LaporanTemplateException::unggahanTidakValid();
        }

        $zip = new ZipArchive;
        $dibuka = $zip->open($path);

        if ($dibuka !== true) {
            throw LaporanTemplateException::unggahanTidakValid();
        }

        if ($zip->locateName('word/document.xml') === false
            || $zip->locateName('[Content_Types].xml') === false
            || $zip->locateName('_rels/.rels') === false) {
            $zip->close();

            throw LaporanTemplateException::unggahanTidakValid();
        }

        $documentXml = $zip->getFromName('word/document.xml');
        $zip->close();

        if (! is_string($documentXml) || $documentXml === '') {
            throw LaporanTemplateException::unggahanTidakValid();
        }

        $libxmlSebelumnya = libxml_use_internal_errors(true);
        $xmlValid = simplexml_load_string($documentXml) !== false;
        libxml_clear_errors();
        libxml_use_internal_errors($libxmlSebelumnya);

        if (! $xmlValid) {
            throw LaporanTemplateException::unggahanTidakValid();
        }

        try {
            (new TemplateProcessor($path))->getVariables();
        } catch (Throwable) {
            throw LaporanTemplateException::unggahanTidakValid();
        }
    }

    /**
     * Format a file size for display.
     */
    public function formatUkuranFile(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            return number_format($bytes / (1024 * 1024), 2, ',', '.').' MB';
        }

        return number_format(max(1, $bytes) / 1024, 1, ',', '.').' KB';
    }

    /**
     * Format a filesystem timestamp in Indonesian.
     */
    private function formatWaktu(int|false $timestamp): ?string
    {
        if ($timestamp === false) {
            return null;
        }

        return now()
            ->setTimestamp($timestamp)
            ->timezone(config('app.timezone'))
            ->translatedFormat('d F Y, H:i').' WIB';
    }

    /**
     * Write the default activity report template body.
     */
    private function tulisTemplateKegiatan(Section $section): void
    {
        $section->addText('A. Identitas Pegawai', ['bold' => true, 'size' => 10]);
        $identitas = $section->addTable($this->gayaTabel());
        $this->tambahBarisTabel($identitas, 'Nama', '${nama_pegawai}');
        $this->tambahBarisTabel($identitas, 'NIP', '${nip}');
        $this->tambahBarisTabel($identitas, 'Jabatan', '${jabatan}');
        $this->tambahBarisTabel($identitas, 'Golongan', '${golongan}');
        $this->tambahBarisTabel($identitas, 'Status Kepegawaian', '${status_kepegawaian}');
        $this->tambahBarisTabel($identitas, 'Unit Kerja', '${unit_kerja}');
        $this->tambahBarisTabel($identitas, 'Tim Utama', '${tim_utama}');

        $section->addTextBreak(1);
        $section->addText('B. Informasi Kegiatan', ['bold' => true, 'size' => 10]);
        $kegiatan = $section->addTable($this->gayaTabel());
        $this->tambahBarisTabel($kegiatan, 'Nama Kegiatan', '${nama_kegiatan}');
        $this->tambahBarisTabel($kegiatan, 'Kode Kegiatan', '${kode_kegiatan}');
        $this->tambahBarisTabel($kegiatan, 'Tim Kegiatan', '${tim_kegiatan}');
        $this->tambahBarisTabel($kegiatan, 'Ketua Tim', '${ketua_tim}');
        $this->tambahBarisTabel($kegiatan, 'Jenis Kepentingan', '${jenis_kepentingan}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Mulai', '${tanggal_mulai}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Selesai', '${tanggal_selesai}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Pelaksanaan', '${tanggal_pelaksanaan}');
        $this->tambahBarisTabel($kegiatan, 'Durasi', '${durasi_hari}');
        $this->tambahBarisTabel($kegiatan, 'Tujuan', '${tujuan}');
        $this->tambahBarisTabel($kegiatan, 'Nomor Surat Tugas', '${nomor_surat_tugas}');

        $section->addTextBreak(1);
        $section->addText('C. Keterangan Laporan Kegiatan', ['bold' => true, 'size' => 10]);
        $section->addText('Keterangan:', ['bold' => true, 'size' => 9]);
        $section->addText('${keterangan}', ['size' => 9], ['spaceAfter' => 120]);
        $section->addText('Laporan:', ['bold' => true, 'size' => 9]);
        $section->addText('${laporan}', ['size' => 9], ['spaceAfter' => 160]);

        $this->tulisBlokTandaTangan($section);
    }

    /**
     * Write the default local transport report template body.
     */
    private function tulisTemplateTranslok(Section $section): void
    {
        $section->addText('A. Identitas Pegawai', ['bold' => true, 'size' => 10]);
        $identitas = $section->addTable($this->gayaTabel());
        $this->tambahBarisTabel($identitas, 'Nama', '${nama_pegawai_tanpa_gelar}');
        $this->tambahBarisTabel($identitas, 'NIP', '${nip}');
        $this->tambahBarisTabel($identitas, 'Jabatan', '${jabatan_tanpa_unit}');
        $this->tambahBarisTabel($identitas, 'Pangkat/Golongan', '${pangkat_golongan}');
        $this->tambahBarisTabel($identitas, 'Unit Kerja', '${unit_kerja}');

        $section->addTextBreak(1);
        $section->addText('B. Informasi Perjalanan Dinas', ['bold' => true, 'size' => 10]);
        $kegiatan = $section->addTable($this->gayaTabel());
        $this->tambahBarisTabel($kegiatan, 'Kegiatan', '${nama_kegiatan}');
        $this->tambahBarisTabel($kegiatan, 'Nomor Surat Tugas', '${nomor_surat_tugas}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Surat Tugas', '${tanggal_surat_tugas}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Pelaksanaan', '${tanggal_pelaksanaan}');
        $this->tambahBarisTabel($kegiatan, 'Tanggal Selesai', '${tanggal_selesai}');
        $this->tambahBarisTabel($kegiatan, 'Tujuan', '${tujuan_lokasi}');

        $section->addTextBreak(1);
        $section->addText('C. Hasil yang Dicapai', ['bold' => true, 'size' => 10]);
        $section->addText('${hasil_kegiatan}', ['size' => 9], ['spaceAfter' => 160]);
        $section->addText('${tanggal_cetak_hari}', ['size' => 9], ['alignment' => 'right']);
    }

    /**
     * Add the print place/date and signature block.
     */
    private function tulisBlokTandaTangan(Section $section): void
    {
        $section->addText('${tanggal_cetak}', ['size' => 9], ['alignment' => 'right']);
        $section->addTextBreak(2);
        $section->addText('${nama_penandatangan}', ['bold' => true, 'size' => 9], ['alignment' => 'right']);
        $section->addText('${jabatan_penandatangan}', ['size' => 9], ['alignment' => 'right']);
    }

    /**
     * Add one label/value row to a template table.
     */
    private function tambahBarisTabel(Table $table, string $label, string $placeholder): void
    {
        $row = $table->addRow();
        $row->addCell(2800)->addText($label, ['size' => 9]);
        $row->addCell(6500)->addText($placeholder, ['size' => 9]);
    }

    /**
     * Get the default table styling.
     *
     * @return array<string, mixed>
     */
    private function gayaTabel(): array
    {
        return [
            'borderSize' => 4,
            'borderColor' => '94A3B8',
            'cellMargin' => 70,
            'alignment' => 'left',
        ];
    }
}
