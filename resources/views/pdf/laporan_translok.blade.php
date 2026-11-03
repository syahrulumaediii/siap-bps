@extends('pdf.layout')

@section('styles')
<style>
    @page {
        margin: 1.6cm 2.2cm 1.6cm 2.2cm;
    }
    body {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 10pt;
        line-height: 1.45;
        color: #000000;
    }
    .judul-laporan {
        text-align: center;
        font-weight: bold;
        font-size: 11pt;
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 22px;
        letter-spacing: 0.5px;
    }
    .bab-judul {
        font-weight: bold;
        font-size: 10pt;
        margin-top: 10px;
        margin-bottom: 4px;
        text-transform: uppercase;
        color: #000000;
    }
    .sub-bab-judul {
        margin-left: 18px;
        margin-top: 6px;
        margin-bottom: 3px;
        font-weight: normal;
        color: #000000;
    }
    .sub-bab-isi {
        margin-left: 36px;
        margin-bottom: 8px;
        text-align: justify;
        text-justify: inter-word;
        line-height: 1.45;
    }
    .bab-isi {
        margin-left: 18px;
        margin-bottom: 12px;
        text-align: justify;
        text-justify: inter-word;
        line-height: 1.45;
    }
    .tabel-ttd {
        width: 100%;
        margin-top: 14px;
        margin-bottom: 16px;
        border-collapse: collapse;
    }
    .tabel-ttd td {
        border: none;
        padding: 0;
        vertical-align: top;
        font-size: 10pt;
    }
    .area-dokumentasi {
        text-align: center;
        margin-top: 10px;
        page-break-inside: avoid;
    }
    .judul-dokumentasi {
        font-weight: bold;
        font-size: 10.5pt;
        text-transform: uppercase;
        margin-bottom: 10px;
        letter-spacing: 0.5px;
        text-align: center;
    }
    .foto-wrapper {
        text-align: center;
    }
    .foto-kegiatan {
        max-width: 400px;
        max-height: 300px;
        display: inline-block;
        border: 1px solid #94a3b8;
    }
    .foto-info {
        font-style: italic;
        color: #64748b;
        font-size: 9pt;
        margin-top: 4px;
    }
</style>
@endsection

@section('content')
{{-- ==================== HALAMAN 1: LAPORAN HASIL PERJALANAN DINAS ==================== --}}
<div>
    <div class="judul-laporan">
        LAPORAN HASIL PERJALANAN DINAS
    </div>

    <div class="bab-judul">I. PENDAHULUAN</div>
    
    <div class="sub-bab-judul">a. Dasar Hukum :</div>
    <div class="sub-bab-isi">
        Surat Tugas dari Kepala BPS Kabupaten Cirebon Nomor : {{ $data['nomor_surat_tugas'] ?: '—' }} tanggal {{ $data['tanggal_surat_tugas'] }}.
    </div>

    <div class="sub-bab-judul">b. Maksud dan Tujuan</div>
    <div class="sub-bab-isi">
        Dalam rangka {{ $data['nama_kegiatan'] }}
    </div>

    <div class="bab-judul">II. KEGIATAN YANG DILAKSANAKAN</div>
    <div class="bab-isi">
        Melakukan {{ $data['nama_kegiatan'] }} di {{ $data['tujuan_lokasi'] }} pada tanggal {{ $data['tanggal_pelaksanaan'] }}
    </div>

    <div class="bab-judul">III. HASIL YANG DICAPAI</div>
    <div class="bab-isi">
        {!! nl2br(e($data['hasil_kegiatan'])) !!}
    </div>

    <table class="tabel-ttd">
        <tr>
            <td style="width: 58%;"></td>
            <td style="width: 42%; text-align: center;">
                <div>Pembuat Laporan,</div>
                <div style="height: 50px;"></div>
                <div>{{ $data['nama_pegawai_tanpa_gelar'] }}</div>
            </td>
        </tr>
    </table>

    <div class="area-dokumentasi">
        <div class="judul-dokumentasi">DOKUMENTASI KEGIATAN</div>

        @if (!empty($fotoBase64))
            <div class="foto-wrapper">
                <img src="{{ $fotoBase64 }}" class="foto-kegiatan" />
            </div>
        @elseif ($agenda->dokumentasi && $agenda->dokumentasi->isNotEmpty())
            <div class="foto-info">
                (Dokumentasi foto terlampir dalam sistem: {{ $agenda->dokumentasi->count() }} berkas foto)
            </div>
        @else
            <div class="foto-info">
                (Belum ada foto dokumentasi)
            </div>
        @endif
    </div>
