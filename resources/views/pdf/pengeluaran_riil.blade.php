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
    .header-logo-table {
        border-collapse: collapse;
        margin-bottom: 16px;
    }
    .header-logo-table td {
        border: none;
        padding: 0;
    }
    .instansi-title {
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11pt;
        font-weight: bold;
        font-style: italic;
        color: #000000;
        line-height: 1.25;
        letter-spacing: 0.3px;
    }
    .doc-main-title {
        text-align: center;
        font-weight: bold;
        font-size: 11pt;
        margin-top: 6px;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .clean-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .clean-table td {
        border: none;
        padding: 2px 0;
        vertical-align: top;
        font-size: 10pt;
    }
    .justified-text {
        text-align: justify;
        text-justify: inter-word;
        line-height: 1.45;
    }
    .numbered-item-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 6px;
    }
    .numbered-item-table td {
        border: none;
        padding: 0;
        vertical-align: top;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
        margin-bottom: 14px;
    }
    .data-table th, .data-table td {
        border: 1px solid #000000;
        font-size: 9.5pt;
    }
    .data-table th {
        padding: 5px 6px;
        text-align: center;
        font-weight: normal;
        background-color: transparent;
    }
    .data-table td {
        padding: 6px 8px;
    }
    .signature-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 8px;
    }
    .signature-table td {
        border: none;
        padding: 0;
        font-size: 10pt;
    }
</style>
@endsection

