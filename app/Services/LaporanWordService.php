<?php

namespace App\Services;

use App\Exceptions\LaporanGenerationException;
use App\Exceptions\LaporanTemplateException;
use App\Models\Agenda;
use App\Models\PengaturanLaporan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\Element\Row;
use PhpOffice\PhpWord\Element\Section;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\TemplateProcessor;
use Throwable;
use ZipArchive;

class LaporanWordService
{
    public function __construct(private readonly TemplateLaporanService $templateService) {}

    /**
     * Generate the activity report for one agenda.
     */
    public function generateLaporanKegiatan(Agenda $agenda): string
    {
        $path = $this->buatDokumenDariTemplate(
            TemplateLaporanService::JENIS_KEGIATAN,
            $this->getDataAgenda($agenda)
        );

        $this->gantiGambarDokumentasi($path, $agenda);

        return $path;
    }

    /**
     * Generate the local transport report for one agenda.
     */
    public function generateLaporanTranslok(Agenda $agenda): string
    {
        $path = $this->buatDokumenDariTemplate(
            TemplateLaporanService::JENIS_TRANSLOK,
            $this->getDataAgenda($agenda)
        );

        $this->gantiGambarDokumentasi($path, $agenda);

        return $path;
    }

    /**
     * Generate a Word document for the activity recap.
     *
     * @param  Collection<int, Agenda>  $agenda
     * @param  array<string, mixed>  $filter
     */
    public function generateRekapKegiatan(Collection $agenda, array $filter): string
    {
        $document = $this->dokumenRekap(
            'REKAP AGENDA PER KEGIATAN',
            $this->labelPeriode($filter)
        );
        $section = $document->getSection(0);

        $kolom = [
            ['label' => 'No', 'lebar' => 450],
            ['label' => 'Kegiatan', 'lebar' => 2300],
            ['label' => 'Tim', 'lebar' => 1300],
            ['label' => 'Pegawai', 'lebar' => 1700],
            ['label' => 'NIP', 'lebar' => 1400],
            ['label' => 'Tanggal', 'lebar' => 1700],
            ['label' => 'Durasi', 'lebar' => 700],
            ['label' => 'Jenis Kepentingan', 'lebar' => 1300],
            ['label' => 'Tujuan', 'lebar' => 1700],
            ['label' => 'No. Surat Tugas', 'lebar' => 1200],
            ['label' => 'Status Laporan', 'lebar' => 1000],
        ];

        if ($agenda->isEmpty()) {
            $section->addText('Tidak ada data untuk filter yang dipilih.', ['italic' => true, 'size' => 9]);
        } else {
            $table = $section->addTable($this->gayaTabelRekap());
            $this->tambahHeaderTabel($table, $kolom);

            foreach ($agenda->values() as $indeks => $item) {
                $row = $table->addRow();
                $nilai = [
                    (string) ($indeks + 1),
                    $item->kegiatan->nama,
                    $item->kegiatan->tim?->nama ?? 'Belum ditentukan',
                    $item->user->name,
                    $item->user->nip,
                    $item->tanggalLabel(),
                    ($item->durasi_efektif ?? $item->durasiHari()).' hari',
                    $item->jenisKepentingan?->nama ?? '-',
                    $item->tujuanLabel(),
                    $item->no_surat_tugas ?: '-',
                    $item->sudahAdaLaporan() ? 'Sudah Diisi' : 'Belum Diisi',
                ];

                foreach ($kolom as $posisi => $kolomItem) {
                    $this->tambahSel($row, $kolomItem['lebar'], (string) $nilai[$posisi], 7);
                }
            }
        }

        $ringkasan = $filter['ringkasan'] ?? $this->ringkasanAgenda($agenda);
        $this->tambahRingkasanRekap($section, [
            'Total agenda' => (string) $ringkasan['total_agenda'],
            'Pegawai unik' => (string) $ringkasan['total_pegawai'],
            'Total hari kegiatan' => (string) $ringkasan['total_hari'].' hari',
            'Sudah laporan' => (string) $ringkasan['sudah_laporan'],
            'Belum laporan' => (string) $ringkasan['belum_laporan'],
        ]);

        return $this->simpanDokumen($document);
    }

