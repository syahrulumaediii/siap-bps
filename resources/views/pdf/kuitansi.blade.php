@extends('pdf.layout')

@section('styles')
<style>
    @page {
        margin: 2cm 2.2cm 2cm 2.2cm;
    }
    body {
        font-family: 'Times New Roman', Times, serif;
        font-size: 10.5pt;
        line-height: 1.45;
        color: #000000;
    }
    .instansi-header {
        font-weight: bold;
        font-size: 11pt;
        line-height: 1.25;
        margin-bottom: 24px;
        text-transform: uppercase;
        text-align: left;
    }
    .kuitansi-title {
        text-align: center;
        font-weight: bold;
        font-size: 16pt;
        margin-bottom: 28px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .kuitansi-table {
        width: 100%;
        margin-bottom: 35px;
        border-collapse: collapse;
        font-size: 10.5pt;
    }
    .kuitansi-table td {
        border: none;
        padding: 4px 0;
        vertical-align: top;
    }
    .sig-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        font-size: 10.5pt;
    }
    .sig-table td {
        border: none;
        text-align: center;
        vertical-align: top;
        padding: 0;
    }
</style>
@endsection

@section('content')
@php
    $sppd = $kuitansi->sppd;
    $agenda = $kuitansi->agenda ?? $sppd?->agenda;
    $pegawai = $agenda?->user ?? $sppd?->pegawai;

    $nomorSuratTugas = $agenda?->no_surat_tugas ?: ($sppd?->nomor_surat_tugas ?: ($sppd?->nomor_sppd ?: '—'));
    $tanggalSuratTugas = $agenda?->tanggal_surat_tugas 
        ? \Carbon\Carbon::parse($agenda->tanggal_surat_tugas)->translatedFormat('d F Y')
        : ($sppd?->tanggal_berangkat?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y'));

    $tujuanLokasi = $agenda?->tujuanLabel() ?: ($sppd?->kota_tujuan ?: 'Kecamatan Mundu');
    $tanggalKuitansi = $kuitansi->tanggal ? $kuitansi->tanggal->translatedFormat('d F Y') : ($sppd?->tanggal_kembali?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y'));

    $namaPenerima = $kuitansi->penerima ?: ($pegawai?->name ?? 'Nike Dwi Putri');
    $nipPenerima = $pegawai?->nip ?: ($kuitansi->sppd?->pegawai?->nip ?? '-');

    $namaPpk = $pengaturan?->nama_penandatangan ?: 'Karno, S.T, M.A';
    $nipPpk = $pengaturan?->nip_penandatangan ?: '198106032011011007';

    $nominalFormatted = 'Rp. ' . number_format($kuitansi->nominal ?: 125000, 0, ',', '.');
    $terbilangFormatted = $kuitansi->terbilang ?: 'Seratus Dua Puluh Lima Ribu Rupiah';
@endphp

<div>
    {{-- Header Instansi Kiri Atas --}}
    <div class="instansi-header">
        BADAN PUSAT STATISTIK<br>
        KABUPATEN CIREBON
    </div>

    {{-- Judul Kwitansi --}}
    <div class="kuitansi-title">
        KWITANSI
    </div>

    {{-- Rincian Pembayaran --}}
    <table class="kuitansi-table">
        <tr>
            <td style="width: 34%;">Sudah terima dari</td>
            <td style="width: 3%;">:</td>
            <td style="width: 63%;">Kuasa Pengguna Anggaran BPS Kabupaten Cirebon</td>
        </tr>
        <tr>
            <td>Uang Sebesar</td>
            <td>:</td>
            <td>{{ $nominalFormatted }}</td>
        </tr>
        <tr>
            <td>Untuk Pembayaran</td>
            <td>:</td>
            <td>{{ $kuitansi->keterangan ?: 'Perjalanan Dinas Dalam Kota' }}</td>
        </tr>
        <tr>
            <td>Berdasarkan Surat Tugas</td>
            <td>:</td>
            <td>
                Nomor : {{ $nomorSuratTugas }}<br>
                Tanggal : {{ $tanggalSuratTugas }}
            </td>
        </tr>
        <tr>
            <td>Untuk perjalanan dinas dalam kota pada</td>
            <td>:</td>
            <td>{{ $tujuanLokasi }}</td>
        </tr>
        <tr>
            <td>Terbilang</td>
            <td>:</td>
            <td style="font-style: italic;">{{ $terbilangFormatted }}</td>
        </tr>
    </table>

    {{-- 3 Kolom Tanda Tangan --}}
    <table class="sig-table">
        <tr>
            <td style="width: 33.3%;">
                <div>Bendahara Pengeluaran</div>
                <div style="margin-top: 2px;">Lunas pada tanggal</div>
                <div style="height: 55px;"></div>
                <div><u>Oka Ahta Jumena,A.Md</u></div>
                <div style="margin-top: 2px;">NIP. 198412302010031001</div>
            </td>
            <td style="width: 33.3%;">
                <div>Setuju dibayar</div>
                <div style="margin-top: 2px;">Pejabat Pembuat Komitmen</div>
                <div style="height: 55px;"></div>
                <div><u>{{ $namaPpk }}</u></div>
                <div style="margin-top: 2px;">NIP. {{ $nipPpk }}</div>
            </td>
            <td style="width: 33.4%;">
                <div>Cirebon, {{ $tanggalKuitansi }}</div>
                <div style="margin-top: 2px;">Yang menerima</div>
                <div style="height: 55px;"></div>
                <div><u>{{ $namaPenerima }}</u></div>
                <div style="margin-top: 2px;">NIP. {{ $nipPenerima }}</div>
            </td>
        </tr>
    </table>
</div>
@endsection
