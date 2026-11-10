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
        $phpWord->setDefaultFontName('Times New Roman');
        $phpWord->setDefaultFontSize(11);
        $phpWord->setDefaultParagraphStyle(['spaceAfter' => 0, 'spacing' => 0]);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 1000,
            'marginBottom' => 1000,
            'marginLeft' => 1300,
            'marginRight' => 1300,
        ]);

        $tengah = ['alignment' => 'center'];
        $rata = ['alignment' => 'both'];

        // Kop: logo + nama instansi
        $logo = public_path('images/logo-bps.png');
        if (File::isFile($logo)) {
            $section->addImage($logo, ['height' => 55, 'alignment' => 'center']);
        }
        $section->addText('BADAN PUSAT STATISTIK KABUPATEN CIREBON', ['bold' => true, 'size' => 11], $tengah);
        $section->addTextBreak(1);
        $section->addText('SURAT TUGAS', ['bold' => true, 'underline' => 'single', 'size' => 11], $tengah);
        $section->addText('Nomor : ${nomor_surat_tugas}', ['size' => 11], $tengah);
        $section->addTextBreak(1);

        $phpWord->addTableStyle('TanpaGaris', ['borderSize' => 0, 'borderColor' => 'FFFFFF', 'cellMargin' => 40]);

        // Menimbang
        $menimbang = $section->addTable('TanpaGaris');
        $menimbang->addRow();
        $menimbang->addCell(1700)->addText('Menimbang');
        $menimbang->addCell(300)->addText(':');
        $menimbang->addCell(7300)->addText(
            'Bahwa dalam rangka melaksanakan kegiatan ${maksud_perjalanan} perlu menunjuk Pegawai BPS Kabupaten Cirebon untuk melaksanakan kegiatan tersebut.',
            null,
            $rata
        );
        $section->addTextBreak(1);

        // Mengingat
        $dasarHukum = [
            'Undang-undang Nomor 16 Tahun 1997 tentang Statistik (Lembaran Negara Republik Indonesia Tahun 1997 Nomor 39, Tambahan Lembaran Negara Republik Indonesia Nomor 3683);',
            'Peraturan Pemerintah Nomor 51 Tahun 1999 tentang Penyelenggaraan Statistik (Lembaran Negara Republik Indonesia Tahun 1999 Nomor 96, Tambahan Lembaran Negara Republik Indonesia Nomor 3854);',
            'Peraturan Presiden Nomor 86 Tahun 2007 tentang Badan Pusat Statistik, sebagaimana telah diubah dengan Peraturan Presiden Nomor 1 Tahun 2025 tentang Perubahan atas Peraturan Presiden Nomor 86 Tahun 2007 tentang Badan Pusat Statistik (Lembaran Negara Republik Indonesia Tahun 2025);',
            'Peraturan Badan Pusat Statistik Nomor 5 Tahun 2019 tentang Tata Naskah Dinas di Lingkungan Badan Pusat Statistik;',
            'Peraturan BPS Nomor 3 Tahun 2025 tentang Perubahan atas Peraturan Badan Pusat Statistik Nomor 5 Tahun 2023 tentang Organisasi dan Tata Kerja Badan Pusat Statistik Provinsi dan Badan Pusat Statistik Kabupaten/Kota;',
            'Undang-Undang Nomor 17 Tahun 2025 tentang Anggaran Pendapatan dan Belanja Negara Tahun Anggaran 2026.',
        ];

        $mengingat = $section->addTable('TanpaGaris');
        foreach ($dasarHukum as $i => $dasar) {
            $mengingat->addRow();
            $mengingat->addCell(1700)->addText($i === 0 ? 'Mengingat' : '');
            $mengingat->addCell(300)->addText($i === 0 ? ':' : '');
            $mengingat->addCell(500)->addText(($i + 1).'.');
            $mengingat->addCell(6800)->addText($dasar, null, $rata);
        }
        $section->addTextBreak(1);

        $section->addText('Memberi Tugas', ['bold' => true], $tengah);
        $section->addTextBreak(1);

        // Kepada
        $kepada = $section->addTable('TanpaGaris');
        $baris = [
            ['Kepada', ':', 'Nama', ':', '${nama_pegawai}'],
            ['', '', 'NIP', ':', '${nip}'],
            ['', '', 'Jabatan', ':', '${jabatan}'],
        ];
        foreach ($baris as $b) {
            $kepada->addRow();
            $kepada->addCell(1700)->addText($b[0]);
            $kepada->addCell(300)->addText($b[1]);
            $kepada->addCell(1200)->addText($b[2]);
            $kepada->addCell(300)->addText($b[3]);
            $kepada->addCell(5800)->addText($b[4]);
        }
        $section->addTextBreak(1);

        // Untuk
        $untuk = $section->addTable('TanpaGaris');
        $untuk->addRow();
        $untuk->addCell(1700)->addText('Untuk');
        $untuk->addCell(300)->addText(':');
        $untuk->addCell(7300)->addText(
            '${maksud_perjalanan} pada tanggal ${rentang_tanggal} di ${kota_tujuan}',
            null,
            $rata
        );
        $section->addTextBreak(2);

        // Tanda tangan
        $ttd = $section->addTable('TanpaGaris');
        $ttd->addRow();
        $ttd->addCell(4800)->addText('');
        $kanan = $ttd->addCell(4500);
        $kanan->addText('Cirebon, ${tanggal_surat}', null, $tengah);
        $kanan->addText('Kepala Badan Pusat Statistik', null, $tengah);
        $kanan->addText('Kabupaten Cirebon', null, $tengah);
        $kanan->addTextBreak(4);
        $kanan->addText('${nama_penandatangan}', ['bold' => true], $tengah);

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

        $nomorSuratTugas = $sppd->nomor_surat_tugas ?: ($sppd->agenda?->no_surat_tugas ?: '—');

        $data = [
            'nomor_sppd' => $nomorSuratTugas,
            'nomor_surat_tugas' => $nomorSuratTugas,
            'nama_pegawai' => $sppd->user?->name ?: '—',
            'nip' => $sppd->user?->nip ?: '—',
            'jabatan' => $sppd->user?->jabatan ?: '—',
            'kota_asal' => $sppd->kota_asal,
            'kota_tujuan' => $sppd->kota_tujuan,
            'tanggal_berangkat' => $sppd->tanggal_berangkat?->translatedFormat('d F Y') ?: '—',
            'tanggal_kembali' => $sppd->tanggal_kembali?->translatedFormat('d F Y') ?: '—',
            'rentang_tanggal' => $this->rentangTanggal($sppd),
            'tanggal_surat' => ($sppd->tanggal_surat ?? $sppd->created_at ?? $sppd->tanggal_berangkat)?->translatedFormat('d F Y') ?: '—',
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
     * Format rentang tanggal, mis. "24 - 31 Juli 2026" atau "24 Juli - 10 Agustus 2026".
     */
    private function rentangTanggal(Sppd $sppd): string
    {
        $mulai = $sppd->tanggal_berangkat;
        $selesai = $sppd->tanggal_kembali;

        if (! $mulai || ! $selesai) {
            return '—';
        }

        if ($mulai->format('Y-m') === $selesai->format('Y-m')) {
            return $mulai->translatedFormat('d').' - '.$selesai->translatedFormat('d F Y');
        }

        if ($mulai->format('Y') === $selesai->format('Y')) {
            return $mulai->translatedFormat('d F').' - '.$selesai->translatedFormat('d F Y');
        }

        return $mulai->translatedFormat('d F Y').' - '.$selesai->translatedFormat('d F Y');
    }

    /**
     * Escape karakter khusus untuk XML docx.
     */
    private function escapeNilaiTemplate(string $nilai): string
    {
        return htmlspecialchars($nilai, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