    /**
     * Generate a Word document for the employee recap.
     *
     * @param  Collection<int, Agenda>  $agenda
     * @param  array<string, mixed>  $filter
     */
    public function generateRekapPegawai(Collection $agenda, array $filter): string
    {
        $document = $this->dokumenRekap(
            'REKAP AGENDA PER PEGAWAI',
            $this->labelPeriode($filter)
        );
        $section = $document->getSection(0);

        $kolom = [
            ['label' => 'No', 'lebar' => 450],
            ['label' => 'Pegawai', 'lebar' => 2000],
            ['label' => 'NIP', 'lebar' => 1500],
            ['label' => 'Tim', 'lebar' => 1400],
            ['label' => 'Tanggal', 'lebar' => 1700],
            ['label' => 'Kegiatan', 'lebar' => 2300],
            ['label' => 'Jenis Kepentingan', 'lebar' => 1400],
            ['label' => 'Tujuan', 'lebar' => 1800],
            ['label' => 'Durasi', 'lebar' => 700],
            ['label' => 'Status Laporan', 'lebar' => 1000],
        ];

        if ($agenda->isEmpty()) {
            $section->addText('Tidak ada data untuk filter yang dipilih.', ['italic' => true, 'size' => 9]);
        } else {
            $table = $section->addTable($this->gayaTabelRekap());
            $this->tambahHeaderTabel($table, $kolom);

            foreach ($agenda->values() as $indeks => $item) {
                $row = $table->addRow();
                $nilai = [
                    (string) ($indeks + 1),
                    $item->user->name,
                    $item->user->nip,
                    $item->user->tim?->nama ?? 'Belum ditentukan',
                    $item->tanggalLabel(),
                    $item->kegiatan->nama,
                    $item->jenisKepentingan?->nama ?? '-',
                    $item->tujuanLabel(),
                    ($item->durasi_efektif ?? $item->durasiHari()).' hari',
                    $item->sudahAdaLaporan() ? 'Sudah Diisi' : 'Belum Diisi',
                ];

                foreach ($kolom as $posisi => $kolomItem) {
                    $this->tambahSel($row, $kolomItem['lebar'], (string) $nilai[$posisi], 7);
                }
            }
        }

        $ringkasan = $filter['ringkasan'] ?? $this->ringkasanAgenda($agenda);
        $pegawaiTerbanyak = $ringkasan['pegawai_terbanyak'] ?? null;
        $this->tambahRingkasanRekap($section, [
            'Total agenda' => (string) $ringkasan['total_agenda'],
            'Pegawai dengan agenda' => (string) $ringkasan['total_pegawai'],
            'Total hari kegiatan' => (string) $ringkasan['total_hari'].' hari',
            'Pegawai dengan agenda terbanyak' => $pegawaiTerbanyak
                ? $pegawaiTerbanyak['nama'].' ('.$pegawaiTerbanyak['jumlah'].' agenda)'
                : 'Belum ada',
        ]);

        return $this->simpanDokumen($document);
    }

    /**
     * Generate a Word document for the monthly employee schedule matrix.
     *
     * @param  array<string, mixed>  $matriks
     * @param  array<string, mixed>  $filter
     */
    public function generateRekapPeriode(array $matriks, array $filter): string
    {
        $document = $this->dokumenRekap(
            'REKAP KALENDER PEGAWAI PER PERIODE',
            $this->labelPeriode($filter),
            true
        );
        $section = $document->getSection(0);

        $tanggal = $matriks['tanggal'] ?? [];
        $baris = $matriks['baris'] ?? [];

        if ($baris === []) {
            $section->addText('Tidak ada data untuk filter yang dipilih.', ['italic' => true, 'size' => 9]);
        } else {
            $table = $section->addTable($this->gayaTabelRekap());
            $header = $table->addRow();
            $this->tambahSelHeader($header, 450, 'No');
            $this->tambahSelHeader($header, 2600, 'Pegawai');
            $this->tambahSelHeader($header, 1900, 'NIP');

            foreach ($tanggal as $hari) {
                $this->tambahSelHeader($header, 280, (string) $hari['hari_ke']);
            }

            $this->tambahSelHeader($header, 850, 'Total Agenda');
            $this->tambahSelHeader($header, 850, 'Total Cuti');

            foreach ($baris as $indeks => $item) {
                $row = $table->addRow();
                $this->tambahSel($row, 450, (string) ($indeks + 1), 6);
                $this->tambahSel($row, 2600, $item['pegawai']->name, 6);
                $this->tambahSel($row, 1900, $item['pegawai']->nip, 6);

                foreach ($tanggal as $hari) {
                    $label = $item['sel'][$hari['tanggal']]['label'] ?? '';
                    $this->tambahSel($row, 280, (string) $label, 6);
                }

                $this->tambahSel($row, 850, (string) $item['total_hari_agenda'], 6);
                $this->tambahSel($row, 850, (string) $item['total_hari_cuti'], 6);
            }
        }

        $ringkasan = $matriks['ringkasan'] ?? [];
        $this->tambahRingkasanRekap($section, [
            'Pegawai aktif' => (string) ($ringkasan['total_pegawai'] ?? count($baris)),
            'Pegawai dengan agenda' => (string) ($ringkasan['pegawai_dengan_agenda'] ?? 0),
            'Total hari agenda' => (string) ($ringkasan['total_hari_agenda'] ?? 0).' hari',
            'Total hari cuti' => (string) ($ringkasan['total_hari_cuti'] ?? 0).' hari',
        ]);

        return $this->simpanDokumen($document);
    }

