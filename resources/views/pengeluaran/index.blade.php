@php
    $agenda = $agenda ?? $sppd?->agenda;
    $target = $agenda ?: $sppd;
    $backRoute = $agenda ? route('agenda.show', $agenda) : ($sppd ? route('sppd.show', $sppd) : route('agenda.index'));
    $pengeluaranCreateRoute = $agenda ? route('agenda.pengeluaran.create', $agenda) : route('sppd.pengeluaran.create', $sppd);
    $pengeluaranUnduhWordRoute = $agenda ? route('agenda.pengeluaran.unduh-word', $agenda) : route('sppd.pengeluaran.unduh-word', $sppd);
    $pengeluaranUnduhPdfRoute = $agenda ? route('agenda.pengeluaran.unduh-pdf', $agenda) : route('sppd.pengeluaran.unduh-pdf', $sppd);
    $kuitansiCreateRoute = $agenda ? route('agenda.kuitansi.create', $agenda) : route('sppd.kuitansi.create', $sppd);

    $routeEditPengeluaran = fn ($item) => $agenda ? route('agenda.pengeluaran.edit', [$agenda, $item]) : route('sppd.pengeluaran.edit', [$sppd, $item]);
    $routeDestroyPengeluaran = fn ($item) => $agenda ? route('agenda.pengeluaran.destroy', [$agenda, $item]) : route('sppd.pengeluaran.destroy', [$sppd, $item]);
    $routeVerifikasiPengeluaran = fn ($item) => $agenda ? route('agenda.pengeluaran.verifikasi', [$agenda, $item]) : route('sppd.pengeluaran.verifikasi', [$sppd, $item]);
    $routeDownloadBukti = fn ($item, $b) => $agenda ? route('agenda.pengeluaran.bukti.download', [$agenda, $item, $b]) : route('sppd.pengeluaran.bukti.download', [$sppd, $item, $b]);

    $routeShowKuitansi = fn ($k) => $agenda ? route('agenda.kuitansi.show', [$agenda, $k]) : route('sppd.kuitansi.show', [$sppd, $k]);
    $routeEditKuitansi = fn ($k) => $agenda ? route('agenda.kuitansi.edit', [$agenda, $k]) : route('sppd.kuitansi.edit', [$sppd, $k]);
    $routeDestroyKuitansi = fn ($k) => $agenda ? route('agenda.kuitansi.destroy', [$agenda, $k]) : route('sppd.kuitansi.destroy', [$sppd, $k]);
    $routeUnduhWordKuitansi = fn ($k) => $agenda ? route('agenda.kuitansi.unduh-word', [$agenda, $k]) : route('sppd.kuitansi.unduh-word', [$sppd, $k]);
    $routeUnduhPdfKuitansi = fn ($k) => $agenda ? route('agenda.kuitansi.unduh-pdf', [$agenda, $k]) : route('sppd.kuitansi.unduh-pdf', [$sppd, $k]);

    $namaPegawai = $agenda?->user?->name ?? ($sppd?->pegawai?->name ?? ($sppd?->user?->name ?? '-'));
    $nipPegawai = $agenda?->user?->nip ?? ($sppd?->pegawai?->nip ?? ($sppd?->user?->nip ?? '-'));
    $tujuan = $agenda?->tujuanLabel() ?? ($sppd?->kota_tujuan ?? '-');
    $kegiatanJudul = $agenda?->kegiatan?->nama ?? ($sppd?->maksud_perjalanan ?? 'Kegiatan Kedinasan');
    $periodeLabel = $agenda ? $agenda->rentangTanggal() : ($sppd?->tanggal_berangkat?->translatedFormat('d M Y') . ' (' . $sppd?->durasiHari() . ' hari)');

    $totalRiil = (float) $pengeluaranRiil->sum('nominal');
    $totalRiilFormatted = 'Rp ' . number_format($totalRiil, 0, ',', '.');
    $totalDiverifikasi = (float) $pengeluaranRiil->where('status_verifikasi', \App\Models\PengeluaranRiil::STATUS_DIVERIFIKASI)->sum('nominal');
    $totalDiverifikasiFormatted = 'Rp ' . number_format($totalDiverifikasi, 0, ',', '.');
    $paguSppd = $sppd ? $sppd->totalBiaya() : 0;
    $paguSppdFormatted = $sppd ? $sppd->totalBiayaFormatted() : null;
    $isMelebihi = $paguSppd > 0 && $totalRiil > $paguSppd;
