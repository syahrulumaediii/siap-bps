@extends('pdf.layout')

@section('styles')
    <style>
        @page {
            margin: 0.8cm 1cm 1cm 1cm;
        }
        .matrix-table th, .matrix-table td {
            padding: 3px 2px;
            font-size: 7pt;
            text-align: center;
            border: 1px solid #cbd5e1;
        }
        .matrix-table th {
            background-color: #f1f5f9;
        }
        .weekend {
            background-color: #fef2f2;
            color: #ef4444;
        }
        .cell-agenda {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: bold;
            font-size: 6.5pt;
        }
        .cell-cuti {
            background-color: #f59e0b;
            color: #ffffff;
            font-weight: bold;
            font-size: 6.5pt;
        }
        .cell-bentrok {
            background-color: #dc2626;
            color: #ffffff;
            font-weight: bold;
            font-size: 6.5pt;
        }
    </style>
@endsection

@section('content')
    <div class="doc-title">Matriks Jadwal & Beban Kerja Pegawai</div>
    <div class="doc-subtitle">Bulan / Periode: {{ $matriks['periode']['label'] ?? '-' }}</div>

    <table class="matrix-table" style="width: 100%; margin-bottom: 10px;">
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th style="width: 140px; text-align: left; padding-left: 4px;">Nama Pegawai</th>
                @foreach ($matriks['tanggal'] as $t)
                    <th class="{{ $t['akhir_pekan'] ? 'weekend' : '' }}" style="width: 18px;">
                        {{ $t['hari_ke'] }}<br>
                        <span style="font-size: 5.5pt;">{{ mb_substr($t['nama_hari'], 0, 1) }}</span>
                    </th>
                @endforeach
                <th style="width: 35px;">Agd</th>
                <th style="width: 35px;">Cuti</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($matriks['baris'] as $idx => $b)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td style="text-align: left; padding-left: 4px; font-weight: bold; white-space: nowrap; overflow: hidden;">
                        {{ Str::limit($b['pegawai']->name, 22) }}
                    </td>
                    @foreach ($matriks['tanggal'] as $t)
                        @php
                            $sel = $b['sel'][$t['tanggal']] ?? null;
                        @endphp
                        @if ($sel)
                            @if ($sel['bentrok'] ?? false)
                                <td class="cell-bentrok">!</td>
                            @elseif (($sel['label'] ?? '') === 'CT')
                                <td class="cell-cuti">CT</td>
                            @else
                                <td class="cell-agenda">{{ mb_substr($sel['label'], 0, 2) }}</td>
                            @endif
                        @else
                            <td class="{{ $t['akhir_pekan'] ? 'weekend' : '' }}">-</td>
                        @endif
                    @endforeach
                    <td style="font-weight: bold;">{{ $b['total_hari_agenda'] }}</td>
                    <td style="color: #d97706; font-weight: bold;">{{ $b['total_hari_cuti'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($matriks['tanggal']) + 4 }}" style="padding: 15px; color: #64748b;">
                        Tidak ada data pegawai untuk periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="font-size: 7.5pt; color: #475569; margin-top: 6px;">
        <strong>Keterangan:</strong>
        <span style="display: inline-block; width: 10px; height: 10px; background: #2563eb; vertical-align: middle; margin-left: 6px;"></span> Agenda Kegiatan
        <span style="display: inline-block; width: 10px; height: 10px; background: #f59e0b; vertical-align: middle; margin-left: 6px;"></span> Cuti Pegawai (CT)
        <span style="display: inline-block; width: 10px; height: 10px; background: #dc2626; vertical-align: middle; margin-left: 6px;"></span> Bentrok Jadwal (!)
    </div>
@endsection