    /**
     * Build all placeholder values for one agenda.
     *
     * @return array<string, string>
     */
    public function getDataAgenda(Agenda $agenda): array
    {
        $agenda->loadMissing([
            'user.tim',
            'kegiatan.tim',
            'kegiatan.ketuaTim',
            'jenisKepentingan',
            'kecamatan',
            'createdBy',
        ]);

        $pengaturan = $this->getPengaturanLaporan();
        $user = $agenda->user;
        $kegiatan = $agenda->kegiatan;
        $tempat = filled($pengaturan->tempat_cetak) ? $pengaturan->tempat_cetak : 'Cirebon';

        return [
            'nama_pegawai' => $user->name,
            'nama_pegawai_tanpa_gelar' => $this->namaTanpaGelar($user->name),
            'nip' => $user->nip,
            'jabatan' => filled($user->jabatan) ? $user->jabatan : '-',
            'jabatan_tanpa_unit' => $this->jabatanTanpaUnit($user->jabatan),
            'golongan' => filled($user->golongan) ? $user->golongan : '-',
            'pangkat_golongan' => $this->pangkatGolongan($user->golongan),
            'status_kepegawaian' => filled($user->status_kepegawaian) ? $user->status_kepegawaian : '-',
            'unit_kerja' => $this->unitKerjaLaporan($user->unit_kerja),
            'tim_utama' => $user->tim?->nama ?? 'Belum ditentukan',
            'nama_kegiatan' => $kegiatan->nama,
            'kode_kegiatan' => filled($kegiatan->kode) ? (string) $kegiatan->kode : '-',
            'tim_kegiatan' => $kegiatan->tim?->nama ?? 'Belum ditentukan',
            'ketua_tim' => $kegiatan->ketuaTim?->name ?? 'Belum ditentukan',
            'jenis_kepentingan' => $agenda->jenisKepentingan?->nama ?? '-',
            'tanggal_mulai' => $this->formatTanggalIndonesia($agenda->tanggal_mulai),
            'tanggal_selesai' => $this->formatTanggalIndonesia($agenda->tanggal_selesai),
            'tanggal_pelaksanaan' => $this->formatRentangTanggal(
                $agenda->tanggal_mulai,
                $agenda->tanggal_selesai
            ),
            'tanggal_surat_tugas' => $this->formatTanggalIndonesia($this->tanggalSuratTugas($agenda)),
            'durasi_hari' => $agenda->durasiHari().' hari',
            'tujuan' => $this->tujuanAgenda($agenda),
            'tujuan_lokasi' => $this->tujuanLokasi($agenda),
            'nomor_surat_tugas' => filled($agenda->no_surat_tugas) ? $agenda->no_surat_tugas : '-',
            'keterangan' => filled($agenda->keterangan) ? $agenda->keterangan : '-',
            'laporan' => filled($agenda->laporan) ? $agenda->laporan : '-',
            'hasil_kegiatan' => $this->hasilKegiatan($agenda),
            'tanggal_cetak' => $tempat.', '.$this->formatTanggalIndonesia(now()),
            'tanggal_cetak_hari' => $this->formatTanggalIndonesia(now()),
            'nama_penandatangan' => $pengaturan->nama_penandatangan,
            'jabatan_penandatangan' => $pengaturan->jabatan_penandatangan,
        ];
    }

