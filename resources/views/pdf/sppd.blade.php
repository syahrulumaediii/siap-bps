@extends('pdf.layout')

@section('styles')
    <style>
        @page { margin: 1.5cm 2cm 1.5cm 2cm; }
        body { font-family: 'Times New Roman', Times, serif; color: #000; font-size: 11pt; line-height: 1.35; }
        table { margin-bottom: 0; }
        td { font-size: 11pt !important; }
    </style>
@endsection

@section('content')
    @php
        $pegawai = $sppd->pegawai;
        $kegiatan = $sppd->maksud_perjalanan ?: ($sppd->agenda?->nama_kegiatan ?: '-');
        $tujuan = $sppd->kota_tujuan ?: ($sppd->agenda?->tujuanLabel() ?: 'Kabupaten Cirebon');

        // Format rentang tanggal: "24 - 31 Juli 2026" atau "24 Juli - 10 Agustus 2026"
        $mulai = $sppd->tanggal_berangkat;
        $selesai = $sppd->tanggal_kembali;
        if ($mulai && $selesai) {
            if ($mulai->format('Y-m') === $selesai->format('Y-m')) {
                $rentang = $mulai->translatedFormat('d') . ' - ' . $selesai->translatedFormat('d F Y');
            } elseif ($mulai->format('Y') === $selesai->format('Y')) {
                $rentang = $mulai->translatedFormat('d F') . ' - ' . $selesai->translatedFormat('d F Y');
            } else {
                $rentang = $mulai->translatedFormat('d F Y') . ' - ' . $selesai->translatedFormat('d F Y');
            }
        } else {
            $rentang = '-';
        }

        $tanggalSurat = $sppd->tanggal_surat ?? $sppd->created_at ?? $mulai;

        $logoPath = public_path('images/logo-bps.png'); // sesuaikan path logo
    @endphp

    {{-- Kop --}}
    <div style="text-align: center; margin-bottom: 10px;">
        @if (file_exists($logoPath))
            <img src="{{ $logoPath }}" alt="BPS" style="height: 70px; margin-bottom: 6px;">
        @endif
        <div style="font-weight: bold; font-size: 11pt;">BADAN PUSAT STATISTIK KABUPATEN CIREBON</div>
    </div>

    <div style="text-align: center; font-weight: bold; text-decoration: underline; font-size: 11pt;">SURAT TUGAS</div>
    <div style="text-align: center; font-size: 10pt; margin-bottom: 16px;">
        Nomor : {{ $sppd->nomor_surat_tugas ?: ($sppd->agenda?->no_surat_tugas ?: '..................................................') }}
    </div>

    {{-- Menimbang --}}
    <table style="width: 100%; font-size: 10pt; margin-bottom: 8px;">
        <tr>
            <td style="width: 14%; vertical-align: top;">Menimbang</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 83%; text-align: justify;">
                Bahwa dalam rangka melaksanakan kegiatan {{ $kegiatan }} perlu menunjuk
                Pegawai BPS Kabupaten Cirebon untuk melaksanakan kegiatan tersebut.
            </td>
        </tr>
    </table>

    {{-- Mengingat --}}
    @php
        $dasarHukum = [
            'Undang-undang Nomor 16 Tahun 1997 tentang Statistik (Lembaran Negara Republik Indonesia Tahun 1997 Nomor 39, Tambahan Lembaran Negara Republik Indonesia Nomor 3683);',
            'Peraturan Pemerintah Nomor 51 Tahun 1999 tentang Penyelenggaraan Statistik (Lembaran Negara Republik Indonesia Tahun 1999 Nomor 96, Tambahan Lembaran Negara Republik Indonesia Nomor 3854);',
            'Peraturan Presiden Nomor 86 Tahun 2007 tentang Badan Pusat Statistik, sebagaimana telah diubah dengan Peraturan Presiden Nomor 1 Tahun 2025 tentang Perubahan atas Peraturan Presiden Nomor 86 Tahun 2007 tentang Badan Pusat Statistik (Lembaran Negara Republik Indonesia Tahun 2025);',
            'Peraturan Badan Pusat Statistik Nomor 5 Tahun 2019 tentang Tata Naskah Dinas di Lingkungan Badan Pusat Statistik;',
            'Peraturan BPS Nomor 3 Tahun 2025 tentang Perubahan atas Peraturan Badan Pusat Statistik Nomor 5 Tahun 2023 tentang Organisasi dan Tata Kerja Badan Pusat Statistik Provinsi dan Badan Pusat Statistik Kabupaten/Kota;',
            'Undang-Undang Nomor 17 Tahun 2025 tentang Anggaran Pendapatan dan Belanja Negara Tahun Anggaran 2026',
        ];
    @endphp
    <table style="width: 100%; font-size: 10pt; margin-bottom: 18px;">
        <tr>
            <td style="width: 14%; vertical-align: top;">Mengingat</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 83%;">
                <table style="width: 100%;">
                    @foreach ($dasarHukum as $i => $dasar)
                        <tr>
                            <td style="width: 6%; vertical-align: top;">{{ $i + 1 }}.</td>
                            <td style="width: 94%; text-align: justify; padding-bottom: 6px;">{{ $dasar }}</td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>

    <div style="text-align: center; font-weight: bold; font-size: 10pt; margin-bottom: 10px;">Memberi Tugas</div>

    {{-- Kepada --}}
    <table style="width: 100%; font-size: 10pt; margin-bottom: 6px;">
        <tr>
            <td style="width: 14%; vertical-align: top;">Kepada</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 83%;">
                <table style="width: 100%;">
                    <tr>
                        <td style="width: 15%;">Nama</td>
                        <td style="width: 3%;">:</td>
                        <td>{{ $pegawai?->name ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>NIP</td>
                        <td>:</td>
                        <td>{{ $pegawai?->nip ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>Jabatan</td>
                        <td>:</td>
                        <td>{{ $pegawai?->jabatan ?: '-' }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    {{-- Untuk --}}
    <table style="width: 100%; font-size: 10pt; margin-bottom: 24px;">
        <tr>
            <td style="width: 14%; vertical-align: top;">Untuk</td>
            <td style="width: 3%; vertical-align: top;">:</td>
            <td style="width: 83%; text-align: justify;">
                {{ $kegiatan }} pada tanggal {{ $rentang }} di {{ $tujuan }}
            </td>
        </tr>
    </table>

    {{-- Tanda tangan --}}
    <div class="signature-box">
        <table style="width: 100%; font-size: 10pt;">
            <tr>
                <td style="width: 50%;"></td>
                <td class="signature-cell" style="width: 50%; text-align: center;">
                    Cirebon, {{ $tanggalSurat?->translatedFormat('d F Y') }}<br>
                    Kepala Badan Pusat Statistik<br>
                    Kabupaten Cirebon

                    @php($ttd = $sppd->latestTandaTangan())
                    @if ($ttd && $ttd->isValid())
                        <div style="margin: 6px auto; padding: 4px; border: 1px dashed #4338ca; border-radius: 4px; font-size: 8pt; color: #312e81; background: #eef2ff; text-align: center;">
                            <strong>Ditandatangani Secara Digital</strong><br>
                            {{ $ttd->nama_penandatangan }}<br>
                            <span style="font-size: 7pt; font-family: monospace;">Kode: {{ $ttd->verification_code }}</span>
                        </div>
                    @else
                        <div class="signature-space" style="height: 60px;"></div>
                    @endif

                    <strong>{{ $pengaturan?->nama_penandatangan ?: 'Eko Aprianto' }}</strong>
                </td>
            </tr>
        </table>
    </div>
@endsection