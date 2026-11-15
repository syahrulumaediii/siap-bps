<x-app-layout>
    @php
        $agenda = $agenda ?? $sppd?->agenda;
        $pegawai = $agenda?->user ?? $sppd?->pegawai;
        $pengaturan = \App\Models\PengaturanLaporan::query()->first();

        $nomorSurat = $agenda?->no_surat_tugas ?: ($sppd?->nomor_surat_tugas ?: ($sppd?->nomor_sppd ?: '—'));
        $tanggalSurat = $agenda?->tanggal_surat_tugas 
            ? \Carbon\Carbon::parse($agenda->tanggal_surat_tugas)->translatedFormat('d F Y')
            : ($sppd?->tanggal_berangkat?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y'));
        $tujuanLokasi = $agenda?->tujuanLabel() ?: ($sppd?->kota_tujuan ?: 'Kecamatan Mundu');
        $tanggalKuitansi = $kuitansi->tanggal ? $kuitansi->tanggal->translatedFormat('d F Y') : now()->translatedFormat('d F Y');
        $namaPenerima = $kuitansi->penerima ?: ($pegawai?->name ?? '-');
        $nipPenerima = $pegawai?->nip ?: '-';
        $namaPpk = $sppd?->pejabatPemberiTugas?->name ?? ($pengaturan?->nama_penandatangan ?: 'Karno, S.T, M.A');
        $nipPpk = $sppd?->pejabatPemberiTugas?->nip ?? ($pengaturan?->nip_penandatangan ?: '198106032011011007');

        $backRoute = $agenda
            ? route('agenda.pengeluaran.index', $agenda)
            : route('sppd.pengeluaran.index', $sppd);
        $unduhWordRoute = $agenda
            ? route('agenda.kuitansi.unduh-word', [$agenda, $kuitansi])
            : route('sppd.kuitansi.unduh-word', [$sppd, $kuitansi]);
        $unduhPdfRoute = $agenda
            ? route('agenda.kuitansi.unduh-pdf', [$agenda, $kuitansi])
            : route('sppd.kuitansi.unduh-pdf', [$sppd, $kuitansi]);
        $eyebrow = $agenda
            ? 'Agenda / Pengeluaran / Kuitansi Pratinjau'
            : 'SPPD / Kuitansi / Pratinjau';
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <x-page-header
            title="Pratinjau Kuitansi Pembayaran"
            description="Tampilan format kuitansi resmi pertanggungjawaban kegiatan BPS Kabupaten Cirebon."
            :eyebrow="$eyebrow"
        >
            <x-slot name="actions">
                <a href="{{ $backRoute }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke Pengeluaran
                </a>
                <a href="{{ $unduhWordRoute }}" class="siap-btn-secondary">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh Word (.docx)
                </a>
                <a href="{{ $unduhPdfRoute }}" class="siap-btn-primary bg-rose-600 hover:bg-rose-700">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh PDF (.pdf)
                </a>
            </x-slot>
        </x-page-header>

        {{-- Lembar Kuitansi Fisik Sesuai Template BPS --}}
        <div class="siap-card border border-slate-300 bg-white p-10 font-serif text-slate-900 shadow-sm" style="font-family: 'Times New Roman', Times, serif;">
            {{-- Header Instansi Kiri Atas --}}
            <div class="text-left font-bold text-sm leading-tight text-slate-950 uppercase tracking-wide">
                <div>BADAN PUSAT STATISTIK</div>
                <div>KABUPATEN CIREBON</div>
            </div>

            {{-- Judul Kwitansi --}}
            <div class="my-8 text-center">
                <h2 class="text-2xl font-bold tracking-wider text-slate-950 uppercase">KWITANSI</h2>
                @if ($kuitansi->nomor_kuitansi)
                    <p class="mt-1 font-mono text-xs text-slate-600">Nomor: {{ $kuitansi->nomor_kuitansi }}</p>
                @endif
            </div>

            {{-- Rincian Pembayaran --}}
            <div class="my-6 space-y-2.5 text-[14px] leading-relaxed text-slate-900">
                <div class="grid grid-cols-[280px_20px_1fr]">
                    <span>Sudah terima dari</span>
                    <span>:</span>
                    <span>Kuasa Pengguna Anggaran BPS Kabupaten Cirebon</span>
                </div>
                <div class="grid grid-cols-[280px_20px_1fr]">
                    <span>Uang Sebesar</span>
                    <span>:</span>
                    <span class="font-bold text-slate-950">Rp. {{ number_format((float) ($kuitansi->nominal ?: 125000), 0, ',', '.') }}</span>
                </div>
                <div class="grid grid-cols-[280px_20px_1fr]">
                    <span>Untuk Pembayaran</span>
                    <span>:</span>
                    <span>{{ $kuitansi->keterangan ?: 'Perjalanan Dinas Dalam Kota' }}</span>
                </div>
                <div class="grid grid-cols-[280px_20px_1fr] items-start">
                    <span>Berdasarkan Surat Tugas</span>
                    <span>:</span>
                    <div>
                        <div>Nomor : {{ $nomorSurat }}</div>
                        <div>Tanggal : {{ $tanggalSurat }}</div>
                    </div>
                </div>
                <div class="grid grid-cols-[280px_20px_1fr]">
                    <span>Untuk perjalanan dinas dalam kota pada</span>
                    <span>:</span>
                    <span>{{ $tujuanLokasi }}</span>
                </div>
                <div class="grid grid-cols-[280px_20px_1fr]">
                    <span>Terbilang</span>
                    <span>:</span>
                    <span class="italic">{{ $kuitansi->terbilang ?: 'Seratus Dua Puluh Lima Ribu Rupiah' }}</span>
                </div>
            </div>

            {{-- 3 Kolom Tanda Tangan --}}
            <div class="mt-14 grid grid-cols-3 gap-6 text-center text-[13px] leading-normal text-slate-900">
                <div>
                    <div>Bendahara Pengeluaran</div>
                    <div class="mt-0.5">Lunas pada tanggal</div>
                    <div class="h-20"></div>
                    <div class="font-semibold underline">Oka Ahta Jumena,A.Md</div>
                    <div class="mt-0.5">NIP. 198412302010031001</div>
                </div>

                <div>
                    <div>Setuju dibayar</div>
                    <div class="mt-0.5">Pejabat Pembuat Komitmen</div>
                    <div class="h-20"></div>
                    <div class="font-semibold underline">{{ $namaPpk }}</div>
                    <div class="mt-0.5">NIP. {{ $nipPpk }}</div>
                </div>

                <div>
                    <div>Cirebon, {{ $tanggalKuitansi }}</div>
                    <div class="mt-0.5">Yang menerima</div>
                    <div class="h-20"></div>
                    <div class="font-semibold underline">{{ $namaPenerima }}</div>
                    <div class="mt-0.5">NIP. {{ $nipPenerima }}</div>
                </div>
            </div>
        </div>

        {{-- Tanda Tangan Digital Kuitansi --}}
        <x-digital-signature-card :document="$kuitansi" type="kuitansi" />
    </div>
</x-app-layout>