    /**
     * Get report settings with a safe fallback when no record exists.
     */
    public function getPengaturanLaporan(): PengaturanLaporan
    {
        return PengaturanLaporan::query()->first()
            ?? new PengaturanLaporan([
                'nama_penandatangan' => '-',
                'jabatan_penandatangan' => '-',
                'tempat_cetak' => 'Cirebon',
            ]);
    }

    /**
     * Format a date in Indonesian long format.
     */
    public function formatTanggalIndonesia(CarbonInterface|string|null $tanggal): string
    {
        if ($tanggal === null || $tanggal === '') {
            return '-';
        }

        try {
            $nilai = $tanggal instanceof CarbonInterface
                ? $tanggal->copy()
                : Carbon::parse($tanggal, config('app.timezone'));
        } catch (Throwable) {
            return '-';
        }

        return $nilai->translatedFormat('j F Y');
    }

    /**
     * Format an inclusive Indonesian date range.
     */
    public function formatRentangTanggal(
        CarbonInterface|string|null $mulai,
        CarbonInterface|string|null $selesai
    ): string {
        try {
            $tanggalMulai = $mulai === null || $mulai === ''
                ? null
                : ($mulai instanceof CarbonInterface
                    ? $mulai->copy()
                    : Carbon::parse($mulai, config('app.timezone')));
            $tanggalSelesai = $selesai === null || $selesai === ''
                ? null
                : ($selesai instanceof CarbonInterface
                    ? $selesai->copy()
                    : Carbon::parse($selesai, config('app.timezone')));
        } catch (Throwable) {
            return '-';
        }

        if ($tanggalMulai === null && $tanggalSelesai === null) {
            return '-';
        }

        if ($tanggalMulai === null || $tanggalSelesai === null || $tanggalMulai->isSameDay($tanggalSelesai)) {
            return $this->formatTanggalIndonesia($tanggalMulai ?? $tanggalSelesai);
        }

        return $this->formatTanggalIndonesia($tanggalMulai)
            .' s.d. '
            .$this->formatTanggalIndonesia($tanggalSelesai);
    }

    /**
     * Format a file size for display.
     */
    public function formatUkuranFile(int $bytes): string
    {
        return $this->templateService->formatUkuranFile($bytes);
    }

    /**
     * Build a safe file name for an activity report.
     */
    public function namaFileLaporanKegiatan(Agenda $agenda): string
    {
        return 'Laporan_Kegiatan_'.$this->komponenNamaFile($agenda).'.docx';
    }

    /**
     * Build a safe file name for a local transport report.
     */
    public function namaFileLaporanTranslok(Agenda $agenda): string
    {
        return 'Laporan_Translok_'.$this->komponenNamaFile($agenda).'.docx';
    }

    /**
     * Build a file name for the activity recap.
     *
     * @param  array<string, mixed>  $filter
     */
    public function namaFileRekapKegiatan(array $filter): string
    {
        return 'Rekap_Kegiatan_'.$this->komponenPeriodeNamaFile($filter).'.docx';
    }

    /**
     * Build a file name for the employee recap.
     *
     * @param  array<string, mixed>  $filter
     */
    public function namaFileRekapPegawai(array $filter): string
    {
        return 'Rekap_Pegawai_'.$this->komponenPeriodeNamaFile($filter).'.docx';
    }

    /**
     * Build a file name for the period matrix recap.
     *
     * @param  array<string, mixed>  $filter
     */
    public function namaFileRekapPeriode(array $filter): string
    {
        $tahun = (int) ($filter['tahun'] ?? now()->year);
        $bulan = filled($filter['bulan'] ?? null) ? (int) $filter['bulan'] : (int) now()->month;

        return sprintf('Rekap_Periode_%d_%02d.docx', $tahun, $bulan);
    }

