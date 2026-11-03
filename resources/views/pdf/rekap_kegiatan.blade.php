@extends('pdf.layout')

@section('content')
    <div class="doc-title">Rekapitulasi Agenda per Kegiatan</div>
    <div class="doc-subtitle">Periode: {{ $data['periode']['label'] ?? 'Semua Periode' }}</div>

    <div style="margin-bottom: 15px; font-size: 9pt; background: #f8fafc; border: 1px solid #e2e8f0; padding: 8px 12px; border-radius: 6px;">
        <strong>Ringkasan:</strong> Total Agenda: <strong>{{ number_format($data['ringkasan']['total_agenda'] ?? 0) }}</strong> |
        Total Hari: <strong>{{ number_format($data['ringkasan']['total_hari'] ?? 0) }} hari</strong> |
        Pegawai Terlibat: <strong>{{ number_format($data['ringkasan']['total_pegawai'] ?? 0) }} orang</strong>
    </div>

    <table class="table-data table-striped">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Kegiatan</th>
                <th style="width: 20%;">Pegawai Pelaksana</th>
                <th style="width: 20%;">Waktu & Durasi</th>
                <th style="width: 18%;">Tujuan</th>
                <th style="width: 12%;">Kepentingan</th>
            </tr>
        </thead>
        <tbody>
            @php
                $agendas = $data['daftarAgenda'] instanceof \Illuminate\Pagination\LengthAwarePaginator
                    ? $data['daftarAgenda']->items()
                    : ($data['daftarAgenda'] ?? []);
            @endphp
            @forelse ($agendas as $i => $ag)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $ag->nama_kegiatan }}</strong><br>
                        <span class="text-muted" style="font-size: 8pt;">{{ $ag->tim?->nama }}</span>
                    </td>
                    <td>
                        {{ $ag->user?->name ?: $ag->pegawai?->nama }}<br>
                        <span class="text-muted" style="font-size: 8pt;">NIP. {{ $ag->user?->nip ?: $ag->pegawai?->nip }}</span>
                    </td>
                    <td>
                        {{ $ag->tanggalLabel() }}<br>
                        <span class="text-muted" style="font-size: 8pt;">({{ $ag->durasiHari() }} Hari)</span>
                    </td>
                    <td>{{ $ag->tujuanLabel() }}</td>
                    <td class="text-center">{{ $ag->jenisKepentingan?->nama ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted" style="padding: 15px;">
                        Tidak ada data agenda kegiatan untuk periode yang dipilih.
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
