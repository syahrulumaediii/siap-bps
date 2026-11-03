@extends('pdf.layout')

@section('content')
    <div class="doc-title" style="text-decoration: underline;">Lembar Disposisi Surat</div>
    <div class="doc-subtitle">Nomor Surat: {{ $surat->nomor_surat ?: '-' }}</div>

    <table class="table-data" style="margin-bottom: 20px;">
        <tr>
            <td style="width: 50%;">
                <span class="text-muted">Surat Dari / Pengirim:</span><br>
                <strong>{{ $surat->pengirim ?: '-' }}</strong>
            </td>
            <td style="width: 50%;">
                <span class="text-muted">Diterima Tanggal:</span><br>
                <strong>{{ $surat->formattedTanggalDiterima() }}</strong>
            </td>
        </tr>
        <tr>
            <td>
                <span class="text-muted">Tanggal Surat:</span><br>
                <strong>{{ $surat->formattedTanggalSurat() }}</strong>
            </td>
            <td>
                <span class="text-muted">Sifat Surat:</span><br>
                <strong style="text-transform: uppercase;">{{ $surat->sifatLabel() }}</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <span class="text-muted">Perihal:</span><br>
                <strong style="font-size: 10.5pt;">{{ $surat->perihal }}</strong>
                @if ($surat->ringkasan)
                    <div style="margin-top: 4px; font-size: 9pt; color: #334155;">{{ $surat->ringkasan }}</div>
                @endif
            </td>
        </tr>
    </table>

    <div style="font-weight: bold; font-size: 10pt; margin-bottom: 6px; text-transform: uppercase; background-color: #f1f5f9; padding: 4px 8px; border: 1px solid #cbd5e1;">
        Instruksi & Disposisi Pimpinan:
    </div>

    @if ($surat->disposisi && $surat->disposisi->isNotEmpty())
        <table class="table-data" style="margin-bottom: 25px;">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 30%;">Diteruskan Kepada</th>
                    <th style="width: 44%;">Petunjuk / Instruksi</th>
                    <th style="width: 20%;">Batas Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($surat->disposisi as $idx => $disp)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>
                            <strong>{{ $disp->penerima?->name }}</strong><br>
                            <span class="text-muted" style="font-size: 8pt;">{{ $disp->penerima?->jabatan ?: '-' }}</span>
                        </td>
                        <td>{{ $disp->instruksi }}</td>
                        <td class="text-center">{{ $disp->formattedBatasWaktu() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="border: 1px dashed #cbd5e1; padding: 25px; text-align: center; color: #94a3b8; margin-bottom: 25px;">
            - Belum ada lembar disposisi yang diterbitkan -
        </div>
    @endif

    <div class="signature-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;"></td>
                <td class="signature-cell" style="width: 50%;">
                    Sumber, {{ $surat->formattedTanggalSurat() }}<br>
                    <strong>{{ $pengaturan?->jabatan_penandatangan ?: 'Kepala Badan Pusat Statistik Kabupaten Cirebon' }}</strong>
                    <div class="signature-space"></div>
                    <strong><u>{{ $pengaturan?->nama_penandatangan ?: 'Eko Aprianto, SST, M.T.I.' }}</u></strong><br>
                    NIP. 198004122002121002
                </td>
            </tr>
        </table>
    </div>
@endsection