    /**
     * Apply a template to placeholder values and write a temporary document.
     *
     * @param  array<string, string>  $nilai
     */
    private function buatDokumenDariTemplate(string $jenis, array $nilai): string
    {
        $pathTemplate = $this->templateService->path($jenis);

        if (! File::isFile($pathTemplate)) {
            Log::error('Template laporan Word tidak ditemukan.', ['jenis' => $jenis]);

            throw LaporanTemplateException::belumTersedia();
        }

        try {
            $processor = new TemplateProcessor($pathTemplate);
            $variabel = $processor->getVariables();

            foreach ($nilai as $nama => $isi) {
                if (in_array($nama, $variabel, true)) {
                    $processor->setValue($nama, $this->escapeNilaiTemplate((string) $isi));
                }
            }
        } catch (Throwable $exception) {
            Log::error('Template laporan Word tidak dapat diproses.', [
                'jenis' => $jenis,
                'exception' => $exception,
            ]);

            throw LaporanTemplateException::tidakValid();
        }

        $pathSementara = $this->pathSementara();

        try {
            $processor->saveAs($pathSementara);
        } catch (Throwable $exception) {
            File::delete($pathSementara);
            Log::error('Laporan Word gagal dibuat dari template.', [
                'jenis' => $jenis,
                'exception' => $exception,
            ]);

            throw LaporanGenerationException::gagal();
        }

        if (! File::isFile($pathSementara) || File::size($pathSementara) === 0) {
            File::delete($pathSementara);

            throw LaporanGenerationException::gagal();
        }

        return $pathSementara;
    }

    /**
     * Build the common landscape recap document.
     */
    private function dokumenRekap(string $judul, string $periode, bool $matriks = false): PhpWord
    {
        $document = new PhpWord;
        $document->setDefaultFontName('Arial');
        $document->setDefaultFontSize($matriks ? 6 : 8);

        $section = $document->addSection([
            'orientation' => 'landscape',
            'paperSize' => 'A4',
            'marginTop' => 500,
            'marginBottom' => 500,
            'marginLeft' => 500,
            'marginRight' => 500,
        ]);

        $section->addText($judul, ['bold' => true, 'size' => $matriks ? 12 : 14], ['alignment' => 'center']);
        $section->addText('Periode: '.$periode, ['size' => $matriks ? 8 : 9], ['alignment' => 'center']);
        $section->addText(
            'Dicetak: '.$this->formatTanggalIndonesia(now()),
            ['size' => $matriks ? 7 : 8, 'color' => '475569'],
            ['alignment' => 'center']
        );
        $section->addTextBreak(1);

        return $document;
    }

    /**
     * Save a generated PhpWord document in the temporary report directory.
     */
    private function simpanDokumen(PhpWord $document): string
    {
        $path = $this->pathSementara();

        try {
            File::ensureDirectoryExists(dirname($path));
            IOFactory::createWriter($document, 'Word2007')->save($path);
        } catch (Throwable $exception) {
            File::delete($path);
            Log::error('Laporan rekap Word gagal dibuat.', ['exception' => $exception]);

            throw LaporanGenerationException::gagal();
        }

        if (! File::isFile($path) || File::size($path) === 0) {
            File::delete($path);

            throw LaporanGenerationException::gagal();
        }

        return $path;
    }

    /**
     * Get a unique path in the temporary report directory.
     */
    private function pathSementara(): string
    {
        $path = $this->templateService->tempDisk()->path('laporan-'.Str::uuid()->toString().'.docx');
        File::ensureDirectoryExists(dirname($path));

        return $path;
    }

    /**
     * Escape text for insertion inside a WordprocessingML text run.
     */
    private function escapeNilaiTemplate(string $nilai): string
    {
        $nilai = str_replace(["\r\n", "\r"], "\n", $nilai);
        $nilai = htmlspecialchars($nilai, ENT_QUOTES | ENT_XML1, 'UTF-8');

        return str_replace("\n", '</w:t><w:br/><w:t xml:space="preserve">', $nilai);
    }

    /**
     * Label a destination consistently with the web recap.
     */
    private function tujuanAgenda(Agenda $agenda): string
    {
        $tujuan = [];

        if ($agenda->kecamatan !== null && filled($agenda->kecamatan->nama)) {
            $tujuan[] = $this->namaWilayah($agenda->kecamatan->nama);
        }

        if (filled($agenda->tujuan_lain)) {
            $tujuan[] = $this->namaWilayah($agenda->tujuan_lain);
        }

        return $tujuan !== [] ? implode(' - ', $tujuan) : 'Tujuan Tidak Diketahui';
    }

