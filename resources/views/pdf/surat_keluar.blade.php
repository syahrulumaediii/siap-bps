@extends('pdf.layout')

@section('content')
    <table class="table-clean" style="margin-bottom: 20px;">
        <tr>
            <td style="width: 60%;">
                <table class="table-clean" style="margin: 0; padding: 0;">
                    <tr>
                        <td style="width: 25%;">Nomor</td>
                        <td style="width: 3%;">:</td>
                        <td style="width: 72%;">{{ $surat->nomor_surat ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td>Sifat</td>
                        <td>:</td>
                        <td><strong>{{ $surat->sifatLabel() }}</strong></td>
                    </tr>
                    <tr>
                        <td>Lampiran</td>
                        <td>:</td>
                        <td>{{ $surat->lampiran->count() > 0 ? $surat->lampiran->count() . ' Berkas' : '-' }}</td>
                    </tr>
                    <tr>
                        <td>Hal</td>
                        <td>:</td>
                        <td><strong>{{ $surat->perihal }}</strong></td>
                    </tr>
                </table>
            </td>
            <td style="width: 40%; text-align: right; vertical-align: top;">
                Sumber, {{ $surat->formattedTanggalSurat() }}
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 20px;">
        Yth. <strong>{{ $surat->penerima ?: 'Bapak/Ibu Pimpinan Instansi Terkait' }}</strong><br>
        di Tempat
    </div>

    <div style="text-align: justify; line-height: 1.6; margin-bottom: 30px; min-height: 120px;">
        {{ $surat->ringkasan ?: 'Dengan hormat, bersama ini kami sampaikan permohonan pelaksanaan kegiatan sebagaimana perihal di atas untuk dapat dikoordinasikan lebih lanjut.' }}
    </div>

    <div class="signature-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;"></td>
                <td class="signature-cell" style="width: 50%;">
                    <strong>{{ $pengaturan?->jabatan_penandatangan ?: 'Kepala Badan Pusat Statistik Kabupaten Cirebon' }}</strong>
                    <div class="signature-space"></div>
                    <strong><u>{{ $pengaturan?->nama_penandatangan ?: 'Eko Aprianto, SST, M.T.I.' }}</u></strong><br>
                    NIP. 198004122002121002
                </td>
            </tr>
        </table>
    </div>
@endsection
