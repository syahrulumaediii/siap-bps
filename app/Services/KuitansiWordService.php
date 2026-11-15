<?php

namespace App\Services;

use App\Models\Kuitansi;
use App\Models\PengaturanLaporan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;
use PhpOffice\PhpWord\TemplateProcessor;

class KuitansiWordService
{
    /**
     * Path file template kuitansi aktif.
     */
    public function templatePath(): string
    {
        return storage_path('app/templates/kuitansi.docx');
    }

    /**
     * Pastikan template kuitansi tersedia pada disk. Buat template standar jika belum ada atau diperbarui.
     */
    public function pastikanTemplateTersedia(): string
    {
        $path = $this->templatePath();

        File::ensureDirectoryExists(dirname($path));

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(10.5);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 1134,
            'marginBottom' => 1134,
            'marginLeft' => 1247,
            'marginRight' => 1247,
        ]);

        // Header Instansi Kiri Atas
        $section->addText('BADAN PUSAT STATISTIK', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman'], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $section->addText('KABUPATEN CIREBON', ['bold' => true, 'size' => 11, 'name' => 'Times New Roman'], ['spaceAfter' => 240, 'spaceBefore' => 0]);

        $section->addTextBreak(1);

        // Judul Kwitansi
        $section->addText('KWITANSI', [
            'name' => 'Times New Roman',
            'bold' => true,
            'size' => 16,
        ], [
            'alignment' => Jc::CENTER,
            'spaceAfter' => 300,
        ]);

        $section->addTextBreak(1);

        // Tabel Data Kwitansi (Borderless)
        $table = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 40,
            'alignment' => JcTable::START,
        ]);

        $rows = [
            ['Sudah terima dari', ':', '${sudah_terima_dari}'],
            ['Uang Sebesar', ':', '${nominal}'],
            ['Untuk Pembayaran', ':', '${keterangan}'],
            ['Berdasarkan Surat Tugas', ':', "Nomor : \${nomor_surat_tugas}\nTanggal : \${tanggal_surat_tugas}"],
            ['Untuk perjalanan dinas dalam kota pada', ':', '${tujuan_lokasi}'],
            ['Terbilang', ':', '${terbilang}'],
        ];

        foreach ($rows as $row) {
            $table->addRow();
            $table->addCell(3400)->addText($row[0], ['size' => 10.5, 'name' => 'Times New Roman'], ['spaceAfter' => 40]);
            $table->addCell(300)->addText($row[1], ['size' => 10.5, 'name' => 'Times New Roman'], ['spaceAfter' => 40]);
            
            $valCell = $table->addCell(5500);
            $lines = explode("\n", $row[2]);
            $isItalic = $row[0] === 'Terbilang';
            foreach ($lines as $line) {
                $valCell->addText($line, ['size' => 10.5, 'name' => 'Times New Roman', 'italic' => $isItalic], ['spaceAfter' => 20]);
            }
        }

        $section->addTextBreak(2);

        // 3 Kolom Tanda Tangan
        $signTable = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 0,
            'alignment' => JcTable::CENTER,
        ]);

        $signTable->addRow();

        // Kolom 1: Bendahara Pengeluaran
        $col1 = $signTable->addCell(3100);
        $col1->addText('Bendahara Pengeluaran', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col1->addText('Lunas pada tanggal', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col1->addTextBreak(3);
        $col1->addText('${nama_bendahara}', ['size' => 10.5, 'name' => 'Times New Roman', 'underline' => 'single'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col1->addText('NIP. ${nip_bendahara}', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);

        // Kolom 2: PPK
        $col2 = $signTable->addCell(3100);
        $col2->addText('Setuju dibayar', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col2->addText('Pejabat Pembuat Komitmen', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col2->addTextBreak(3);
        $col2->addText('${nama_pejabat}', ['size' => 10.5, 'name' => 'Times New Roman', 'underline' => 'single'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col2->addText('NIP. ${nip_pejabat}', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);

        // Kolom 3: Yang menerima
        $col3 = $signTable->addCell(3100);
        $col3->addText('Cirebon, ${tanggal_kuitansi}', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col3->addText('Yang menerima', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col3->addTextBreak(3);
        $col3->addText('${nama_penerima}', ['size' => 10.5, 'name' => 'Times New Roman', 'underline' => 'single'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $col3->addText('NIP. ${nip_penerima}', ['size' => 10.5, 'name' => 'Times New Roman'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($path);

        return $path;
    }

    /**
     * Buat dokumen Word kuitansi berdasarkan data kuitansi.
     */
    public function generateKuitansi(Kuitansi $kuitansi): string
    {
        $template = $this->pastikanTemplateTersedia();
        $processor = new TemplateProcessor($template);
        $sppd = $kuitansi->sppd;
        $pengaturan = PengaturanLaporan::query()->first();

        $agenda = $kuitansi->agenda ?? $sppd?->agenda;
        $pejabat = $sppd?->pejabatPemberiTugas;
        $penerima = $agenda?->user ?? $sppd?->pegawai;

        $nomorSurat = $agenda?->no_surat_tugas ?: ($sppd?->nomor_surat_tugas ?: ($sppd?->nomor_sppd ?: '-'));
        $tanggalSurat = $agenda?->tanggal_surat_tugas 
            ? \Carbon\Carbon::parse($agenda->tanggal_surat_tugas)->translatedFormat('d F Y')
            : ($sppd?->tanggal_berangkat?->translatedFormat('d F Y') ?? $kuitansi->tanggal->translatedFormat('d F Y'));
        $tujuanLokasi = $agenda?->tujuanLabel() ?: ($sppd?->kota_tujuan ?: 'Kecamatan Mundu');

        $variables = [
            'nomor_kuitansi' => $kuitansi->nomor_kuitansi ?: '...... / KUIT / '.now()->format('m/Y'),
            'nomor_sppd' => $sppd?->nomor_sppd ?: '-',
            'nomor_surat_tugas' => $nomorSurat,
            'tanggal_surat_tugas' => $tanggalSurat,
            'tujuan_lokasi' => $tujuanLokasi,
            'tahun_anggaran' => (string) $kuitansi->tanggal->format('Y'),
            'sudah_terima_dari' => 'Kuasa Pengguna Anggaran BPS Kabupaten Cirebon',
            'nominal' => 'Rp. '.number_format((float) ($kuitansi->nominal ?: 125000), 0, ',', '.'),
            'terbilang' => $kuitansi->terbilang ?: 'Seratus Dua Puluh Lima Ribu Rupiah',
            'keterangan' => $kuitansi->keterangan ?: 'Perjalanan Dinas Dalam Kota',
            'tanggal_kuitansi' => $kuitansi->tanggal->translatedFormat('d F Y'),
            'nama_penerima' => $penerima?->name ?? $kuitansi->penerima,
            'nip_penerima' => $penerima?->nip ?? '-',
            'jabatan_penerima' => $penerima?->jabatan ?? 'Pegawai Pelaksana',
            'nama_pejabat' => $pejabat?->name ?? ($pengaturan?->nama_penandatangan ?? 'Karno, S.T, M.A'),
            'nip_pejabat' => $pejabat?->nip ?? ($pengaturan?->nip_penandatangan ?? '198106032011011007'),
            'nama_bendahara' => 'Oka Ahta Jumena,A.Md',
            'nip_bendahara' => '198412302010031001',
        ];

        foreach ($variables as $key => $value) {
            $processor->setValue($key, (string) $value);
        }

        $tempDir = storage_path('app/temp/kuitansi');
        File::ensureDirectoryExists($tempDir);

        $tempPath = $tempDir.'/kuitansi_'.Str::slug($kuitansi->nomor_kuitansi ?: 'sppd_'.($sppd?->id ?? '1')).'_'.time().'.docx';
        $processor->saveAs($tempPath);

        return $tempPath;
    }

    /**
     * Alias untuk konsistensi API dokumen.
     */
    public function generateWord(Kuitansi $kuitansi): string
    {
        return $this->generateKuitansi($kuitansi);
    }
}
