<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\Kuitansi;
use App\Models\PengaturanLaporan;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PdfExportService
{
    /**
     * Bersihkan nama file dari karakter ilegal.
     */
    public function sanitizeFilename(string $name, string $ext = 'pdf'): string
    {
        $clean = preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $name);
        $clean = trim((string) preg_replace('/_+/', '_', (string) $clean), '_');

        return $clean.'.'.$ext;
    }

    /**
     * Ekspor Laporan Kegiatan ke PDF.
     */
    public function laporanKegiatan(Agenda $agenda): Response
    {
        $agenda->loadMissing([
            'user.tim',
            'kegiatan.tim',
            'kegiatan.ketuaTim',
            'jenisKepentingan',
            'kecamatan',
            'createdBy',
            'dokumentasi',
        ]);

        $dataAgenda = app(LaporanWordService::class)->getDataAgenda($agenda);
        $pengaturan = PengaturanLaporan::first();
        $fotoBase64 = $this->ambilFotoDokumentasiBase64($agenda);

        $pdf = Pdf::loadView('pdf.laporan_kegiatan', [
            'agenda' => $agenda,
            'data' => $dataAgenda,
            'pengaturan' => $pengaturan,
            'fotoBase64' => $fotoBase64,
            'hideKop' => true,
            'hideFooter' => true,
            'title' => 'Laporan Hasil Perjalanan Dinas - '.$agenda->nama_kegiatan,
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Laporan_Hasil_Perjalanan_Dinas_'.Str::slug($agenda->nama_kegiatan).'_'.$agenda->id);

        return $pdf->download($filename);
    }

    /**
     * Ekspor Laporan Translok ke PDF.
     */
    public function laporanTranslok(Agenda $agenda): Response
    {
        $agenda->loadMissing([
            'user.tim',
            'kegiatan.tim',
            'kegiatan.ketuaTim',
            'jenisKepentingan',
            'kecamatan',
            'createdBy',
            'dokumentasi',
            'sppd',
        ]);

        $dataAgenda = app(LaporanWordService::class)->getDataAgenda($agenda);
        $pengaturan = PengaturanLaporan::first();
        $fotoBase64 = $this->ambilFotoDokumentasiBase64($agenda);

        $pdf = Pdf::loadView('pdf.laporan_translok', [
            'agenda' => $agenda,
            'data' => $dataAgenda,
            'pengaturan' => $pengaturan,
            'fotoBase64' => $fotoBase64,
            'logoBase64' => $this->getLogoBase64(),
            'hideKop' => true,
            'hideFooter' => true,
            'title' => 'Laporan Translok - '.$agenda->nama_kegiatan,
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Laporan_Translok_'.Str::slug($agenda->nama_kegiatan).'_'.$agenda->id);

        return $pdf->download($filename);
    }

    /**
     * Ambil foto dokumentasi pertama dalam format Base64 untuk disisipkan ke PDF.
     */
    protected function ambilFotoDokumentasiBase64(Agenda $agenda): ?string
    {
        $dokFoto = $agenda->dokumentasi()
            ->where('tipe_file', 'like', 'image/%')
            ->orderBy('id')
            ->first();

        if ($dokFoto === null) {
            return null;
        }

        try {
            $fotoPath = Storage::disk('dokumentasi')->path($dokFoto->path);

            if (is_file($fotoPath)) {
                $mime = mime_content_type($fotoPath) ?: 'image/jpeg';

                return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($fotoPath));
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Ekspor Dokumen SPPD ke PDF.
     */
    public function sppd(Sppd $sppd): Response
    {
        $sppd->load(['agenda', 'pegawai', 'pejabatPemberiTugas', 'rincianBiaya']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.sppd', [
            'sppd' => $sppd,
            'pengaturan' => $pengaturan,
            'hideKop' => true,
            'hideFooter' => true,
            'title' => 'SPPD - '.($sppd->nomor_sppd ?: 'Draft'),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('SPPD_'.($sppd->nomor_sppd ? Str::slug($sppd->nomor_sppd) : 'Draft_'.$sppd->id));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Kuitansi ke PDF.
     */
    public function kuitansi(Kuitansi $kuitansi): Response
    {
        $kuitansi->load(['sppd.agenda', 'sppd.pegawai', 'pembuat']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.kuitansi', [
            'kuitansi' => $kuitansi,
            'pengaturan' => $pengaturan,
            'hideKop' => true,
            'hideFooter' => true,
            'title' => 'Kuitansi - '.($kuitansi->nomor_kuitansi ?: 'Draft'),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Kuitansi_'.($kuitansi->nomor_kuitansi ? Str::slug($kuitansi->nomor_kuitansi) : 'Draft_'.$kuitansi->id));

        return $pdf->download($filename);
    }

    /**
     * Ambil logo BPS dalam format Base64.
     */
    public function getLogoBase64(): string
    {
        $path = public_path('images/logo-bps.png');
        if (is_file($path)) {
            return 'data:image/png;base64,'.base64_encode(file_get_contents($path));
        }

        return '';
    }

    /**
     * Ekspor Rincian Pengeluaran Riil ke PDF.
     */
    public function pengeluaranRiil(Sppd $sppd): Response
    {
        $sppd->loadMissing(['agenda', 'pegawai', 'pengeluaranRiil.bukti', 'pejabatPemberiTugas']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.pengeluaran_riil', [
            'sppd' => $sppd,
            'pengaturan' => $pengaturan,
            'logoBase64' => $this->getLogoBase64(),
            'hideKop' => true,
            'hideFooter' => true,
            'title' => 'Daftar Pengeluaran Riil - '.($sppd->nomor_sppd ?: 'SPPD #'.$sppd->id),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Pengeluaran_Riil_'.($sppd->nomor_sppd ? Str::slug($sppd->nomor_sppd) : 'SPPD_'.$sppd->id));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Detail Resume SPJ ke PDF.
     */
    public function detailSpj(Spj $spj): Response
    {
        $spj->load(['agenda', 'sppd.pegawai', 'pembuat', 'currentHandler', 'dokumen', 'histories.prosesor']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.detail_spj', [
            'spj' => $spj,
            'pengaturan' => $pengaturan,
            'title' => 'Pertanggungjawaban SPJ - '.($spj->nomor_spj ?: 'SPJ #'.$spj->id),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('SPJ_'.($spj->nomor_spj ? Str::slug($spj->nomor_spj) : 'SPJ_'.$spj->id));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Surat Keluar ke PDF.
     */
    public function suratKeluar(Surat $surat): Response
    {
        $surat->load(['pembuat', 'agenda']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.surat_keluar', [
            'surat' => $surat,
            'pengaturan' => $pengaturan,
            'title' => 'Surat Keluar - '.($surat->nomor_surat ?: 'Draft'),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Surat_Keluar_'.($surat->nomor_surat ? Str::slug($surat->nomor_surat) : 'Draft_'.$surat->id));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Lembar Disposisi ke PDF.
     */
    public function lembarDisposisi(Surat $surat): Response
    {
        $surat->load(['pembuat', 'disposisi.penerima', 'disposisi.pemberi']);
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.lembar_disposisi', [
            'surat' => $surat,
            'pengaturan' => $pengaturan,
            'title' => 'Lembar Disposisi - '.($surat->nomor_surat ?: 'Surat #'.$surat->id),
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Lembar_Disposisi_'.($surat->nomor_surat ? Str::slug($surat->nomor_surat) : 'Surat_'.$surat->id));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Rekap Agenda per Kegiatan ke PDF.
     */
    public function rekapKegiatan(array $data, array $filter): Response
    {
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.rekap_kegiatan', [
            'data' => $data,
            'filter' => $filter,
            'pengaturan' => $pengaturan,
            'title' => 'Rekap Agenda per Kegiatan',
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Rekap_Kegiatan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua'));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Rekap Agenda per Pegawai ke PDF.
     */
    public function rekapPegawai(array $data, array $filter): Response
    {
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.rekap_pegawai', [
            'data' => $data,
            'filter' => $filter,
            'pengaturan' => $pengaturan,
            'title' => 'Rekap Agenda per Pegawai',
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Rekap_Pegawai_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua'));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Rekap Matriks Periode ke PDF (Format A4 Landscape).
     */
    public function rekapPeriode(array $matriks, array $filter): Response
    {
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.rekap_periode', [
            'matriks' => $matriks,
            'filter' => $filter,
            'pengaturan' => $pengaturan,
            'title' => 'Matriks Jadwal Pegawai - '.($matriks['periode']['label'] ?? 'Periode'),
        ])->setPaper('a4', 'landscape');

        $filename = $this->sanitizeFilename('Rekap_Periode_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? date('m')));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Rekap Tujuan ke PDF.
     */
    public function rekapTujuan(array $data, array $filter): Response
    {
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.rekap_tujuan', [
            'data' => $data,
            'filter' => $filter,
            'pengaturan' => $pengaturan,
            'title' => 'Rekap Agenda per Tujuan',
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Rekap_Tujuan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua'));

        return $pdf->download($filename);
    }

    /**
     * Ekspor Rekap Jenis Kepentingan ke PDF.
     */
    public function rekapJenisKepentingan(array $data, array $filter): Response
    {
        $pengaturan = PengaturanLaporan::first();

        $pdf = Pdf::loadView('pdf.rekap_jenis_kepentingan', [
            'data' => $data,
            'filter' => $filter,
            'pengaturan' => $pengaturan,
            'title' => 'Rekap Agenda per Jenis Kepentingan',
        ])->setPaper('a4', 'portrait');

        $filename = $this->sanitizeFilename('Rekap_Jenis_Kepentingan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua'));

        return $pdf->download($filename);
    }
}