    /**
     * Build the destination phrase used by the transport report.
     */
    private function tujuanLokasi(Agenda $agenda): string
    {
        if ($agenda->kecamatan !== null && filled($agenda->kecamatan->nama)) {
            return 'Kecamatan '.$this->namaWilayah($agenda->kecamatan->nama);
        }

        if (filled($agenda->tujuan_lain)) {
            return $this->namaWilayah($agenda->tujuan_lain);
        }

        return 'Tujuan Tidak Diketahui';
    }

    /**
     * Format a territory name with normal title casing.
     */
    private function namaWilayah(?string $nama): string
    {
        $nama = trim((string) $nama);

        if ($nama === '') {
            return '-';
        }

        return Str::title(Str::lower($nama));
    }

    /**
     * Normalize the office name printed on the transport report.
     */
    private function unitKerjaLaporan(?string $unitKerja): string
    {
        $unitKerja = trim((string) $unitKerja);

        if ($unitKerja === ''
            || in_array(Str::lower($unitKerja), ['bps kabupaten/kota', 'bps kabupaten cirebon'], true)) {
            return 'BPS Kabupaten Cirebon';
        }

        return $unitKerja;
    }

    /**
     * Strip academic titles from an employee name for document signatures.
     */
    private function namaTanpaGelar(?string $nama): string
    {
        $nama = trim((string) $nama);

        if ($nama === '') {
            return '-';
        }

        $koma = strpos($nama, ',');

        return $koma === false ? $nama : (trim(substr($nama, 0, $koma)) ?: $nama);
    }

    /**
     * Remove the office suffix from a position name.
     */
    private function jabatanTanpaUnit(?string $jabatan): string
    {
        $jabatan = trim((string) $jabatan);

        if ($jabatan === '') {
            return '-';
        }

        $tanpaUnit = trim((string) preg_replace('/\s+BPS\b.*$/i', '', $jabatan));

        if (strcasecmp($tanpaUnit, 'Kepala') === 0) {
            return 'Kepala BPS Kabupaten Cirebon';
        }

        return $tanpaUnit !== '' ? $tanpaUnit : $jabatan;
    }

    /**
     * Map a personnel grade to its Indonesian rank and grade label.
     */
    private function pangkatGolongan(?string $golongan): string
    {
        $golongan = strtoupper(trim((string) $golongan));

        if ($golongan === '') {
            return '-';
        }

        $golongan = preg_replace('#[\s-]+#', '/', $golongan) ?? $golongan;
        $golongan = preg_replace('#/+#', '/', $golongan) ?? $golongan;

        $peta = [
            'I/A' => 'Juru Muda',
            'I/B' => 'Juru Muda Tk I',
            'I/C' => 'Juru',
            'I/D' => 'Juru Tk I',
            'II/A' => 'Pengatur Muda',
            'II/B' => 'Pengatur Muda Tk I',
            'II/C' => 'Pengatur',
            'II/D' => 'Pengatur Tk I',
            'III/A' => 'Penata Muda',
            'III/B' => 'Penata Muda Tk I',
            'III/C' => 'Penata',
            'III/D' => 'Penata Tk I',
            'IV/A' => 'Pembina',
            'IV/B' => 'Pembina Tk I',
            'IV/C' => 'Pembina Utama Muda',
            'IV/D' => 'Pembina Utama Madya',
            'IV/E' => 'Pembina Utama',
        ];

        if (! isset($peta[$golongan])) {
            return $golongan;
        }

        [$tingkat, $huruf] = explode('/', $golongan);

        return $peta[$golongan].' / '.$tingkat.' '.strtolower($huruf);
    }

    /**
     * Resolve the assignment letter date from the closest available data.
     */
    private function tanggalSuratTugas(Agenda $agenda): CarbonInterface
    {
        $dibuat = $agenda->created_at;

        if ($dibuat instanceof CarbonInterface
            && $dibuat->copy()->startOfDay()->lte($agenda->tanggal_mulai->copy()->startOfDay())) {
            return $dibuat;
        }

        return $agenda->tanggal_mulai;
    }

