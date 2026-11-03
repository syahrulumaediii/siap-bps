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
<div>
    {{-- Judul Laporan --}}
    <div class="judul-laporan">
        LAPORAN HASIL PERJALANAN DINAS
    </div>

    {{-- I. PENDAHULUAN --}}
    <div class="bab-judul">I. PENDAHULUAN</div>
    
    <div class="sub-bab-judul">a. Dasar Hukum :</div>
    <div class="sub-bab-isi">
        Surat Tugas dari Kepala BPS Kabupaten Cirebon Nomor : {{ $data['nomor_surat_tugas'] ?: '—' }} tanggal {{ $data['tanggal_surat_tugas'] }}.
    </div>

    <div class="sub-bab-judul">b. Maksud dan Tujuan</div>
    <div class="sub-bab-isi">
        Dalam rangka {{ $data['nama_kegiatan'] }}
    </div>

    {{-- II. KEGIATAN YANG DILAKSANAKAN --}}
    <div class="bab-judul">II. KEGIATAN YANG DILAKSANAKAN</div>
    <div class="bab-isi">
        Melakukan {{ $data['nama_kegiatan'] }} di {{ $data['tujuan_lokasi'] }} pada tanggal {{ $data['tanggal_pelaksanaan'] }}
    </div>

    {{-- III. HASIL YANG DICAPAI --}}
    <div class="bab-judul">III. HASIL YANG DICAPAI</div>
    <div class="bab-isi">
        {!! nl2br(e($data['hasil_kegiatan'])) !!}
    </div>

    {{-- Blok Tanda Tangan --}}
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

    {{-- DOKUMENTASI KEGIATAN --}}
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
@endsection
