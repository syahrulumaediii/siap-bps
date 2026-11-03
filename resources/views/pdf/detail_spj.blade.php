@extends('pdf.layout')

@section('content')
    <div class="doc-title">Resume Pertanggungjawaban Keuangan (SPJ)</div>
    <div class="doc-subtitle">Nomor SPJ: {{ $spj->nomor_spj ?: 'SPJ #'.$spj->id }}</div>

    <table class="table-clean" style="margin-bottom: 15px;">
        <tr>
            <td style="width: 25%;" class="text-bold">Jenis SPJ</td>
            <td style="width: 2%;">:</td>
            <td style="width: 73%;" class="text-bold">{{ $spj->jenis_spj }}</td>
        </tr>
        <tr>
            <td class="text-bold">Pelaksana / Pembuat</td>
            <td>:</td>
            <td>{{ $spj->pembuat?->name }} (NIP. {{ $spj->pembuat?->nip }})</td>
        </tr>
        <tr>
            <td class="text-bold">Kegiatan / Agenda</td>
            <td>:</td>
            <td>{{ $spj->agenda?->nama_kegiatan }}</td>
        </tr>
        @if ($spj->sppd)
            <tr>
                <td class="text-bold">Dasar SPPD</td>
                <td>:</td>
                <td>{{ $spj->sppd->nomor_sppd ?: 'SPPD #'.$spj->sppd->id }} ({{ $spj->sppd->tujuanLabel() }})</td>
            </tr>
        @endif
        <tr>
            <td class="text-bold">Status Berkas</td>
            <td>:</td>
            <td><strong>{{ $spj->labelStatus() }}</strong></td>
        </tr>
        <tr>
            <td class="text-bold">Total Diajukan</td>
            <td>:</td>
            <td class="text-bold">Rp {{ number_format($spj->total_diajukan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-bold">Total Disetujui</td>
            <td>:</td>
            <td class="text-bold" style="color: #047857;">Rp {{ number_format($spj->total_disetujui ?? $spj->total_diajukan, 0, ',', '.') }}</td>
        </tr>
        @if ($spj->tanggal_pencairan)
            <tr>
                <td class="text-bold">Tanggal Pencairan</td>
                <td>:</td>
                <td>{{ $spj->tanggal_pencairan->translatedFormat('d F Y') }}</td>
            </tr>
        @endif
    </table>

    {{-- Checklist Dokumen Kelengkapan --}}
    <div style="font-weight: bold; margin-bottom: 6px; font-size: 10pt;">
        Checklist Berkas Kelengkapan SPJ:
    </div>
    <table class="table-data" style="margin-bottom: 18px;">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 50%;">Nama Dokumen Wajib / Pendukung</th>
                <th style="width: 24%;">Status Berkas</th>
                <th style="width: 20%;">Kelengkapan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($spj->dokumen as $idx => $dok)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        {{ $dok->jenis_dokumen }}
                        @if ($dok->is_required)
                            <span style="color: #e11d48; font-size: 8pt; font-weight: bold;">*Wajib</span>
                        @endif
                    </td>
                    <td>{{ $dok->nama_file ?: '-' }}</td>
                    <td class="text-center">
                        @if ($dok->nama_file)
                            <span style="color: #047857; font-weight: bold;">Lengkap</span>
                        @else
                            <span style="color: #94a3b8; font-style: italic;">Belum Ada</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted" style="padding: 10px;">
                        Tidak ada berkas checklist dokumen.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Riwayat Status Tracking --}}
    <div style="font-weight: bold; margin-bottom: 6px; font-size: 10pt;">
        Riwayat Status Pemrosesan SPJ:
    </div>
    <table class="table-data" style="margin-bottom: 25px;">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 24%;">Waktu Proses</th>
                <th style="width: 20%;">Status</th>
                <th style="width: 25%;">Diproses Oleh</th>
                <th style="width: 25%;">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($spj->histories as $hIdx => $history)
                <tr>
                    <td class="text-center">{{ $hIdx + 1 }}</td>
                    <td class="text-center">{{ $history->processed_at?->format('d/m/Y H:i') }}</td>
                    <td class="text-center">{{ ucfirst(str_replace('_', ' ', $history->status)) }}</td>
                    <td>{{ $history->prosesor?->name ?: '-' }}</td>
                    <td>{{ $history->catatan ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted" style="padding: 10px;">
                        Belum ada riwayat proses.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature-box">
        <table style="width: 100%;">
            <tr>
                <td class="signature-cell" style="width: 50%;">
                    Diverifikasi Oleh,<br>
                    <strong>Verifikator Keuangan BPS</strong>
                    <div class="signature-space"></div>
                    <strong><u>{{ $spj->currentHandler?->name ?: ($pengaturan?->nama_penandatangan ?: 'Verifikator') }}</u></strong>
                </td>
                <td class="signature-cell" style="width: 50%;">
                    Sumber, {{ now()->translatedFormat('d F Y') }}<br>
                    Pegawai Pelaksana SPJ,
                    <div class="signature-space"></div>
                    <strong><u>{{ $spj->pembuat?->name }}</u></strong><br>
                    NIP. {{ $spj->pembuat?->nip }}
                </td>
            </tr>
        </table>
    </div>
@endsection