    /**
     * Build the result paragraph for the transport report.
     */
    private function hasilKegiatan(Agenda $agenda): string
    {
        if (filled($agenda->laporan)) {
            return trim((string) $agenda->laporan);
        }

        if (filled($agenda->keterangan)) {
            return trim((string) $agenda->keterangan);
        }

        return 'Melaksanakan '.$agenda->kegiatan->nama
            .' di '.$this->tujuanAgenda($agenda)
            .' pada tanggal '.$this->formatRentangTanggal(
                $agenda->tanggal_mulai,
                $agenda->tanggal_selesai
            )
            .'.';
    }

    /**
     * Replace the example documentation image with the agenda photo.
     */
    private function gantiGambarDokumentasi(string $path, Agenda $agenda): void
    {
        try {
            $jpeg = $this->siapkanGambarDokumentasi($this->gambarDokumentasi($agenda));

            if ($jpeg === null) {
                return;
            }

            $zip = new ZipArchive;

            if ($zip->open($path) !== true) {
                return;
            }

            $documentXml = $zip->getFromName('word/document.xml');

            if (! is_string($documentXml)
                || ! str_contains($documentXml, 'DOKUMENTASI KEGIATAN')
                || $zip->locateName('word/media/image1.jpeg') === false) {
                $zip->close();

                return;
            }

            $zip->addFromString('word/media/image1.jpeg', $jpeg);
            $zip->close();
        } catch (Throwable $exception) {
            Log::warning('Gambar dokumentasi laporan translok tidak dapat disisipkan.', [
                'agenda_id' => $agenda->getKey(),
                'exception' => $exception,
            ]);
        }
    }

    /**
     * Find the first uploaded agenda photo, falling back to the office photo.
     */
    private function gambarDokumentasi(Agenda $agenda): ?string
    {
        $dokumentasi = $agenda->dokumentasi()
            ->where('tipe_file', 'like', 'image/%')
            ->orderBy('id')
            ->first();

        if ($dokumentasi !== null) {
            $path = Storage::disk('dokumentasi')->path($dokumentasi->path);

            if (is_file($path)) {
                return $path;
            }
        }

        $fallback = public_path('images/kantor-bps-cirebon.jpg');

        return is_file($fallback) ? $fallback : null;
    }

    /**
     * Crop a photo to the portrait frame used by the report template.
     */
    private function siapkanGambarDokumentasi(?string $path): ?string
    {
        if ($path === null
            || ! function_exists('imagecreatefromstring')
            || ! function_exists('imagejpeg')) {
            return null;
        }

        $data = @file_get_contents($path);

        if ($data === false || $data === '') {
            return null;
        }

        $sumber = @imagecreatefromstring($data);

        if ($sumber === false) {
            return null;
        }

        $lebarSumber = imagesx($sumber);
        $tinggiSumber = imagesy($sumber);

        if ($lebarSumber < 1 || $tinggiSumber < 1) {
            imagedestroy($sumber);

            return null;
        }

        $rasioTarget = 3124200 / 3905412;
        $rasioSumber = $lebarSumber / $tinggiSumber;

        if ($rasioSumber > $rasioTarget) {
            $tinggiCrop = $tinggiSumber;
            $lebarCrop = (int) round($tinggiSumber * $rasioTarget);
            $x = (int) round(($lebarSumber - $lebarCrop) / 2);
            $y = 0;
        } else {
            $lebarCrop = $lebarSumber;
            $tinggiCrop = (int) round($lebarSumber / $rasioTarget);
            $x = 0;
            $y = (int) round(($tinggiSumber - $tinggiCrop) / 2);
        }

        if ($lebarCrop < 1 || $tinggiCrop < 1) {
            imagedestroy($sumber);

            return null;
        }

        $kanvas = imagecreatetruecolor(800, 1000);

        if ($kanvas === false) {
            imagedestroy($sumber);

            return null;
        }

        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopyresampled(
            $kanvas,
            $sumber,
            0,
            0,
            $x,
            $y,
            800,
            1000,
            $lebarCrop,
            $tinggiCrop
        );

        ob_start();
        imagejpeg($kanvas, null, 85);
        $jpeg = ob_get_clean();

        imagedestroy($kanvas);
        imagedestroy($sumber);

        return is_string($jpeg) && $jpeg !== '' ? $jpeg : null;
    }