@section('content')
@php
    $logoPath = public_path('images/logo-bps.png');
    $logoSrc = (!empty($logoBase64)) ? $logoBase64 : (file_exists($logoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath)) : '');

    $agenda = $agenda ?? $sppd?->agenda;
    $pegawai = $agenda?->user ?? $sppd?->pegawai;
    $namaPegawai = $pegawai?->name ?? '-';
    $nipPegawai = $pegawai?->nip ?? '-';
    $jabatanPegawai = $pegawai?->jabatan ?: 'Statisi Ahli Muda';

    $nomorSurat = $agenda?->no_surat_tugas ?: ($sppd?->nomor_sppd ?: '—');
    $tanggalSurat = $agenda?->tanggal_surat_tugas 
        ? \Carbon\Carbon::parse($agenda->tanggal_surat_tugas)->translatedFormat('d F Y')
        : ($agenda?->tanggal_mulai?->translatedFormat('d F Y') ?? ($sppd?->tanggal_berangkat?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y')));

    $tujuanLokasi = $agenda?->tujuanLabel() ?: ($sppd?->kota_tujuan ?: 'Kecamatan Mundu');
    $tanggalSelesai = $agenda?->tanggal_selesai?->translatedFormat('d F Y') ?? ($sppd?->tanggal_kembali?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y'));

    $pengeluaranList = $agenda?->pengeluaranRiil ? $agenda->pengeluaranRiil->sortBy('tanggal_pengeluaran') : ($sppd?->pengeluaranRiil ? $sppd->pengeluaranRiil->sortBy('tanggal_pengeluaran') : collect());
    $totalNominal = (float) $pengeluaranList->sum('nominal');
    if ($totalNominal <= 0) {
        $totalNominal = (float) ($sppd?->biaya_transport ?: 125000);
    }

    $namaPpk = $pengaturan?->nama_penandatangan ?: 'Karno, S.T, M.A.';
    $nipPpk = $pengaturan?->nip_penandatangan ?: '198106032011011007';
@endphp

<div>
    {{-- Header Logo + Teks Instansi --}}
    <table class="header-logo-table">
        <tr>
            <td style="width: 58px; vertical-align: middle; padding-right: 12px;">
                @if(!empty($logoSrc))
                    <img src="{{ $logoSrc }}" style="height: 44px; width: auto;" alt="Logo BPS" />
                @endif
            </td>
            <td style="vertical-align: middle;">
                <div class="instansi-title">BADAN PUSAT STATISTIK</div>
                <div class="instansi-title">KABUPATEN CIREBON</div>
            </td>
        </tr>
    </table>

    {{-- Judul Dokumen --}}
    <div class="doc-main-title">
        DAFTAR PENGELUARAN RIIL
    </div>

    {{-- Identitas Pegawai --}}
    <p style="margin-bottom: 8px;">Yang bertanda tangan di bawah ini:</p>
    <table class="clean-table">
        <tr>
            <td style="width: 18%;">N a m a</td>
            <td style="width: 3%;">:</td>
            <td style="width: 79%;">{{ $namaPegawai }}</td>
        </tr>
        <tr>
            <td>NIP / NIK</td>
            <td>:</td>
            <td>{{ $nipPegawai }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td>{{ $jabatanPegawai }}</td>
        </tr>
    </table>

    {{-- Pernyataan Dasar Tugas --}}
    <p class="justified-text" style="margin-bottom: 12px;">
        Berdasarkan surat tugas nomor : {{ $nomorSurat }} tanggal {{ $tanggalSurat }}, dengan ini kami menyatakan dengan sesungguhnya bahwa :
    </p>

    {{-- Butir 1 --}}
    <table class="numbered-item-table">
        <tr>
            <td style="width: 22px;">1.</td>
            <td class="justified-text">
                Biaya transport mitra/pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi:
            </td>
        </tr>
    </table>

    {{-- Tabel Pengeluaran --}}
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th style="width: 62%;">Uraian</th>
                <th style="width: 30%;">Jumlah (Rp.)</th>
            </tr>
        </thead>
        <tbody>
            @if($pengeluaranList->isNotEmpty())
                @foreach ($pengeluaranList as $index => $item)
                    <tr>
                        <td style="text-align: center; vertical-align: top;">{{ $loop->iteration }}</td>
                        <td style="vertical-align: top;">
                            {!! nl2br(e($item->uraian)) !!}
                        </td>
                        <td style="text-align: right; vertical-align: middle;">
                            {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td style="text-align: center; vertical-align: top;">1</td>
                    <td style="vertical-align: top;">
                        Biaya Transport:<br>
                        BPS Kabupaten Cirebon ke {{ $tujuanLokasi }} PP
                    </td>
                    <td style="text-align: right; vertical-align: middle;">
                        {{ number_format($totalNominal, 0, ',', '.') }}
                    </td>
                </tr>
            @endif
            <tr>
                <td colspan="2" style="text-align: right; padding-right: 14px; letter-spacing: 2px;">
                    J u m l a h
                </td>
                <td style="text-align: right;">
                    {{ number_format($totalNominal, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Butir 2 --}}
    <table class="numbered-item-table" style="margin-bottom: 12px;">
        <tr>
            <td style="width: 22px;">2.</td>
            <td class="justified-text">
                Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila di kemudian hari terdapat kelebihan atas pembayaran, kami bersedia untuk menyetorkan kelebihan tersebut ke Kas Negara.
            </td>
        </tr>
    </table>

    {{-- Penutup --}}
    <p class="justified-text" style="text-indent: 22px; margin-bottom: 22px;">
        Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.
    </p>

    {{-- Tanda Tangan --}}
    <table class="signature-table">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 50%; text-align: center; padding-bottom: 6px;">
                Cirebon, {{ $tanggalSelesai }}
            </td>
        </tr>
        <tr>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div>Mengetahui/Menyetujui:</div>
                <div>Pejabat Pembuat Komitmen</div>
                <div style="height: 52px;"></div>
                <div><u>{{ $namaPpk }}</u></div>
                <div>NIP. {{ $nipPpk }}</div>
            </td>
            <td style="width: 50%; text-align: center; vertical-align: top;">
                <div>Yang melakukan perjalanan dinas,</div>
                <div style="height: 52px; margin-top: 18px;"></div>
                <div><u>{{ $namaPegawai }}</u></div>
                <div>NIP. {{ $nipPegawai }}</div>
            </td>
        </tr>
    </table>
</div>
@endsection