@endphp

<x-app-layout>
    <div class="space-y-6">
        {{-- Header Halaman dengan Tombol Aksi Terstruktur --}}
        <x-page-header
            title="Pengeluaran Riil & Kuitansi"
            description="Pencatatan nota riil kegiatan, upload bukti pembayaran, dan penerbitan kuitansi resmi."
            eyebrow="Kegiatan / Detail / Realisasi Pengeluaran"
        >
            <x-slot name="actions">
                <a href="{{ $backRoute }}" class="siap-btn-secondary inline-flex items-center gap-1.5">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Detail Kegiatan</span>
                </a>

                {{-- Dropdown Unduh / Ekspor Berkas --}}
                <div class="relative" x-data="{ openUnduh: false }" @click.outside="openUnduh = false" @keydown.escape.window="openUnduh = false">
                    <button
                        type="button"
                        @click="openUnduh = !openUnduh"
                        class="siap-btn-secondary inline-flex items-center gap-2"
                        x-bind:aria-expanded="openUnduh.toString()"
                    >
                        <x-icon name="download" class="h-4 w-4 text-slate-500" />
                        <span>Unduh Dokumen</span>
                        <x-icon name="chevron-down" class="h-3.5 w-3.5 text-slate-400 transition duration-150" x-bind:class="openUnduh ? 'rotate-180' : ''" />
                    </button>

                    <div
                        x-cloak
                        x-show="openUnduh"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 z-50 mt-2 w-64 origin-top-right overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xl ring-1 ring-slate-900/5"
                    >
                        <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            Format Berkas Laporan Riil
                        </div>

                        <a
                            href="{{ $pengeluaranUnduhWordRoute }}"
                            class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-brand-600"
                        >
                            <span class="flex items-center gap-2.5">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-blue-50 text-blue-600">
                                    <x-icon name="file-text" class="h-4 w-4" />
                                </span>
                                <span>Daftar Pengeluaran</span>
                            </span>
                            <span class="rounded bg-blue-50 px-1.5 py-0.5 font-mono text-[10px] font-bold text-blue-700">DOCX</span>
                        </a>

                        <a
                            href="{{ $pengeluaranUnduhPdfRoute }}"
                            class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-brand-600"
                        >
                            <span class="flex items-center gap-2.5">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-rose-50 text-rose-600">
                                    <x-icon name="file-text" class="h-4 w-4" />
                                </span>
                                <span>Daftar Pengeluaran</span>
                            </span>
                            <span class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-[10px] font-bold text-rose-700">PDF</span>
                        </a>
                    </div>
                </div>

                @can('create', [\App\Models\Kuitansi::class, $target])
                    <a href="{{ $kuitansiCreateRoute }}" class="siap-btn-secondary inline-flex items-center gap-1.5">
                        <x-icon name="document-text" class="h-4 w-4 text-brand-600" />
                        <span>Buat Kuitansi</span>
                    </a>
                @endcan

                @can('create', [\App\Models\PengeluaranRiil::class, $target])
                    <a href="{{ $pengeluaranCreateRoute }}" class="siap-btn-primary inline-flex items-center gap-1.5">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Tambah Pengeluaran</span>
                    </a>
                @endcan
            </x-slot>
        </x-page-header>

        {{-- Ringkasan Konteks Kegiatan --}}
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="flex flex-wrap items-center gap-3">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                    <x-icon name="briefcase" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sm text-slate-900">{{ $kegiatanJudul }}</span>
                        @if ($agenda?->no_surat_tugas)
                            <span class="siap-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100 text-[10px] font-mono">Surat Tugas: {{ $agenda->no_surat_tugas }}</span>
                        @endif
                    </div>
                    <p class="mt-1 text-xs text-slate-600">
                        Pegawai: <strong class="font-semibold text-slate-900">{{ $namaPegawai }}</strong>
                        <span class="text-slate-400">&middot;</span>
                        NIP: <span class="font-mono text-slate-600">{{ $nipPegawai }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 sm:border-l sm:border-slate-200 sm:pl-5">
                <div class="flex items-center gap-1.5">
                    <x-icon name="map-pin" class="h-4 w-4 text-slate-400 shrink-0" />
                    <span>Lokasi: <strong class="text-slate-800">{{ $tujuan }}</strong></span>
                </div>
                <span class="hidden text-slate-300 sm:inline">&middot;</span>
                <div class="flex items-center gap-1.5">
                    <x-icon name="calendar" class="h-4 w-4 text-slate-400 shrink-0" />
                    <span>{{ $periodeLabel }}</span>
                </div>
            </div>
        </div>

        {{-- Warning Jika Melebihi Pagu (jika ada SPPD) --}}
        @if ($isMelebihi)
            <div class="flex items-start gap-3 rounded-2xl border border-rose-300 bg-rose-50 p-4 text-rose-900 shadow-sm" role="alert">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-rose-100 text-rose-700">
                    <x-icon name="alert-triangle" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="text-sm font-bold text-rose-950">Peringatan: Pengeluaran Riil Melebihi Pagu Biaya SPPD!</h3>
                    <p class="mt-0.5 text-xs leading-5 text-rose-800">
                        Total realisasi riil ({{ $totalRiilFormatted }}) melebihi pagu biaya ({{ $paguSppdFormatted }}).
                    </p>
                </div>
            </div>
        @endif

        {{-- Ringkasan Kartu Biaya & Pengeluaran (KPI Cards) --}}
        <div class="grid gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
            {{-- Kartu 1: Total Pengeluaran Riil --}}
            <div class="siap-card p-4 transition hover:border-brand-200 hover:shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-50 text-brand-600 ring-1 ring-brand-100">
                        <x-icon name="currency-dollar" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-brand-50 text-brand-700 text-[10px] font-semibold">{{ $pengeluaranRiil->count() }} Transaksi</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Total Pengeluaran Riil</p>
                <p class="mt-1 text-2xl font-extrabold tracking-[-0.03em] text-brand-700">{{ $totalRiilFormatted }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Akumulasi bukti riil yang dicatat</p>
            </div>

            {{-- Kartu 2: Pengeluaran Diverifikasi --}}
            <div class="siap-card p-4 transition hover:border-emerald-200 hover:shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                        <x-icon name="shield-check" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Telah Disetujui</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Pengeluaran Diverifikasi</p>
                <p class="mt-1 text-2xl font-extrabold tracking-[-0.03em] text-emerald-700">{{ $totalDiverifikasiFormatted }}</p>
                <p class="mt-1 text-[11px] text-slate-400">Telah disahkan oleh verifikator</p>
            </div>

            {{-- Kartu 3: Jumlah Bukti / Nota --}}
            <div class="siap-card p-4 transition hover:border-slate-300 hover:shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-50 text-indigo-600 ring-1 ring-indigo-100">
                        <x-icon name="file-text" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-indigo-50 text-indigo-700 text-[10px] font-semibold">Lampiran</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Total Berkas Nota</p>
                <p class="mt-1 text-2xl font-extrabold tracking-[-0.03em] text-slate-900">{{ $pengeluaranRiil->sum(fn ($p) => $p->bukti->count()) }} File</p>
                <p class="mt-1 text-[11px] text-slate-400">Foto bukti & dokumen terunggah</p>
            </div>

            {{-- Kartu 4: Kuitansi Resmi --}}
            <div class="siap-card p-4 transition hover:border-slate-300 hover:shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                        <x-icon name="document-text" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-amber-50 text-amber-800 text-[10px] font-semibold">{{ $kuitansiList->count() }} Kuitansi</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Kuitansi Pembayaran</p>
                <p class="mt-1 text-2xl font-extrabold tracking-[-0.03em] text-slate-900">
                    {{ $kuitansiList->isNotEmpty() ? 'Rp ' . number_format($kuitansiList->sum('nominal'), 0, ',', '.') : 'Rp 0' }}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">{{ $kuitansiList->isNotEmpty() ? 'Telah diterbitkan' : 'Belum dibuat' }}</p>
            </div>
        </div>

        {{-- Tabel Daftar Pengeluaran Riil --}}
        <section class="siap-card overflow-hidden">
            <div class="siap-card-header">
                <div>
                    <h2 class="siap-section-title">Daftar Pengeluaran Riil</h2>
                    <p class="mt-1 text-xs text-slate-500">Rincian bukti transaksi, nota/bukti fisik, dan status verifikasi.</p>
                </div>
                @can('create', [\App\Models\PengeluaranRiil::class, $target])
                    <a href="{{ $pengeluaranCreateRoute }}" class="siap-btn-secondary inline-flex items-center gap-1.5 text-xs py-1.5 px-3">
                        <x-icon name="plus" class="h-3.5 w-3.5 text-brand-600" />
                        <span>Tambah Item</span>
                    </a>
                @endcan
            </div>

            @if ($pengeluaranRiil->isEmpty())
                <div class="px-6 py-12 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="file-text" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-slate-800">Belum ada pengeluaran riil</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs text-slate-500">
                        Catat bukti transaksi pengeluaran riil, transportasi, atau penginapan untuk kegiatan ini.
                    </p>
                    @can('create', [\App\Models\PengeluaranRiil::class, $target])
                        <div class="mt-4">
                            <a href="{{ $pengeluaranCreateRoute }}" class="siap-btn-primary inline-flex items-center gap-1.5 text-xs py-2 px-3.5">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Tambah Pengeluaran Riil</span>
                            </a>
                        </div>
                    @endcan
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3 pl-6 pr-3">No</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-3 py-3">Jenis</th>
                                <th class="px-3 py-3">Uraian & Lokasi</th>
                                <th class="px-3 py-3">Bukti Fisik</th>
                                <th class="px-3 py-3 text-right">Nominal</th>
                                <th class="px-3 py-3 text-center">Status</th>
                                <th class="py-3 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($pengeluaranRiil as $index => $item)
                                <tr class="hover:bg-slate-50/75 transition">
                                    <td class="py-3.5 pl-6 pr-3 text-slate-400">{{ $index + 1 }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 font-medium text-slate-800">
                                        {{ $item->tanggal_pengeluaran->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        <span class="inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                            {{ $item->jenis_pengeluaran }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="font-semibold text-slate-900">{{ $item->uraian }}</div>
                                        @if ($item->lokasi)
                                            <div class="text-[11px] text-slate-500">Lokasi: {{ $item->lokasi }}</div>
                                        @endif
                                        @if ($item->catatan_verifikator)
                                            <div class="mt-1 rounded-lg border border-amber-200 bg-amber-50 p-2 text-[11px] text-amber-800">
                                                <strong>Catatan verifikator:</strong> {{ $item->catatan_verifikator }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3.5">
                                        @if ($item->bukti->isNotEmpty())
                                            <div class="flex flex-col gap-1">
                                                @foreach ($item->bukti as $b)
                                                    <a href="{{ $routeDownloadBukti($item, $b) }}"
                                                       class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-600 hover:text-brand-800 transition">
                                                        <x-icon name="{{ $b->isPdf() ? 'file-text' : 'image' }}" class="h-3.5 w-3.5 shrink-0" />
                                                        <span class="max-w-[140px] truncate">{{ $b->nama_file }}</span>
                                                        <span class="text-slate-400">({{ $b->ukuranFormatted() }})</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-[11px] italic text-slate-400">Tanpa berkas bukti</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">
                                        {{ $item->nominalFormatted() }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold
                                            @if ($item->status_verifikasi === 'diverifikasi') bg-emerald-100 text-emerald-800
                                            @elseif ($item->status_verifikasi === 'revisi') bg-amber-100 text-amber-800
                                            @elseif ($item->status_verifikasi === 'ditolak') bg-rose-100 text-rose-800
                                            @elseif ($item->status_verifikasi === 'diajukan') bg-blue-100 text-blue-800
                                            @else bg-slate-100 text-slate-700 @endif">
                                            {{ $item->labelStatus() }}
                                        </span>
                                        @if ($item->verifikator)
                                            <div class="mt-1 text-[10px] text-slate-400">
                                                Oleh: <span class="font-medium text-slate-600">{{ $item->verifikator->name }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @can('verify', $item)
                                                @if ($item->status_verifikasi !== 'diverifikasi')
                                                    <form action="{{ $routeVerifikasiPengeluaran($item) }}" method="POST" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="status_verifikasi" value="diverifikasi">
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700"
                                                            title="Setujui Langsung Pengeluaran Ini"
                                                        >
                                                            <x-icon name="check" class="h-3.5 w-3.5" />
                                                            <span>Setujui</span>
                                                        </button>
                                                    </form>
                                                @endif

                                                <div x-data="{ openModal: false }" class="inline">
                                                    <button type="button" @click="openModal = true" class="rounded-lg border border-brand-200 bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-700 hover:bg-brand-100 transition">
                                                        {{ $item->status_verifikasi === 'diverifikasi' ? 'Ubah Status' : 'Keputusan' }}
                                                    </button>

                                                    <template x-teleport="body">
                                                        <div x-show="openModal" x-transition.opacity class="fixed inset-0 z-[80] flex items-center justify-center overflow-y-auto bg-slate-950/60 backdrop-blur-sm p-4 text-left" style="display: none;" x-cloak @keydown.escape.window="openModal = false">
                                                            <div @click.outside="openModal = false" class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl">
                                                                <h3 class="text-base font-bold text-slate-900">Verifikasi Pengeluaran</h3>
                                                                <p class="mt-1 text-xs text-slate-500">
                                                                    {{ $item->uraian }} &bull; {{ $item->nominalFormatted() }}
                                                                </p>

                                                                <form action="{{ $routeVerifikasiPengeluaran($item) }}" method="POST" class="mt-4 space-y-4">
                                                                    @csrf
                                                                    <div>
                                                                        <label class="block text-xs font-semibold text-slate-700">Keputusan Verifikasi</label>
                                                                        <select name="status_verifikasi" required class="siap-input mt-1 w-full text-xs">
                                                                            <option value="diverifikasi" @selected($item->status_verifikasi === 'diverifikasi')>✓ Setujui (Diverifikasi)</option>
                                                                            <option value="revisi" @selected($item->status_verifikasi === 'revisi')>↻ Minta Revisi</option>
                                                                            <option value="ditolak" @selected($item->status_verifikasi === 'ditolak')>✕ Tolak</option>
                                                                        </select>
                                                                    </div>

                                                                    <div>
                                                                        <label class="block text-xs font-semibold text-slate-700">Catatan Verifikator (Wajib jika revisi / tolak)</label>
                                                                        <textarea name="catatan_verifikator" rows="3" class="siap-input mt-1 w-full text-xs" placeholder="Tuliskan catatan kekurangan atau alasan perbaikan...">{{ $item->catatan_verifikator }}</textarea>
                                                                    </div>

                                                                    <div class="flex justify-end gap-2 pt-2">
                                                                        <button type="button" @click="openModal = false" class="siap-btn-secondary text-xs">Batal</button>
                                                                        <button type="submit" class="siap-btn-primary text-xs">Simpan Keputusan</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            @endcan

                                            @can('update', $item)
                                                <a href="{{ $routeEditPengeluaran($item) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-brand-50 hover:text-brand-600 transition" title="Ubah Pengeluaran">
                                                    <x-icon name="pencil" class="h-4 w-4" />
                                                </a>
                                            @endcan

                                            @can('delete', $item)
                                                <form action="{{ $routeDestroyPengeluaran($item) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini beserta berkas buktinya?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition" title="Hapus Pengeluaran">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Tabel Berkas Kuitansi Pembayaran --}}
        <section class="siap-card overflow-hidden">
            <div class="siap-card-header">
                <div>
                    <h2 class="siap-section-title">Berkas Kuitansi Pembayaran</h2>
                    <p class="mt-1 text-xs text-slate-500">Bukti pembayaran dan tanda terima keuangan resmi pelaksanaan kegiatan.</p>
                </div>
                @can('create', [\App\Models\Kuitansi::class, $target])
                    <a href="{{ $kuitansiCreateRoute }}" class="siap-btn-secondary inline-flex items-center gap-1.5 text-xs py-1.5 px-3">
                        <x-icon name="plus" class="h-3.5 w-3.5 text-brand-600" />
                        <span>Buat Kuitansi</span>
                    </a>
                @endcan
            </div>

            @if ($kuitansiList->isEmpty())
                <div class="px-6 py-12 text-center">
                    <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="document-text" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-slate-800">Belum ada kuitansi pembayaran</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs text-slate-500">
                        Kuitansi pembayaran resmi dapat dibuat untuk keperluan tanda terima pencairan anggaran kegiatan.
                    </p>
                    @can('create', [\App\Models\Kuitansi::class, $target])
                        <div class="mt-4">
                            <a href="{{ $kuitansiCreateRoute }}" class="siap-btn-primary inline-flex items-center gap-1.5 text-xs py-2 px-3.5">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Buat Kuitansi Sekarang</span>
                            </a>
                        </div>
                    @endcan
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3 pl-6 pr-3">No Kuitansi</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-3 py-3">Penerima</th>
                                <th class="px-3 py-3">Keterangan</th>
                                <th class="px-3 py-3 text-right">Nominal</th>
                                <th class="py-3 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($kuitansiList as $k)
                                <tr class="hover:bg-slate-50/75 transition">
                                    <td class="py-3.5 pl-6 pr-3 font-semibold text-slate-800">
                                        {{ $k->nomor_kuitansi ?: 'Draft (Belum bernomor)' }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-slate-600">
                                        {{ $k->tanggal->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="px-3 py-3.5 font-medium text-slate-800">
                                        {{ $k->penerima }}
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="max-w-md truncate text-slate-700">{{ $k->keterangan }}</div>
                                        <div class="text-[11px] italic text-slate-400">Terbilang: {{ $k->terbilang }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">
                                        {{ $k->nominalFormatted() }}
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ $routeUnduhWordKuitansi($k) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-brand-600" title="Unduh Kuitansi Word">
                                                <x-icon name="download" class="h-3 w-3 text-slate-400" />
                                                <span>Word</span>
                                            </a>
                                            <a href="{{ $routeUnduhPdfKuitansi($k) }}" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-medium text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-brand-600" title="Unduh Kuitansi PDF">
                                                <x-icon name="download" class="h-3 w-3 text-slate-400" />
                                                <span>PDF</span>
                                            </a>
                                            <a href="{{ $routeShowKuitansi($k) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-brand-50 hover:text-brand-600 transition" title="Pratinjau Kuitansi">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                            @can('update', $k)
                                                <a href="{{ $routeEditKuitansi($k) }}" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-brand-50 hover:text-brand-600 transition" title="Ubah Kuitansi">
                                                    <x-icon name="pencil" class="h-4 w-4" />
                                                </a>
                                            @endcan
                                            @can('delete', $k)
                                                <form action="{{ $routeDestroyKuitansi($k) }}" method="POST" onsubmit="return confirm('Hapus kuitansi ini?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition" title="Hapus Kuitansi">
                                                        <x-icon name="trash" class="h-4 w-4" />
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
