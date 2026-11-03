<?php

namespace App\Services;

use App\Models\PengaturanLaporan;
use App\Models\Surat;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;

class SuratWordService
{
    /**
     * Path template Surat Keluar.
     */
    public function templateSuratKeluarPath(): string
    {
        return storage_path('app/templates/surat_keluar.docx');
    }

    /**
     * Path template Lembar Disposisi.
     */
    public function templateLembarDisposisiPath(): string
    {
        return storage_path('app/templates/lembar_disposisi.docx');
    }

    /**
     * Pastikan template surat_keluar.docx tersedia pada storage.
     */
    public function pastikanTemplateSuratKeluarTersedia(): string
    {
        $path = $this->templateSuratKeluarPath();

        if (File::isFile($path)) {
            return $path;
        }

        File::ensureDirectoryExists(dirname($path));

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10.5);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 800,
            'marginBottom' => 800,
            'marginLeft' => 1000,
            'marginRight' => 900,
        ]);

        // Kop Surat BPS
        $section->addText('BADAN PUSAT STATISTIK', ['bold' => true, 'size' => 12.5], ['alignment' => 'center']);
        $section->addText('KABUPATEN CIREBON', ['bold' => true, 'size' => 12.5], ['alignment' => 'center']);
        $section->addText('Jl. Sunan Kalijaga No. 8, Sumber, Cirebon, Jawa Barat 45611', ['size' => 8.5, 'color' => '475569'], ['alignment' => 'center']);
        $section->addText('Telepon: (0231) 321142 | Pos-el: bps3209@bps.go.id | Laman: cirebonkab.bps.go.id', ['size' => 8.5, 'color' => '475569'], ['alignment' => 'center']);
        $section->addText(str_repeat('―', 58), ['size' => 9, 'bold' => true], ['alignment' => 'center']);

        $section->addTextBreak(1);

        // Header surat keluar (Nomor, Sifat, Lampiran, Hal, Tanggal)
        $metaTable = $section->addTable(['borderSize' => 0, 'cellMargin' => 40]);
        $metaTable->addRow();

        $leftCell = $metaTable->addCell(5500);
        $leftCell->addText('Nomor       : ${nomor_surat}', ['size' => 10]);
        $leftCell->addText('Sifat          : ${sifat}', ['size' => 10]);
        $leftCell->addText('Lampiran   : -', ['size' => 10]);
        $leftCell->addText('Hal            : ${perihal}', ['bold' => true, 'size' => 10]);

        $rightCell = $metaTable->addCell(3700);
        $rightCell->addText('Sumber, ${tanggal_surat}', ['size' => 10], ['alignment' => 'right']);

        $section->addTextBreak(1);

        // Penerima
        $section->addText('Yth. ${penerima}', ['bold' => true, 'size' => 10.5]);
        $section->addText('di Tempat', ['size' => 10.5]);
        $section->addTextBreak(1);

        // Isi Surat
        $section->addText('${isi_surat}', ['size' => 10.5]);

        $section->addTextBreak(2);

        // Penutup & Tanda Tangan
        $signTable = $section->addTable(['borderSize' => 0]);
        $signTable->addRow();
        $signTable->addCell(5000); // blank left

        $signRight = $signTable->addCell(4200);
        $signRight->addText('${jabatan_penandatangan}', ['bold' => true, 'size' => 10.5], ['alignment' => 'center']);
        $signRight->addTextBreak(3);
        $signRight->addText('${nama_penandatangan}', ['bold' => true, 'underline' => 'single', 'size' => 10.5], ['alignment' => 'center']);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($path);

        return $path;
    }

    /**
     * Pastikan template lembar_disposisi.docx tersedia pada storage.
     */
    public function pastikanTemplateLembarDisposisiTersedia(): string
    {
        $path = $this->templateLembarDisposisiPath();

        if (File::isFile($path)) {
            return $path;
        }

        File::ensureDirectoryExists(dirname($path));

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 800,
            'marginBottom' => 800,
            'marginLeft' => 900,
            'marginRight' => 900,
        ]);

        // Kop Surat BPS
        $section->addText('BADAN PUSAT STATISTIK KABUPATEN CIREBON', ['bold' => true, 'size' => 12], ['alignment' => 'center']);
        $section->addText('LEMBAR DISPOSISI', ['bold' => true, 'size' => 14, 'underline' => 'single'], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ]);

        $table->addRow();
        $table->addCell(4600)->addText('Surat Dari : ${pengirim}', ['size' => 10]);
        $table->addCell(4600)->addText('Diterima Tanggal : ${tanggal_diterima}', ['size' => 10]);

        $table->addRow();
        $table->addCell(4600)->addText('Nomor Surat : ${nomor_surat}', ['size' => 10]);
        $table->addCell(4600)->addText('Sifat Surat : ${sifat}', ['size' => 10, 'bold' => true]);

        $table->addRow();
        $table->addCell(4600)->addText('Tanggal Surat : ${tanggal_surat}', ['size' => 10]);
        $table->addCell(4600)->addText('Batas Waktu : ${batas_waktu}', ['size' => 10]);

        $table->addRow();
        $cellHal = $table->addCell(9200, ['gridSpan' => 2]);
        $cellHal->addText('Perihal / Ringkasan Isi Surat:', ['bold' => true, 'size' => 10]);
        $cellHal->addText('${perihal}', ['bold' => true, 'size' => 10]);
        $cellHal->addText('${ringkasan}', ['size' => 9.5]);

        $table->addRow();
        $cellDisp = $table->addCell(9200, ['gridSpan' => 2]);
        $cellDisp->addText('DITERUSKAN KEPADA:', ['bold' => true, 'size' => 10]);
        $cellDisp->addText('${diteruskan_kepada}', ['size' => 10, 'bold' => true]);

        $table->addRow();
        $cellInst = $table->addCell(9200, ['gridSpan' => 2]);
        $cellInst->addText('DISPOSISI / INSTRUKSI PIMPINAN:', ['bold' => true, 'size' => 10]);
        $cellInst->addText('${instruksi}', ['size' => 10]);
        $cellInst->addTextBreak(2);

        $section->addTextBreak(1);

        // Tanda Tangan Pimpinan
        $signTable = $section->addTable(['borderSize' => 0]);
        $signTable->addRow();
        $signTable->addCell(5000);
        $signRight = $signTable->addCell(4200);
        $signRight->addText('Sumber, ${tanggal_surat}', ['size' => 10], ['alignment' => 'center']);
        $signRight->addText('${jabatan_pimpinan}', ['bold' => true, 'size' => 10], ['alignment' => 'center']);
        $signRight->addTextBreak(3);
        $signRight->addText('${nama_pimpinan}', ['bold' => true, 'underline' => 'single', 'size' => 10], ['alignment' => 'center']);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($path);

        return $path;
    }

    /**
     * Buat dokumen Word Surat Keluar.
     */
    public function generateSuratKeluar(Surat $surat): string
    {
        $templatePath = $this->pastikanTemplateSuratKeluarTersedia();
        $processor = new TemplateProcessor($templatePath);

        $pengaturan = PengaturanLaporan::first();
        $penandatanganNama = $pengaturan?->nama_kepala ?? 'Eko Aprianto, SST, M.T.I.';
        $penandatanganJabatan = $pengaturan?->jabatan_kepala ?? 'Kepala BPS Kabupaten Cirebon';

        $processor->setValue('nomor_surat', $surat->nomor_surat ?: '-');
        $processor->setValue('tanggal_surat', $surat->formattedTanggalSurat());
        $processor->setValue('penerima', $surat->penerima ?: 'Bapak/Ibu Pimpinan Instansi Terkait');
        $processor->setValue('perihal', $surat->perihal ?: '-');
        $processor->setValue('sifat', $surat->sifatLabel());
        $processor->setValue('isi_surat', $surat->ringkasan ?: 'Dengan hormat, bersama ini kami sampaikan maksud pelaksanaan kegiatan sebagaimana perihal tersebut di atas.');
        $processor->setValue('nama_penandatangan', $penandatanganNama);
        $processor->setValue('jabatan_penandatangan', $penandatanganJabatan);

        $tempPath = storage_path('app/temp/surat_keluar_'.Str::slug($surat->nomor_surat ?: 'draft').'_'.time().'.docx');
        File::ensureDirectoryExists(dirname($tempPath));

        $processor->saveAs($tempPath);

        return $tempPath;
    }

    /**
     * Buat dokumen Word Lembar Disposisi.
     */
    public function generateLembarDisposisi(Surat $surat): string
    {
        $templatePath = $this->pastikanTemplateLembarDisposisiTersedia();
        $processor = new TemplateProcessor($templatePath);

        $pengaturan = PengaturanLaporan::first();
        $pimpinanNama = $pengaturan?->nama_kepala ?? 'Eko Aprianto, SST, M.T.I.';
        $pimpinanJabatan = $pengaturan?->jabatan_kepala ?? 'Kepala BPS Kabupaten Cirebon';

        // Rekap penerima disposisi dan instruksi
        $disposisiList = $surat->disposisi()->with(['penerima'])->get();
        $diteruskanKepada = $disposisiList->pluck('penerima.name')->filter()->unique()->implode(', ');
        if (blank($diteruskanKepada)) {
            $diteruskanKepada = '- Belum didisposisikan -';
        }

        $instruksi = $disposisiList->map(function ($d, $i) {
            $no = $i + 1;
            $nama = $d->penerima?->name ?? 'Pegawai';
            $inst = $d->instruksi;
            $bw = $d->batas_waktu ? " (Batas: {$d->formattedBatasWaktu()})" : '';
            return "{$no}. Kepada {$nama}: {$inst}{$bw}";
        })->implode("\n");

        if (blank($instruksi)) {
            $instruksi = '-';
        }

        $batasWaktuPertama = $disposisiList->first()?->formattedBatasWaktu() ?? '-';

        $processor->setValue('nomor_surat', $surat->nomor_surat ?: '-');
        $processor->setValue('tanggal_surat', $surat->formattedTanggalSurat());
        $processor->setValue('tanggal_diterima', $surat->formattedTanggalDiterima());
        $processor->setValue('pengirim', $surat->pengirim ?: '-');
        $processor->setValue('perihal', $surat->perihal ?: '-');
        $processor->setValue('sifat', $surat->sifatLabel());
        $processor->setValue('ringkasan', $surat->ringkasan ?: '-');
        $processor->setValue('diteruskan_kepada', $diteruskanKepada);
        $processor->setValue('instruksi', $instruksi);
        $processor->setValue('batas_waktu', $batasWaktuPertama);
        $processor->setValue('nama_pimpinan', $pimpinanNama);
        $processor->setValue('jabatan_pimpinan', $pimpinanJabatan);

        $tempPath = storage_path('app/temp/lembar_disposisi_'.Str::slug($surat->nomor_surat ?: 'draft').'_'.time().'.docx');
        File::ensureDirectoryExists(dirname($tempPath));

        $processor->saveAs($tempPath);

        return $tempPath;
    }
}