    /**
     * Build a safe report file name component for an agenda.
     */
    private function komponenNamaFile(Agenda $agenda): string
    {
        $nip = preg_replace('/[^0-9A-Za-z]/', '', (string) $agenda->user->nip) ?: 'NIP';
        $kode = filled($agenda->kegiatan->kode)
            ? (string) $agenda->kegiatan->kode
            : 'AGENDA-'.$agenda->getKey();
        $kode = preg_replace('/[^0-9A-Za-z_-]+/', '-', Str::ascii($kode)) ?: 'AGENDA-'.$agenda->getKey();
        $kode = trim($kode, '-_');
        $tanggal = $agenda->tanggal_mulai->format('Y-m-d');

        return $nip.'_'.$kode.'_'.$tanggal;
    }

    /**
     * Build a safe recap file name period component.
     *
     * @param  array<string, mixed>  $filter
     */
    private function komponenPeriodeNamaFile(array $filter): string
    {
        $tahun = (int) ($filter['tahun'] ?? now()->year);

        if (filled($filter['bulan'] ?? null)) {
            return sprintf('%d_%02d', $tahun, (int) $filter['bulan']);
        }

        return (string) $tahun;
    }

    /**
     * Get a readable period label from normalized filters.
     *
     * @param  array<string, mixed>  $filter
     */
    private function labelPeriode(array $filter): string
    {
        if (filled($filter['periode_label'] ?? null)) {
            return (string) $filter['periode_label'];
        }

        $tahun = (int) ($filter['tahun'] ?? now()->year);

        if (filled($filter['bulan'] ?? null)) {
            return Carbon::create($tahun, (int) $filter['bulan'], 1, 0, 0, 0, config('app.timezone'))
                ->translatedFormat('F Y');
        }

        return 'Tahun '.$tahun;
    }

    /**
     * Add a table header row.
     *
     * @param  array<int, array{label: string, lebar: int}>  $kolom
     */
    private function tambahHeaderTabel(Table $table, array $kolom): void
    {
        $header = $table->addRow();

        foreach ($kolom as $item) {
            $this->tambahSelHeader($header, $item['lebar'], $item['label']);
        }
    }

    /**
     * Add one shaded header cell.
     */
    private function tambahSelHeader(Row $row, int $lebar, string $teks): void
    {
        $row->addCell($lebar, ['bgColor' => 'E2E8F0'])
            ->addText($teks, ['bold' => true, 'size' => 7]);
    }

    /**
     * Add one regular table cell.
     */
    private function tambahSel(Row $row, int $lebar, string $teks, int $ukuran = 7): void
    {
        $row->addCell($lebar)->addText($teks, ['size' => $ukuran]);
    }

    /**
     * Add recap summary lines after a table.
     *
     * @param  array<string, string>  $ringkasan
     */
    private function tambahRingkasanRekap(Section $section, array $ringkasan): void
    {
        $section->addTextBreak(1);
        $section->addText('Ringkasan', ['bold' => true, 'size' => 9]);

        foreach ($ringkasan as $label => $nilai) {
            $section->addText($label.': '.$nilai, ['size' => 8]);
        }
    }

    /**
     * Get default recap table styling.
     *
     * @return array<string, mixed>
     */
    private function gayaTabelRekap(): array
    {
        return [
            'borderSize' => 4,
            'borderColor' => '94A3B8',
            'cellMargin' => 35,
            'alignment' => 'center',
        ];
    }

    /**
     * Compute recap summary when the caller does not provide one.
     *
     * @param  Collection<int, Agenda>  $agenda
     * @return array<string, int>
     */
    private function ringkasanAgenda(Collection $agenda): array
    {
        $total = $agenda->count();
        $sudah = $agenda->filter(fn (Agenda $item): bool => $item->sudahAdaLaporan())->count();

        return [
            'total_agenda' => $total,
            'total_pegawai' => $agenda->pluck('user_id')->unique()->count(),
            'total_hari' => $agenda->sum(fn (Agenda $item): int => $item->durasi_efektif ?? $item->durasiHari()),
            'sudah_laporan' => $sudah,
            'belum_laporan' => $total - $sudah,
        ];
    }
}
