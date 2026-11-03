@extends('pdf.layout')

@section('content')
    <div class="doc-title">Rekapitulasi Agenda per Wilayah / Tujuan</div>
    <div class="doc-subtitle">Periode: {{ $data['periode']['label'] ?? 'Semua Periode' }}</div>

    <div style="margin-bottom: 15px; font-size: 9pt; background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px;">
        <strong>Ringkasan:</strong> Total Tujuan: <strong>{{ number_format($data['ringkasan']['total_tujuan'] ?? 0) }} lokasi</strong> |
        Total Agenda: <strong>{{ number_format($data['ringkasan']['total_agenda'] ?? 0) }}</strong> |
        Total Hari Kunjungan: <strong>{{ number_format($data['ringkasan']['total_hari'] ?? 0) }} hari</strong>
    </div>

    <table class="table-data table-striped">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Kode Wilayah</th>
                <th style="width: 35%;">Nama Tujuan / Kecamatan</th>
                <th style="width: 14%;">Jml Agenda</th>
                <th style="width: 14%;">Jml Pegawai</th>
                <th style="width: 16%;">Total Hari</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data['kelompok'] ?? [] as $i => $row)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center font-mono">{{ $row['kode_kecamatan'] ?: '-' }}</td>
                    <td><strong>{{ $row['nama_tujuan'] }}</strong></td>
                    <td class="text-center font-bold">{{ $row['jumlah_agenda'] }}</td>
                    <td class="text-center">{{ $row['jumlah_pegawai'] }} orang</td>
                    <td class="text-center">{{ $row['total_hari'] }} hari</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 15px;">
                        Tidak ada data rekap tujuan untuk periode yang dipilih.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;"></td>
                <td class="signature-cell" style="width: 50%;">
                    Sumber, {{ now()->translatedFormat('d F Y') }}<br>
                    <strong>{{ $pengaturan?->jabatan_penandatangan ?: 'Kepala Badan Pusat Statistik Kabupaten Cirebon' }}</strong>
                    <div class="signature-space"></div>
                    <strong><u>{{ $pengaturan?->nama_penandatangan ?: 'Eko Aprianto, SST, M.T.I.' }}</u></strong><br>
                    NIP. 198004122002121002
                </td>
            </tr>
        </table>
    </div>
@endsection