</div>

<div class="page-break"></div>

{{-- ==================== HALAMAN 2: SURAT PERNYATAAN ==================== --}}
<div style="font-family: Arial, Helvetica, sans-serif; font-size: 10pt; line-height: 1.5; color: #111;">
    <div style="text-align: center; font-weight: bold; font-size: 11pt; margin-bottom: 24px; text-transform: uppercase;">
        SURAT PERNYATAAN
    </div>

    <p style="margin-bottom: 12px;">Yang bertanda tangan di bawah ini :</p>
    <table style="width: 100%; margin-bottom: 16px; border-collapse: collapse;">
        <tr>
            <td style="width: 25%; padding: 2px 0;">Nama</td>
            <td style="width: 3%; padding: 2px 0;">:</td>
            <td style="width: 72%; padding: 2px 0; font-weight: bold;">{{ $data['nama_pegawai_tanpa_gelar'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0;">NIP</td>
            <td style="padding: 2px 0;">:</td>
            <td style="padding: 2px 0;">{{ $data['nip'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0;">Pangkat/Golongan</td>
            <td style="padding: 2px 0;">:</td>
            <td style="padding: 2px 0;">{{ $data['pangkat_golongan'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0;">Jabatan</td>
            <td style="padding: 2px 0;">:</td>
            <td style="padding: 2px 0;">{{ $data['jabatan_tanpa_unit'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0;">Unit Kerja</td>
            <td style="padding: 2px 0;">:</td>
            <td style="padding: 2px 0;">{{ $data['unit_kerja'] }}</td>
        </tr>
    </table>

    <p style="text-align: justify; margin-bottom: 12px;">
        Menerangkan bahwa dalam rangka melaksanakan perjalanan dinas dalam kota untuk melaksanakan tugas kedinasan sesuai surat tugas nomor <strong>{{ $data['nomor_surat_tugas'] }}</strong> tanggal <strong>{{ $data['tanggal_surat_tugas'] }}</strong>, saya benar-benar tidak menggunakan kendaraan dinas.
    </p>

    <p style="text-align: justify; margin-bottom: 12px;">
        Demikian pernyataan ini kami buat dengan sebenar-benarnya untuk dipergunakan sebagaimana mestinya.
    </p>

    <p style="text-align: justify; margin-bottom: 24px;">
        Apabila terdapat kekeliruan dalam pertanggungjawaban SPD dan mengakibatkan kerugian negara, saya bersedia dituntut sesuai peraturan yang berlaku dan mengembalikan biaya transpor lokal yang sudah terlanjur saya terima ke kas negara.
    </p>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; text-align: center;">
                <div>Cirebon, {{ $data['tanggal_selesai'] }}</div>
                <div>Pelaksana Perjalanan Dinas Dalam Kota,</div>
                <div style="height: 55px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">{{ $data['nama_pegawai_tanpa_gelar'] }}</div>
                <div>NIP. {{ $data['nip'] }}</div>
            </td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

{{-- ==================== HALAMAN 3: DAFTAR PENGELUARAN RIIL ==================== --}}
@php
    $logoPath = public_path('images/logo-bps.png');
    $logoSrcTrans = (!empty($logoBase64)) ? $logoBase64 : (file_exists($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : '');
@endphp
<div>
    {{-- Header Logo + Teks Instansi --}}
    <table style="border-collapse: collapse; margin-bottom: 16px;">
        <tr>
            <td style="width: 58px; vertical-align: middle; padding-right: 12px; border: none;">
                @if(!empty($logoSrcTrans))
                    <img src="{{ $logoSrcTrans }}" style="height: 44px; width: auto;" alt="Logo BPS" />
                @endif
            </td>
            <td style="vertical-align: middle; border: none;">
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 11pt; font-weight: bold; font-style: italic; color: #000; line-height: 1.25; letter-spacing: 0.3px;">
                    BADAN PUSAT STATISTIK
                </div>
                <div style="font-family: Arial, Helvetica, sans-serif; font-size: 11pt; font-weight: bold; font-style: italic; color: #000; line-height: 1.25; letter-spacing: 0.3px;">
                    KABUPATEN CIREBON
                </div>
            </td>
        </tr>
    </table>

    <div style="text-align: center; font-weight: bold; font-size: 11pt; margin-top: 6px; margin-bottom: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
        DAFTAR PENGELUARAN RIIL
    </div>

    <p style="margin-bottom: 8px;">Yang bertanda tangan di bawah ini:</p>
    <table style="width: 100%; margin-bottom: 12px; border-collapse: collapse;">
        <tr>
            <td style="width: 18%; padding: 2px 0; border: none;">N a m a</td>
            <td style="width: 3%; padding: 2px 0; border: none;">:</td>
            <td style="width: 79%; padding: 2px 0; border: none;">{{ $data['nama_pegawai_tanpa_gelar'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0; border: none;">NIP / NIK</td>
            <td style="padding: 2px 0; border: none;">:</td>
            <td style="padding: 2px 0; border: none;">{{ $data['nip'] }}</td>
        </tr>
        <tr>
            <td style="padding: 2px 0; border: none;">Jabatan</td>
            <td style="padding: 2px 0; border: none;">:</td>
            <td style="padding: 2px 0; border: none;">{{ $data['jabatan_tanpa_unit'] }}</td>
        </tr>
    </table>

    <p style="text-align: justify; text-justify: inter-word; margin-bottom: 12px; line-height: 1.45;">
        Berdasarkan surat tugas nomor : {{ $data['nomor_surat_tugas'] ?: '—' }} tanggal {{ $data['tanggal_surat_tugas'] }}, dengan ini kami menyatakan dengan sesungguhnya bahwa :
    </p>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 6px;">
        <tr>
            <td style="width: 22px; vertical-align: top; border: none; padding: 0;">1.</td>
            <td style="vertical-align: top; border: none; padding: 0; text-align: justify; text-justify: inter-word; line-height: 1.45;">
                Biaya transport mitra/pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi:
            </td>
        </tr>
    </table>

    <table style="width: 100%; border-collapse: collapse; margin-top: 8px; margin-bottom: 14px;">
        <thead>
            <tr>
                <th style="border: 1px solid #000; padding: 5px 6px; width: 8%; text-align: center; font-weight: normal;">No</th>
                <th style="border: 1px solid #000; padding: 5px 6px; width: 62%; text-align: center; font-weight: normal;">Uraian</th>
                <th style="border: 1px solid #000; padding: 5px 6px; width: 30%; text-align: center; font-weight: normal;">Jumlah (Rp.)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="border: 1px solid #000; padding: 6px 8px; text-align: center; vertical-align: top;">1</td>
                <td style="border: 1px solid #000; padding: 6px 8px; vertical-align: top;">
                    Biaya Transport:<br>
                    BPS Kabupaten Cirebon ke {{ $data['tujuan_lokasi'] }} PP
                </td>
                <td style="border: 1px solid #000; padding: 6px 8px; text-align: right; vertical-align: middle;">
                    125.000
                </td>
            </tr>
            <tr>
                <td colspan="2" style="border: 1px solid #000; padding: 5px 12px; text-align: right; letter-spacing: 2px;">
                    J u m l a h
                </td>
                <td style="border: 1px solid #000; padding: 5px 8px; text-align: right;">
                    125.000
                </td>
            </tr>
        </tbody>
    </table>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 12px;">
        <tr>
            <td style="width: 22px; vertical-align: top; border: none; padding: 0;">2.</td>
            <td style="vertical-align: top; border: none; padding: 0; text-align: justify; text-justify: inter-word; line-height: 1.45;">
                Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila di kemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk menyetorkan kelebihan tersebut ke Kas Negara.
            </td>
        </tr>
    </table>

    <p style="text-align: justify; text-justify: inter-word; text-indent: 22px; margin-bottom: 22px; line-height: 1.45;">
        Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.
    </p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 8px;">
        <tr>
            <td style="width: 50%; border: none;"></td>
            <td style="width: 50%; border: none; text-align: center; padding-bottom: 6px;">
                Cirebon, {{ $data['tanggal_selesai'] }}
            </td>
        </tr>
        <tr>
            <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                <div>Mengetahui/Menyetujui:</div>
                <div>Pejabat Pembuat Komitmen</div>
                <div style="height: 52px;"></div>
                <div><u>Karno, S.T, M.A.</u></div>
                <div>NIP. 198106032011011007</div>
            </td>
            <td style="width: 50%; border: none; text-align: center; vertical-align: top;">
                <div>Yang melakukan perjalanan dinas,</div>
                <div style="height: 52px; margin-top: 18px;"></div>
                <div><u>{{ $data['nama_pegawai_tanpa_gelar'] }}</u></div>
                <div>NIP. {{ $data['nip'] }}</div>
            </td>
        </tr>
    </table>
</div>

<div class="page-break"></div>

{{-- ==================== HALAMAN 4: KWITANSI ==================== --}}
<div style="font-family: 'Times New Roman', Times, serif; font-size: 10.5pt; line-height: 1.45; color: #000;">
    {{-- Header Instansi Kiri Atas --}}
    <div style="font-weight: bold; font-size: 11pt; line-height: 1.25; margin-bottom: 24px; text-transform: uppercase;">
        BADAN PUSAT STATISTIK<br>
        KABUPATEN CIREBON
    </div>

    {{-- Judul Kwitansi --}}
    <div style="text-align: center; font-weight: bold; font-size: 16pt; margin-bottom: 28px; text-transform: uppercase; letter-spacing: 1px;">
        KWITANSI
    </div>

    {{-- Rincian Pembayaran --}}
    <table style="width: 100%; margin-bottom: 35px; border-collapse: collapse; font-size: 10.5pt;">
        <tr>
            <td style="width: 34%; padding: 4px 0; border: none;">Sudah terima dari</td>
            <td style="width: 3%; padding: 4px 0; border: none;">:</td>
            <td style="width: 63%; padding: 4px 0; border: none;">Kuasa Pengguna Anggaran BPS Kabupaten Cirebon</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; border: none;">Uang Sebesar</td>
            <td style="padding: 4px 0; border: none;">:</td>
            <td style="padding: 4px 0; border: none;">Rp. 125.000</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; border: none;">Untuk Pembayaran</td>
            <td style="padding: 4px 0; border: none;">:</td>
            <td style="padding: 4px 0; border: none;">Perjalanan Dinas Dalam Kota</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; vertical-align: top; border: none;">Berdasarkan Surat Tugas</td>
            <td style="padding: 4px 0; vertical-align: top; border: none;">:</td>
            <td style="padding: 4px 0; border: none;">
                Nomor : {{ $data['nomor_surat_tugas'] ?: '—' }}<br>
                Tanggal : {{ $data['tanggal_surat_tugas'] }}
            </td>
        </tr>
        <tr>
            <td style="padding: 4px 0; border: none;">Untuk perjalanan dinas dalam kota pada</td>
            <td style="padding: 4px 0; border: none;">:</td>
            <td style="padding: 4px 0; border: none;">{{ $data['tujuan_lokasi'] }}</td>
        </tr>
        <tr>
            <td style="padding: 4px 0; border: none;">Terbilang</td>
            <td style="padding: 4px 0; border: none;">:</td>
            <td style="padding: 4px 0; font-style: italic; border: none;">Seratus Dua Puluh Lima Ribu Rupiah</td>
        </tr>
    </table>

    {{-- 3 Kolom Tanda Tangan --}}
    <table style="width: 100%; border-collapse: collapse; margin-top: 25px; font-size: 10.5pt;">
        <tr>
            <td style="width: 33.3%; text-align: center; vertical-align: top; border: none;">
                <div>Bendahara Pengeluaran</div>
                <div style="margin-top: 2px;">Lunas pada tanggal</div>
                <div style="height: 55px;"></div>
                <div><u>Oka Ahta Jumena,A.Md</u></div>
                <div style="margin-top: 2px;">NIP. 198412302010031001</div>
            </td>
            <td style="width: 33.3%; text-align: center; vertical-align: top; border: none;">
                <div>Setuju dibayar</div>
                <div style="margin-top: 2px;">Pejabat Pembuat Komitmen</div>
                <div style="height: 55px;"></div>
                <div><u>Karno, S.T, M.A</u></div>
                <div style="margin-top: 2px;">NIP. 198106032011011007</div>
            </td>
            <td style="width: 33.4%; text-align: center; vertical-align: top; border: none;">
                <div>Cirebon, {{ $data['tanggal_selesai'] }}</div>
                <div style="margin-top: 2px;">Yang menerima</div>
                <div style="height: 55px;"></div>
                <div><u>{{ $data['nama_pegawai_tanpa_gelar'] }}</u></div>
                <div style="margin-top: 2px;">NIP. {{ $data['nip'] }}</div>
            </td>
        </tr>
    </table>
</div>
@endsection
