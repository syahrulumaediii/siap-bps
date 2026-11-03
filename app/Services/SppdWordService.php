<?php

namespace App\Services;

use App\Models\PengaturanLaporan;
use App\Models\Sppd;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;

class SppdWordService
{
    /**
     * Path file template SPPD aktif.
     */
    public function templatePath(): string
    {
        return storage_path('app/templates/sppd.docx');
    }

    /**
     * Pastikan template SPPD tersedia pada disk. Buat template standar jika belum ada.
     */
    public function pastikanTemplateTersedia(): string
    {
        $path = $this->templatePath();

        if (File::isFile($path)) {
            return $path;
        }

        File::ensureDirectoryExists(dirname($path));

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 900,
            'marginBottom' => 900,
            'marginLeft' => 1000,
            'marginRight' => 900,
        ]);

        // Kop Surat BPS
        $section->addText('BADAN PUSAT STATISTIK', ['bold' => true, 'size' => 13], ['alignment' => 'center']);
        $section->addText('KABUPATEN CIREBON', ['bold' => true, 'size' => 13], ['alignment' => 'center']);
        $section->addText('Jl. Sunan Kalijaga No. 8, Sumber, Cirebon, Jawa Barat 45611', ['size' => 9, 'color' => '475569'], ['alignment' => 'center']);
        $section->addText(str_repeat('―', 58), ['size' => 9, 'bold' => true], ['alignment' => 'center']);

        $section->addTextBreak(1);
        $section->addText('SURAT PERINTAH PERJALANAN DINAS (SPPD)', ['bold' => true, 'size' => 12, 'underline' => 'single'], ['alignment' => 'center']);
        $section->addText('Nomor: ${nomor_sppd}', ['bold' => true, 'size' => 10], ['alignment' => 'center']);
        $section->addTextBreak(1);

        // Tabel Rincian SPPD
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ];
        $phpWord->addTableStyle('SppdTable', $tableStyle);
        $table = $section->addTable('SppdTable');

        $barisData = [
            ['1.', 'Pejabat Pembuat Komitmen / Pemberi Tugas', '${nama_penandatangan}'],
            ['2.', 'Nama Pegawai yang diperintahkan', '${nama_pegawai}'],
            ['3.', 'a. NIP\nb. Jabatan', 'a. ${nip}\nb. ${jabatan}'],
            ['4.', 'Tingkat Biaya Perjalanan Dinas', 'Tingkat Standar / Riil'],
            ['5.', 'Maksud Perjalanan Dinas', '${maksud_perjalanan}'],
            ['6.', 'Alat angkut yang dipergunakan', '${alat_angkut}'],
            ['7.', 'a. Tempat berangkat\nb. Tempat tujuan', 'a. ${kota_asal}\nb. ${kota_tujuan}'],
            ['8.', 'a. Tanggal berangkat\nb. Tanggal harus kembali\nc. Lamanya perjalanan dinas', "a. \${tanggal_berangkat}\nb. \${tanggal_kembali}\nc. \${durasi_hari} hari"],
            ['9.', 'Dasar Surat Tugas', 'Nomor: ${nomor_surat_tugas}'],
            ['10.', 'Jumlah Anggaran / Total Biaya', '${total_biaya}'],
        ];

        foreach ($barisData as $baris) {
            $table->addRow();
            $table->addCell(500)->addText($baris[0], ['size' => 9.5]);
            $table->addCell(3500)->addText($baris[1], ['size' => 9.5]);
            $table->addCell(5200)->addText($baris[2], ['size' => 9.5]);
        }

        $section->addTextBreak(2);

        // Tanda Tangan Pejabat
        $tandaTanganTable = $section->addTable();
        $tandaTanganTable->addRow();
        $tandaTanganTable->addCell(4500)->addText('');
        $cellKanan = $tandaTanganTable->addCell(4700);
        $cellKanan->addText('Dikeluarkan di: Sumber, Cirebon', ['size' => 9.5]);
        $cellKanan->addText('Pada tanggal: ${tanggal_berangkat}', ['size' => 9.5]);
        $cellKanan->addTextBreak(1);
        $cellKanan->addText('${jabatan_penandatangan}', ['bold' => true, 'size' => 9.5]);
        $cellKanan->addTextBreak(3);
        $cellKanan->addText('${nama_penandatangan}', ['bold' => true, 'underline' => 'single', 'size' => 9.5]);

        IOFactory::createWriter($phpWord, 'Word2007')->save($path);
        clearstatcache(true, $path);

        return $path;
    }

    /**
     * Generate file Word SPPD terisi untuk diunduh.
     */
    public function generateSppdWord(Sppd $sppd): string
    {
        $pathTemplate = $this->pastikanTemplateTersedia();

        $processor = new TemplateProcessor($pathTemplate);
        $pengaturan = PengaturanLaporan::query()->first();

        $namaPenandatangan = $sppd->pejabatPemberiTugas?->name
            ?: ($pengaturan?->nama_penandatangan ?: 'Kepala BPS Kabupaten Cirebon');

        $jabatanPenandatangan = $sppd->pejabatPemberiTugas?->jabatan
            ?: ($pengaturan?->jabatan_penandatangan ?: 'Kepala BPS Kabupaten Cirebon');

        $data = [
            'nomor_sppd' => $sppd->nomor_sppd ?: '—',
            'nomor_surat_tugas' => $sppd->nomor_surat_tugas ?: ($sppd->agenda?->no_surat_tugas ?: '—'),
            'nama_pegawai' => $sppd->user?->name ?: '—',
            'nip' => $sppd->user?->nip ?: '—',
            'jabatan' => $sppd->user?->jabatan ?: '—',
            'kota_asal' => $sppd->kota_asal,
            'kota_tujuan' => $sppd->kota_tujuan,
            'tanggal_berangkat' => $sppd->tanggal_berangkat?->translatedFormat('d F Y') ?: '—',
            'tanggal_kembali' => $sppd->tanggal_kembali?->translatedFormat('d F Y') ?: '—',
            'durasi_hari' => (string) $sppd->durasiHari(),
            'alat_angkut' => $sppd->alat_angkut ?: 'Kendaraan Dinas / Angkutan Umum',
            'maksud_perjalanan' => $sppd->maksud_perjalanan,
            'total_biaya' => $sppd->totalBiayaFormatted(),
            'nama_penandatangan' => $namaPenandatangan,
            'jabatan_penandatangan' => $jabatanPenandatangan,
        ];

        $variabel = $processor->getVariables();

        foreach ($data as $kunci => $nilai) {
            if (in_array($kunci, $variabel, true)) {
                $processor->setValue($kunci, $this->escapeNilaiTemplate((string) $nilai));
            }
        }

        $tempPath = storage_path('app/temp/sppd-'.Str::uuid()->toString().'.docx');
        File::ensureDirectoryExists(dirname($tempPath));

        $processor->saveAs($tempPath);

        return $tempPath;
    }

    /**
     * Escape karakter khusus untuk XML docx.
     */
    private function escapeNilaiTemplate(string $nilai): string
    {
        return htmlspecialchars($nilai, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
