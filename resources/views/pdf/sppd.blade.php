@extends('pdf.layout')

@section('content')
    <div class="doc-title">Surat Perintah Perjalanan Dinas (SPPD)</div>
    <div class="doc-subtitle">Nomor: {{ $sppd->nomor_sppd ?: '..................................................' }}</div>

    <table class="table-data" style="margin-bottom: 20px;">
        <tr>
            <td style="width: 5%;" class="text-center text-bold">1</td>
            <td style="width: 45%;" class="text-bold">Pejabat Pembuat Komitmen / Pemberi Tugas</td>
            <td style="width: 50%;">{{ $sppd->pejabatPemberiTugas?->name ?: ($pengaturan?->nama_penandatangan ?: 'Kepala BPS Kabupaten Cirebon') }}</td>
        </tr>
        <tr>
            <td class="text-center text-bold">2</td>
            <td class="text-bold">Nama Pegawai yang diperintahkan</td>
            <td><strong>{{ $sppd->pegawai?->name }}</strong></td>
        </tr>
        <tr>
            <td class="text-center text-bold">3</td>
            <td class="text-bold">NIP / Pangkat / Golongan / Jabatan</td>
            <td>
                NIP. {{ $sppd->pegawai?->nip }}<br>
                Golongan: {{ $sppd->pegawai?->golongan ?: '-' }}<br>
                Jabatan: {{ $sppd->pegawai?->jabatan ?: '-' }}
            </td>
        </tr>
        <tr>
            <td class="text-center text-bold">4</td>
            <td class="text-bold">Tingkat Biaya Perjalanan Dinas</td>
            <td>{{ $sppd->tingkat_biaya ?: 'Tingkat B' }}</td>
        </tr>
        <tr>
            <td class="text-center text-bold">5</td>
            <td class="text-bold">Maksud Perjalanan Dinas</td>
            <td>{{ $sppd->maksud_perjalanan ?: ($sppd->agenda?->nama_kegiatan ?: '-') }}</td>
        </tr>
        <tr>
            <td class="text-center text-bold">6</td>
            <td class="text-bold">Alat Angkutan yang dipergunakan</td>
            <td>{{ $sppd->alat_angkut ?: 'Kendaraan Dinas / Angkutan Umum' }}</td>
        </tr>
        <tr>
            <td class="text-center text-bold">7</td>
            <td class="text-bold">
                a. Tempat Berangkat<br>
                b. Tempat Tujuan
            </td>
            <td>
                a. {{ $sppd->kota_asal ?: 'Sumber, Kab. Cirebon' }}<br>
                b. {{ $sppd->kota_tujuan ?: ($sppd->agenda?->tujuanLabel() ?: '-') }}
            </td>
        </tr>
        <tr>
            <td class="text-center text-bold">8</td>
            <td class="text-bold">
                a. Lamanya Perjalanan Dinas<br>
                b. Tanggal Berangkat<br>
                c. Tanggal Harus Kembali
            </td>
            <td>
                a. {{ $sppd->durasiHari() }} Hari<br>
                b. {{ $sppd->tanggal_berangkat?->translatedFormat('d F Y') }}<br>
                c. {{ $sppd->tanggal_kembali?->translatedFormat('d F Y') }}
            </td>
        </tr>
        <tr>
            <td class="text-center text-bold">9</td>
            <td class="text-bold">Pembebanan Anggaran</td>
            <td>DIPA BPS Kabupaten Cirebon Tahun {{ $sppd->tanggal_berangkat?->format('Y') ?? date('Y') }}</td>
        </tr>
    </table>

    {{-- Rincian Biaya SPPD jika ada --}}
    @if ($sppd->rincianBiaya && $sppd->rincianBiaya->isNotEmpty())
        <div style="font-weight: bold; margin-bottom: 6px; font-size: 10pt;">
            Rincian Alokasi Biaya SPPD:
        </div>
        <table class="table-data" style="margin-bottom: 20px;">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 34%;">Rincian Biaya</th>
                    <th style="width: 15%;">Volume</th>
                    <th style="width: 20%;">Tarif Satuan</th>
                    <th style="width: 25%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sppd->rincianBiaya as $idx => $biaya)
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td>{{ $biaya->jenis_biaya }}</td>
                        <td class="text-center">{{ (float) $biaya->volume }} {{ $biaya->satuan }}</td>
                        <td class="text-right">Rp {{ number_format($biaya->tarif, 0, ',', '.') }}</td>
                        <td class="text-right text-bold">Rp {{ number_format($biaya->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f1f5f9; font-weight: bold;">
                    <td colspan="4" class="text-right">Total Biaya SPPD:</td>
                    <td class="text-right">Rp {{ number_format($sppd->totalBiaya(), 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <div class="signature-box">
        <table style="width: 100%;">
            <tr>
                <td style="width: 50%;"></td>
                <td class="signature-cell" style="width: 50%;">
                    Dikeluarkan di: Sumber<br>
                    Pada tanggal: {{ $sppd->tanggal_berangkat?->translatedFormat('d F Y') }}<br><br>
                    <strong>Pejabat Pembuat Komitmen</strong>
                    @php($ttd = $sppd->latestTandaTangan())
                    @if ($ttd && $ttd->isValid())
                        <div style="margin: 6px auto; padding: 4px; border: 1px dashed #4338ca; border-radius: 4px; font-size: 8pt; color: #312e81; background: #eef2ff; text-align: center;">
                            <strong>Ditandatangani Secara Digital</strong><br>
                            {{ $ttd->nama_penandatangan }}<br>
                            <span style="font-size: 7pt; font-family: monospace;">Kode: {{ $ttd->verification_code }}</span>
                        </div>
                    @else
                        <div class="signature-space"></div>
                    @endif
                    <strong><u>{{ $pengaturan?->nama_penandatangan ?: 'Eko Aprianto, SST, M.T.I.' }}</u></strong><br>
                    NIP. 198004122002121002
                </td>
            </tr>
        </table>
    </div>
@endsection
