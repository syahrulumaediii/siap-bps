<x-app-layout>
    @php
        $indexRoute = $isAdmin ? 'admin.agenda.index' : 'agenda.index';
        $editRoute = $isAdmin ? 'admin.agenda.edit' : 'agenda.edit';
        $destroyRoute = $isAdmin ? 'admin.agenda.destroy' : 'agenda.destroy';
        $laporanKegiatanRoute = $isAdmin ? 'admin.agenda.laporan-kegiatan' : 'agenda.laporan-kegiatan';
        $laporanTranslokRoute = $isAdmin ? 'admin.agenda.laporan-translok' : 'agenda.laporan-translok';
        $laporanKegiatanPdfRoute = $isAdmin ? 'admin.agenda.laporan-kegiatan.pdf' : 'agenda.laporan-kegiatan.pdf';
        $laporanTranslokPdfRoute = $isAdmin ? 'admin.agenda.laporan-translok.pdf' : 'agenda.laporan-translok.pdf';
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Detail Agenda"
            description="Informasi lengkap pelaksanaan kegiatan, laporan, dan dokumentasi."
            eyebrow="{{ $isAdmin ? 'Manajemen Agenda / Detail' : 'Agenda Saya / Detail' }}"
        >
            <x-slot name="actions">
                <a href="{{ route($indexRoute) }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>

                {{-- Dropdown Unduh Berkas / Laporan --}}
                <div class="relative" x-data="{ openUnduh: false }" x-on:click.outside="openUnduh = false" x-on:keydown.escape.window="openUnduh = false">
                    <button
                        type="button"
                        class="siap-btn-secondary inline-flex items-center gap-2"
                        x-on:click="openUnduh = !openUnduh"
                        x-bind:aria-expanded="openUnduh.toString()"
                    >
                        <x-icon name="download" class="h-4 w-4 text-brand-600" />
                        <span>Unduh Laporan</span>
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
                        class="absolute right-0 z-50 mt-2 w-72 origin-top-right overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10"
                    >
                        <div class="px-2.5 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Laporan Hasil Perjalanan Dinas</p>
                        </div>
                        <a
                            href="{{ route($laporanKegiatanRoute, $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-brand-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-blue-600" />
                                Format Word
                            </span>
                            <span class="rounded bg-blue-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-blue-700">DOCX</span>
                        </a>
                        <a
                            href="{{ route($laporanKegiatanPdfRoute, $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-rose-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-rose-600" />
                                Format PDF
                            </span>
                            <span class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-rose-700">PDF</span>
                        </a>

                        <div class="my-1.5 border-t border-slate-100"></div>

                        <div class="px-2.5 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Paket Translok (Termasuk Kwitansi)</p>
                        </div>
                        <a
                            href="{{ route($laporanTranslokRoute, $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-blue-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-blue-600" />
                                Format Word (Hal. 4 Kwitansi)
                            </span>
                            <span class="rounded bg-blue-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-blue-700">DOCX</span>
                        </a>
                        <a
                            href="{{ route($laporanTranslokPdfRoute, $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-rose-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-rose-600" />
                                Format PDF (Hal. 4 Kwitansi)
                            </span>
                            <span class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-rose-700">PDF</span>
                        </a>
                        <div class="my-1.5 border-t border-slate-100"></div>

                        <div class="px-2.5 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pengeluaran Riil & Kuitansi</p>
                        </div>
                        <a
                            href="{{ route('agenda.pengeluaran.unduh-word', $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-blue-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-blue-600" />
                                Daftar Pengeluaran Riil
                            </span>
                            <span class="rounded bg-blue-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-blue-700">DOCX</span>
                        </a>
                        <a
                            href="{{ route('agenda.pengeluaran.unduh-pdf', $agenda) }}"
                            class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-rose-600"
                        >
                            <span class="flex items-center gap-2">
                                <x-icon name="file-text" class="h-4 w-4 text-rose-600" />
                                Daftar Pengeluaran Riil
                            </span>
                            <span class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-rose-700">PDF</span>
                        </a>
                        @if ($latestKuitansi = $agenda->latestKuitansi())
                            <a
                                href="{{ route('agenda.kuitansi.unduh-word', [$agenda, $latestKuitansi]) }}"
                                class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-blue-600"
                            >
                                <span class="flex items-center gap-2">
                                    <x-icon name="document-text" class="h-4 w-4 text-blue-600" />
                                    Kuitansi Pembayaran
                                </span>
                                <span class="rounded bg-blue-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-blue-700">DOCX</span>
                            </a>
                            <a
                                href="{{ route('agenda.kuitansi.unduh-pdf', [$agenda, $latestKuitansi]) }}"
                                class="flex items-center justify-between rounded-xl px-2.5 py-2 text-xs font-medium text-slate-700 transition hover:bg-slate-50 hover:text-rose-600"
                            >
                                <span class="flex items-center gap-2">
                                    <x-icon name="document-text" class="h-4 w-4 text-rose-600" />
                                    Kuitansi Pembayaran
                                </span>
                                <span class="rounded bg-rose-50 px-1.5 py-0.5 font-mono text-[10px] font-semibold text-rose-700">PDF</span>
                            </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('agenda.pengeluaran.index', $agenda) }}" class="siap-btn-secondary">
                    <x-icon name="currency-dollar" class="h-4 w-4 text-emerald-600" />
                    Pengeluaran & Kuitansi
                </a>

                <a href="{{ route($editRoute, $agenda) }}" class="siap-btn-primary">
                    <x-icon name="pencil" class="h-4 w-4" />
                    Edit
                </a>

                {{-- <x-confirm-delete
                    :action="route($destroyRoute, $agenda)"
                    :title="'Hapus agenda '.$agenda->kegiatan->nama.'?'"
                    message="Agenda beserta seluruh dokumentasinya akan dihapus dari sistem dan penyimpanan."
                    label="Hapus"
                /> --}}
            </x-slot>
        </x-page-header>

        <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] shadow-xl shadow-slate-950/10">
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative p-6 sm:p-8 lg:p-10">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-blue-100">
                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $agenda->kegiatan->warna }}"></span>
                        Agenda Kegiatan
                    </span>
                    <span @class([
                        'siap-badge',
                        'bg-emerald-400/15 text-emerald-200 ring-1 ring-emerald-300/20' => $agenda->sudahAdaLaporan(),
                        'bg-amber-400/15 text-amber-200 ring-1 ring-amber-300/20' => ! $agenda->sudahAdaLaporan(),
                    ])>
                        {{ $agenda->sudahAdaLaporan() ? 'Laporan Sudah Diisi' : 'Laporan Belum Diisi' }}
                    </span>
                </div>

                <div class="mt-4 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="min-w-0">
                        <h1 class="text-2xl font-extrabold leading-tight tracking-[-0.035em] text-white sm:text-3xl">
                            {{ $agenda->kegiatan->nama }}
                        </h1>
                        <p class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-300">
                            <span>Kode: <span class="font-mono font-semibold text-white">{{ $agenda->kegiatan->kodeLabel() }}</span></span>
                            <span class="text-slate-600">&middot;</span>
                            <span>{{ $agenda->kegiatan->tim->nama }}</span>
                            <span class="text-slate-600">&middot;</span>
                            <span>{{ $agenda->kegiatan->tahun }}</span>
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-white/10 bg-white/[0.06] px-4 py-3 backdrop-blur">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-500/20 text-brand-200 ring-1 ring-white/10">
                            <x-icon name="calendar" class="h-5 w-5" />
                        </span>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pelaksanaan</p>
                            <p class="mt-0.5 text-xs font-semibold text-white">{{ $agenda->tanggalLabel() }}</p>
                            <p class="mt-0.5 text-[10px] text-slate-400">{{ $agenda->durasiHari() }} hari</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
            <div class="min-w-0 space-y-6">
                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Pelaksanaan Kegiatan</h2>
                            <p class="mt-1 text-xs text-slate-500">Detail waktu, jenis kepentingan, dan tujuan agenda.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600">
                            <x-icon name="activity" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <dl class="grid gap-x-8 gap-y-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal mulai</dt>
                            <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $agenda->tanggal_mulai->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal selesai</dt>
                            <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $agenda->tanggal_selesai->translatedFormat('d F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Durasi</dt>
                            <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $agenda->durasiHari() }} hari</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Jenis kepentingan</dt>
                            <dd class="mt-1.5"><span class="siap-badge bg-brand-50 text-brand-700">{{ $agenda->jenisKepentingan->nama }}</span></dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tujuan</dt>
                            <dd class="mt-1.5 flex items-start gap-2 text-sm font-medium text-slate-700">
                                <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                                {{ $agenda->tujuanLabel() }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Nomor surat tugas</dt>
                            <dd class="mt-1.5 font-mono text-sm font-medium text-slate-700">{{ $agenda->no_surat_tugas ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Ketua tim kegiatan</dt>
                            <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $agenda->kegiatan->ketuaTim?->name ?? 'Belum ditentukan' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Keterangan</dt>
                            <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $agenda->keterangan ?: '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Laporan Kegiatan</h2>
                            <p class="mt-1 text-xs text-slate-500">Laporan dapat diisi setelah kegiatan selesai.</p>
                        </div>
                        <span @class([
                            'siap-badge',
                            'bg-emerald-50 text-emerald-700' => $agenda->sudahAdaLaporan(),
                            'bg-amber-50 text-amber-700' => ! $agenda->sudahAdaLaporan(),
                        ])>{{ $agenda->sudahAdaLaporan() ? 'Sudah Diisi' : 'Belum Diisi' }}</span>
                    </div>

                    <div class="p-5 sm:p-6">
                        @if ($agenda->sudahAdaLaporan())
                            <p class="whitespace-pre-line text-sm leading-7 text-slate-700">{{ $agenda->laporan }}</p>

                            <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
                                <span class="text-xs font-semibold text-slate-500 mr-1">Unduh Dokumen:</span>
                                <a href="{{ route($laporanKegiatanRoute, $agenda) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700" title="Unduh Laporan Hasil Perjalanan Dinas (.docx)">
                                    <x-icon name="download" class="h-3.5 w-3.5 text-blue-600" />
                                    Laporan (.docx)
                                </a>
                                <a href="{{ route($laporanKegiatanPdfRoute, $agenda) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100" title="Unduh Laporan Hasil Perjalanan Dinas (.pdf)">
                                    <x-icon name="download" class="h-3.5 w-3.5 text-rose-600" />
                                    Laporan (.pdf)
                                </a>
                                <a href="{{ route($laporanTranslokRoute, $agenda) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700" title="Unduh Paket Berkas Translok Lengkap (.docx)">
                                    <x-icon name="download" class="h-3.5 w-3.5 text-blue-600" />
                                    Translok (.docx)
                                </a>
                                <a href="{{ route($laporanTranslokPdfRoute, $agenda) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-rose-200 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100" title="Unduh Paket Berkas Translok Lengkap (.pdf)">
                                    <x-icon name="download" class="h-3.5 w-3.5 text-rose-600" />
                                    Translok (.pdf)
                                </a>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 px-5 py-8 text-center">
                                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white text-slate-400 shadow-sm ring-1 ring-slate-200">
                                    <x-icon name="file-text" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-slate-700">Laporan kegiatan belum diisi.</p>
                                <p class="mt-1 text-xs text-slate-500">Lengkapi laporan melalui tombol Ubah Agenda.</p>
                            </div>
                        @endif
                    </div>
                </section>

                @include('pegawai.agenda.partials.dokumentasi', ['agenda' => $agenda])
            </div>

            <div class="min-w-0 space-y-6">
                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Pengeluaran Riil & Kuitansi</h2>
                            <p class="mt-1 text-xs text-slate-500">Pertanggungjawaban biaya & bukti kuitansi kegiatan.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <x-icon name="currency-dollar" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="p-5 sm:p-6 space-y-4">
                        @php
                            $totalRiil = $agenda->totalPengeluaranRiil();
                            $countRiil = $agenda->pengeluaranRiil()->count();
                            $latestKuitansi = $agenda->latestKuitansi();
                        @endphp

                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 p-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-emerald-800">Total Pengeluaran Riil</span>
                                <span class="text-xs font-semibold text-emerald-700">{{ $countRiil }} item</span>
                            </div>
                            <div class="mt-1 text-lg font-bold text-emerald-900">
                                {{ $agenda->totalPengeluaranRiilFormatted() }}
                            </div>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                <span class="text-slate-500">Status Kuitansi</span>
                                @if ($latestKuitansi)
                                    <x-status-badge :status="$latestKuitansi->status" />
                                @else
                                    <span class="rounded bg-slate-100 px-2 py-0.5 font-medium text-slate-600">Belum dibuat</span>
                                @endif
                            </div>

                            @if ($latestKuitansi)
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-slate-500">Nomor Kuitansi</span>
                                    <span class="font-mono font-semibold text-slate-800">{{ $latestKuitansi->nomor_kuitansi ?: 'Tanpa Nomor' }}</span>
                                </div>
                                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                    <span class="text-slate-500">Nominal Kuitansi</span>
                                    <span class="font-bold text-slate-800">{{ $latestKuitansi->nominalFormatted() }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="grid gap-2 pt-2">
                            <a href="{{ route('agenda.pengeluaran.index', $agenda) }}" class="siap-btn-primary w-full justify-center">
                                <x-icon name="arrow-right" class="h-4 w-4" />
                                Kelola Pengeluaran & Kuitansi
                            </a>

                            @if ($latestKuitansi)
                                <a href="{{ route('agenda.kuitansi.show', [$agenda, $latestKuitansi]) }}" class="siap-btn-secondary w-full justify-center text-xs">
                                    <x-icon name="eye" class="h-4 w-4" />
                                    Lihat Lembar Kuitansi
                                </a>
                            @else
                                <a href="{{ route('agenda.kuitansi.create', $agenda) }}" class="siap-btn-secondary w-full justify-center text-xs text-indigo-700 border-indigo-200 hover:bg-indigo-50">
                                    <x-icon name="plus" class="h-4 w-4" />
                                    Buat Kuitansi Pembayaran
                                </a>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Pegawai Pelaksana</h2>
                            <p class="mt-1 text-xs text-slate-500">Pemilik agenda kegiatan.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="user" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="flex items-center gap-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-slate-900">{{ $agenda->user->name }}</p>
                                <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $agenda->user->nip }}</p>
                            </div>
                        </div>

                        <dl class="mt-5 space-y-4 border-t border-slate-100 pt-5">
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-xs text-slate-500">Tim pegawai</dt>
                                <dd class="text-right text-xs font-semibold text-slate-800">{{ $agenda->user->tim?->nama ?? 'Belum ditentukan' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-xs text-slate-500">Jabatan</dt>
                                <dd class="max-w-[190px] text-right text-xs font-semibold leading-5 text-slate-800">{{ $agenda->user->jabatan ?? 'Belum diisi' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-xs text-slate-500">Unit kerja</dt>
                                <dd class="max-w-[190px] text-right text-xs font-semibold leading-5 text-slate-800">{{ $agenda->user->unit_kerja ?? 'Belum diisi' }}</dd>
                            </div>
                        </dl>
                    </div>
                </section>

                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Informasi Agenda</h2>
                            <p class="mt-1 text-xs text-slate-500">Jejak pencatatan data agenda.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-500">
                            <x-icon name="clock" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <dl class="space-y-4 p-5 sm:p-6">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Dibuat oleh</dt>
                            <dd class="mt-1.5 text-xs font-semibold text-slate-700">{{ $agenda->createdBy?->name ?? 'Tidak tersedia' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Dibuat pada</dt>
                            <dd class="mt-1.5 text-xs text-slate-600">{{ $agenda->created_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Terakhir diperbarui</dt>
                            <dd class="mt-1.5 text-xs text-slate-600">{{ $agenda->updated_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Jumlah dokumentasi</dt>
                            <dd class="mt-1.5 text-xs font-semibold text-slate-700">{{ $agenda->dokumentasi->count() }} file</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
