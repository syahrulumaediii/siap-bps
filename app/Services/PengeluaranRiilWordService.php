<?php

namespace App\Services;

use App\Models\PengaturanLaporan;
use App\Models\Sppd;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\SimpleType\JcTable;

class PengeluaranRiilWordService
{
    /**
     * Path file template pengeluaran riil referensi.
     */
    public function templatePath(): string
    {
        return storage_path('app/templates/pengeluaran_riil.docx');
    }

    /**
     * Buat dokumen Word Daftar Pengeluaran Riil untuk suatu SPPD.
     */
    public function generateDaftarPengeluaran(Sppd $sppd): string
    {
        $sppd->loadMissing(['agenda', 'pegawai', 'pejabatPemberiTugas', 'pengeluaranRiil.bukti', 'biaya']);

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 1134,
            'marginBottom' => 1134,
            'marginLeft' => 1247,
            'marginRight' => 1247,
        ]);

        // Header Logo + Teks Instansi (Kiri Atas)
        $headerTable = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 0,
            'alignment' => JcTable::START,
        ]);
        $headerTable->addRow();

        $logoPath = public_path('images/logo-bps.png');
        $logoCell = $headerTable->addCell(900);
        if (file_exists($logoPath)) {
            $logoCell->addImage($logoPath, [
                'width' => 45,
                'height' => 36,
                'alignment' => Jc::LEFT,
            ]);
        }

        $textCell = $headerTable->addCell(8000);
        $textCell->addText('BADAN PUSAT STATISTIK', [
            'name' => 'Arial',
            'bold' => true,
            'italic' => true,
            'size' => 11,
        ], ['spaceAfter' => 0, 'spaceBefore' => 0]);
        $textCell->addText('KABUPATEN CIREBON', [
            'name' => 'Arial',
            'bold' => true,
            'italic' => true,
            'size' => 11,
        ], ['spaceAfter' => 0, 'spaceBefore' => 0]);

        $section->addTextBreak(1);

        // Judul Dokumen
        $section->addText('DAFTAR PENGELUARAN RIIL', [
            'name' => 'Arial',
            'bold' => true,
            'size' => 11,
        ], [
            'alignment' => Jc::CENTER,
            'spaceAfter' => 200,
        ]);

        // Pernyataan Pembuka
        $section->addText('Yang bertanda tangan di bawah ini:', ['size' => 10], ['spaceAfter' => 60]);

        // Tabel Identitas
        $pegawai = $sppd->pegawai;
        $namaPegawai = $pegawai?->name ?? '-';
        $nipPegawai = $pegawai?->nip ?? '-';
        $jabatanPegawai = $pegawai?->jabatan ?: 'Statisi Ahli Muda';

        $identitasTable = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 20,
        ]);

        $identitasData = [
            ['N a m a', ':', $namaPegawai],
            ['NIP / NIK', ':', $nipPegawai],
            ['Jabatan', ':', $jabatanPegawai],
        ];

        foreach ($identitasData as $row) {
            $identitasTable->addRow();
            $identitasTable->addCell(1600)->addText($row[0], ['size' => 10], ['spaceAfter' => 20]);
            $identitasTable->addCell(300)->addText($row[1], ['size' => 10], ['spaceAfter' => 20]);
            $identitasTable->addCell(7000)->addText($row[2], ['size' => 10], ['spaceAfter' => 20]);
        }

        // Pernyataan Dasar Surat Tugas
        $agenda = $sppd->agenda;
        $nomorSurat = $agenda?->no_surat_tugas ?: ($sppd->nomor_sppd ?: '—');
        $tanggalSurat = $agenda?->tanggal_surat_tugas 
            ? \Carbon\Carbon::parse($agenda->tanggal_surat_tugas)->translatedFormat('d F Y')
            : ($sppd->tanggal_berangkat?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y'));

        $tujuanLokasi = $agenda?->tujuanLabel() ?: ($sppd->kota_tujuan ?: 'Kecamatan Mundu');
        $tanggalSelesai = $sppd->tanggal_kembali?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y');

        $section->addText(
            "Berdasarkan surat tugas nomor : {$nomorSurat} tanggal {$tanggalSurat}, dengan ini kami menyatakan dengan sesungguhnya bahwa :",
            ['size' => 10],
            ['alignment' => Jc::BOTH, 'spaceBefore' => 80, 'spaceAfter' => 60]
        );

        // Butir 1
        $section->addText(
            '1.  Biaya transport mitra/pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi:',
            ['size' => 10],
            ['alignment' => Jc::BOTH, 'spaceAfter' => 80]
        );

        // Tabel Rincian Pengeluaran
        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 60,
            'alignment' => JcTable::CENTER,
        ];
        $phpWord->addTableStyle('PengeluaranRiilTable', $tableStyle);
        $table = $section->addTable('PengeluaranRiilTable');

        // Header Table
        $table->addRow();
        $table->addCell(700)->addText('No', ['size' => 9.5], ['alignment' => Jc::CENTER]);
        $table->addCell(5500)->addText('Uraian', ['size' => 9.5], ['alignment' => Jc::CENTER]);
        $table->addCell(2700)->addText('Jumlah (Rp.)', ['size' => 9.5], ['alignment' => Jc::CENTER]);

        $listPengeluaran = $sppd->pengeluaranRiil ? $sppd->pengeluaranRiil->sortBy('tanggal_pengeluaran') : collect();
        $totalNominal = (float) $listPengeluaran->sum('nominal');
        if ($totalNominal <= 0) {
            $totalNominal = (float) ($sppd->biaya_transport ?: 125000);
        }

        if ($listPengeluaran->isNotEmpty()) {
            $no = 1;
            foreach ($listPengeluaran as $item) {
                $table->addRow();
                $table->addCell(700)->addText((string) $no++, ['size' => 9.5], ['alignment' => Jc::CENTER]);
                $table->addCell(5500)->addText($item->uraian, ['size' => 9.5]);
                $table->addCell(2700)->addText(number_format((float) $item->nominal, 0, ',', '.'), ['size' => 9.5], ['alignment' => Jc::RIGHT]);
            }
        } else {
            $table->addRow();
            $table->addCell(700)->addText('1', ['size' => 9.5], ['alignment' => Jc::CENTER]);
            $uraianCell = $table->addCell(5500);
            $uraianCell->addText('Biaya Transport:', ['size' => 9.5], ['spaceAfter' => 0]);
            $uraianCell->addText("BPS Kabupaten Cirebon ke {$tujuanLokasi} PP", ['size' => 9.5], ['spaceAfter' => 0]);
            $table->addCell(2700)->addText(number_format($totalNominal, 0, ',', '.'), ['size' => 9.5], ['alignment' => Jc::RIGHT]);
        }

        // Baris Total
        $table->addRow();
        $table->addCell(6200, ['gridSpan' => 2])->addText('J u m l a h', ['size' => 9.5], ['alignment' => Jc::RIGHT]);
        $table->addCell(2700)->addText(number_format($totalNominal, 0, ',', '.'), ['size' => 9.5], ['alignment' => Jc::RIGHT]);

        // Butir 2
        $section->addText(
            '2.  Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila di kemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk menyetorkan kelebihan tersebut ke Kas Negara.',
            ['size' => 10],
            ['alignment' => Jc::BOTH, 'spaceBefore' => 120, 'spaceAfter' => 80]
        );

        // Penutup
        $section->addText(
            'Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.',
            ['size' => 10],
            ['alignment' => Jc::BOTH, 'indent' => 0.5, 'spaceAfter' => 180]
        );

        // Blok Tanda Tangan
        $pengaturan = PengaturanLaporan::query()->first();
        $namaPpk = $pengaturan?->nama_penandatangan ?: 'Karno, S.T, M.A.';
        $nipPpk = $pengaturan?->nip_penandatangan ?: '198106032011011007';

        $signTable = $section->addTable([
            'borderSize' => 0,
            'borderColor' => 'FFFFFF',
            'cellMargin' => 0,
            'alignment' => JcTable::CENTER,
        ]);

        $signTable->addRow();
        $signTable->addCell(4500)->addText('', ['size' => 10]);
        $signTable->addCell(4500)->addText("Cirebon, {$tanggalSelesai}", ['size' => 10], ['alignment' => Jc::CENTER]);

        $signTable->addRow();
        $left = $signTable->addCell(4500);
        $left->addText('Mengetahui/Menyetujui:', ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $left->addText('Pejabat Pembuat Komitmen', ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $left->addTextBreak(3);
        $left->addText($namaPpk, ['size' => 10, 'underline' => 'single'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $left->addText("NIP. {$nipPpk}", ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);

        $right = $signTable->addCell(4500);
        $right->addText('Yang melakukan perjalanan dinas,', ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $right->addTextBreak(4);
        $right->addText($namaPegawai, ['size' => 10, 'underline' => 'single'], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);
        $right->addText("NIP. {$nipPegawai}", ['size' => 10], ['alignment' => Jc::CENTER, 'spaceAfter' => 0]);

        $tempDir = storage_path('app/temp/pengeluaran_riil');
        File::ensureDirectoryExists($tempDir);

        $tempPath = $tempDir.'/pengeluaran_riil_sppd_'.$sppd->id.'_'.time().'.docx';
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempPath);

        if (! File::isFile($this->templatePath())) {
            File::ensureDirectoryExists(dirname($this->templatePath()));
            File::copy($tempPath, $this->templatePath());
        }

        return $tempPath;
    }
}
