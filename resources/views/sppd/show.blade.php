<x-app-layout>
    @php
        $statusBadgeClass = match($status) {
            \App\Enums\ApprovalStatus::Disetujui => 'bg-emerald-400/15 text-emerald-200 ring-1 ring-emerald-300/25',
            \App\Enums\ApprovalStatus::Diajukan => 'bg-blue-400/15 text-blue-200 ring-1 ring-blue-300/25',
            \App\Enums\ApprovalStatus::Diperiksa => 'bg-cyan-400/15 text-cyan-200 ring-1 ring-cyan-300/25',
            \App\Enums\ApprovalStatus::Revisi => 'bg-amber-400/15 text-amber-200 ring-1 ring-amber-300/25',
            \App\Enums\ApprovalStatus::Ditolak => 'bg-rose-400/15 text-rose-200 ring-1 ring-rose-300/25',
            default => 'bg-slate-400/15 text-slate-200 ring-1 ring-slate-300/25',
        };
    @endphp

    <div class="space-y-6">
        {{-- Top Navigation & Action Toolbar --}}
        <x-page-header
            title="Detail SPPD"
            description="Informasi Surat Perintah Perjalanan Dinas, rincian pagu biaya, dan tahapan persetujuan."
            eyebrow="Perjalanan Dinas / SPPD / Detail"
        >
            <x-slot name="actions">
                <a href="{{ route('sppd.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali</span>
                </a>

                {{-- Dropdown Unduh Berkas SPPD --}}
                <div class="relative" x-data="{ openUnduh: false }" x-on:click.outside="openUnduh = false" x-on:keydown.escape.window="openUnduh = false">
                    <button
                        type="button"
                        class="sikat-btn-secondary inline-flex items-center gap-2"
                        x-on:click="openUnduh = !openUnduh"
                        x-bind:aria-expanded="openUnduh.toString()"
                    >
                        <x-icon name="download" class="h-4 w-4 text-brand-600" />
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
                        class="absolute right-0 z-50 mt-2 w-72 origin-top-right overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10"
                    >
                        <div class="px-2.5 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Berkas SPPD Resmi</p>
                        </div>
                        <a
                            href="{{ route('sppd.unduh-word', $sppd) }}"
                            class="flex items-center gap-3 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-blue-50 text-blue-700">
                                <x-icon name="file-text" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-slate-900">Format Word (.docx)</p>
                                <p class="text-[10px] font-normal text-slate-400">Dapat disunting kembali</p>
                            </div>
                        </a>
                        <a
                            href="{{ route('sppd.unduh-pdf', $sppd) }}"
                            class="flex items-center gap-3 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                        >
                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-rose-50 text-rose-700">
                                <x-icon name="file-text" class="h-4 w-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-slate-900">Format PDF (.pdf)</p>
                                <p class="text-[10px] font-normal text-slate-400">Dokumen siap cetak</p>
                            </div>
                        </a>

                        @if ($sppd->kuitansi->isNotEmpty())
                            @php $latestKuitansi = $sppd->kuitansi->last(); @endphp
                            <div class="my-1.5 border-t border-slate-100"></div>
                            <div class="px-2.5 py-1.5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Berkas Kwitansi Resmi</p>
                            </div>
                            <a
                                href="{{ route('sppd.kuitansi.unduh-word', [$sppd, $latestKuitansi]) }}"
                                class="flex items-center gap-3 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                <span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 text-emerald-700">
                                    <x-icon name="file-text" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-slate-900">Kwitansi Word (.docx)</p>
                                    <p class="text-[10px] font-normal text-slate-400">Format resmi BPS (1 hal)</p>
                                </div>
                            </a>
                            <a
                                href="{{ route('sppd.kuitansi.unduh-pdf', [$sppd, $latestKuitansi]) }}"
                                class="flex items-center gap-3 rounded-xl px-2.5 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                <span class="grid h-8 w-8 place-items-center rounded-lg bg-rose-50 text-rose-700">
                                    <x-icon name="file-text" class="h-4 w-4" />
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-slate-900">Kwitansi PDF (.pdf)</p>
                                    <p class="text-[10px] font-normal text-slate-400">Dokumen siap cetak (1 hal)</p>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>

                <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-secondary">
                    <x-icon name="currency-dollar" class="h-4 w-4 text-emerald-600" />
                    <span>Pengeluaran Riil & Kuitansi</span>
                </a>

                @can('update', $sppd)
                    <a href="{{ route('sppd.edit', $sppd) }}" class="sikat-btn-primary">
                        <x-icon name="pencil" class="h-4 w-4" />
                        <span>Ubah SPPD</span>
                    </a>
                @endcan

                @can('delete', $sppd)
                    <x-confirm-delete
                        :action="route('sppd.destroy', $sppd)"
                        title="Hapus SPPD ini?"
                        message="Data SPPD beserta seluruh rincian biayanya akan dihapus secara permanen."
                        label="Hapus"
                    />
                @endcan
            </x-slot>
        </x-page-header>

        <x-form-errors />

        @if (! $sppd->isRentangSesuaiAgenda())
            <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
                <x-icon name="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
                <div>
                    <h3 class="text-sm font-bold text-amber-900">Peringatan Jadwal Perjalanan Dinas</h3>
                    <p class="mt-1 text-xs leading-5 text-amber-800">
                        {{ $sppd->pesanPeringatanRentang() }}
                    </p>
                </div>
            </div>
        @endif

        @if ($sppd->isMelebihiBiayaSppd())
            <div class="flex items-start gap-3 rounded-2xl border border-rose-300 bg-rose-50 p-4 text-rose-900 shadow-sm">
                <x-icon name="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                <div>
                    <h3 class="text-sm font-bold text-rose-950">Peringatan Pengeluaran Melebihi Pagu SPPD</h3>
                    <p class="mt-1 text-xs leading-5 text-rose-800">
                        {{ $sppd->pesanPeringatanPengeluaranMelebihiPagu() }}
                    </p>
                </div>
            </div>
        @endif

        {{-- Hero Banner Eksekutif SPPD SiKAT --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] shadow-xl shadow-slate-950/10">
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-500/25 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative p-6 sm:p-8 lg:p-10">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-blue-100">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                        Surat Perintah Perjalanan Dinas
                    </span>

                    @if ($status === \App\Enums\ApprovalStatus::Diajukan)
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-400/20 px-3 py-1 text-xs font-bold text-amber-200 ring-1 ring-amber-300/40">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-300"></span>
                            </span>
                            <span>Sedang Diajukan</span>
                        </span>
                    @else
                        @if ($status === \App\Enums\ApprovalStatus::Diajukan)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-800 ring-1 ring-inset ring-amber-300">
                                <span class="relative flex h-2 w-2">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span>
                                </span>
                                <span>Sedang Diajukan</span>
                            </span>
                        @else
                            <span class="sikat-badge {{ $statusBadgeClass }}">
                                {{ $status->label() }}
                            </span>
                        @endif
                    @endif
                </div>

                <div class="mt-4 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div class="min-w-0">
                        <h1 class="font-mono text-2xl font-extrabold leading-tight tracking-tight text-white sm:text-3xl">
                            {{ $sppd->nomor_sppd ?: 'SPPD / Belum Ditetapkan' }}
                        </h1>
                        <p class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs text-slate-300">
                            <span class="flex items-center gap-1.5">
                                <x-icon name="user" class="h-3.5 w-3.5 text-brand-300" />
                                <span class="font-semibold text-white">{{ $sppd->user?->name ?? '—' }}</span>
                                <span class="font-mono text-slate-400">({{ $sppd->user?->nip ?? '—' }})</span>
                            </span>
                            <span class="text-slate-600">&middot;</span>
                            <span class="flex items-center gap-1.5">
                                <x-icon name="file-text" class="h-3.5 w-3.5 text-brand-300" />
                                <span>Dasar ST: <span class="font-mono text-slate-200">{{ $sppd->nomor_surat_tugas ?: ($sppd->agenda?->no_surat_tugas ?: '—') }}</span></span>
                            </span>
                            <span class="text-slate-600">&middot;</span>
                            <span>{{ $sppd->tingkat_biaya ?: 'Tingkat Standar' }}</span>
                        </p>
                    </div>

                    {{-- Translucent Glass Card: Rute & Jadwal --}}
                    <div class="flex shrink-0 items-center gap-3.5 rounded-2xl border border-white/10 bg-white/[0.07] px-4 py-3.5 backdrop-blur-md shadow-lg shadow-black/20">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-500/20 text-brand-200 ring-1 ring-white/10">
                            <x-icon name="map-pin" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Rute &amp; Pelaksanaan</p>
                            <p class="mt-0.5 text-xs font-bold text-white">
                                {{ $sppd->kota_asal }} &rarr; {{ $sppd->kota_tujuan }}
                            </p>
                            <p class="mt-0.5 text-[11px] text-slate-300">
                                {{ $sppd->tanggal_berangkat?->translatedFormat('d M Y') }} s.d. {{ $sppd->tanggal_kembali?->translatedFormat('d M Y') }}
                                <span class="ml-1 rounded bg-white/10 px-1.5 py-0.5 font-semibold text-white">{{ $sppd->durasiHari() }} hari</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Konten Utama 2 Kolom --}}
        <div class="grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
            <div class="min-w-0 space-y-6">
                {{-- Kartu Data Utama Penugasan SPPD --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                                <x-icon name="clipboard-list" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="sikat-section-title">Pelaksanaan &amp; Dasar Penugasan</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Rincian identitas pelaksana, pejabat pemberi tugas, dan sarana transportasi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        {{-- Identitas Pegawai Pelaksana & Pejabat Pemberi Tugas --}}
                        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">
                            {{-- Pegawai Pelaksana --}}
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pegawai Pelaksana</p>
                                <div class="mt-3 flex items-start gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-600 text-sm font-bold text-white shadow-sm shadow-brand-600/20">
                                        {{ $sppd->user?->initials() ?? '?' }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">{{ $sppd->user?->name ?? '—' }}</p>
                                        <p class="mt-0.5 font-mono text-xs text-slate-500">NIP: {{ $sppd->user?->nip ?? '—' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-600">{{ $sppd->user?->jabatan ?: 'Staf BPS Kabupaten Cirebon' }} &bull; {{ $sppd->user?->tim?->nama ?: 'Tim Kerja' }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Pejabat Pemberi Tugas --}}
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/50 p-4">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pejabat Pemberi Tugas</p>
                                <div class="mt-3 flex items-start gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-800 text-sm font-bold text-white shadow-sm">
                                        <x-icon name="user-check" class="h-5 w-5 text-slate-200" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-900">{{ $sppd->pejabatPemberiTugas?->name ?? 'Kepala BPS Kabupaten Cirebon' }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $sppd->pejabatPemberiTugas?->jabatan ?? 'Kepala Kantor BPS' }}</p>
                                        <span class="mt-1 inline-flex items-center gap-1 rounded bg-slate-200/60 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                            Otoritas Penandatangan
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Sarana Transportasi & Spesifikasi Perjalanan --}}
                        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Rute Lengkap</p>
                                <div class="mt-2 flex items-center gap-2 text-sm font-bold text-slate-800">
                                    <span class="text-slate-700">{{ $sppd->kota_asal }}</span>
                                    <x-icon name="arrow-right" class="h-4 w-4 shrink-0 text-brand-600" />
                                    <span class="text-brand-900">{{ $sppd->kota_tujuan }}</span>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu &amp; Durasi</p>
                                <div class="mt-2 flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <x-icon name="calendar" class="h-4 w-4 shrink-0 text-slate-400" />
                                    <span>{{ $sppd->tanggal_berangkat?->translatedFormat('d F Y') }} s.d. {{ $sppd->tanggal_kembali?->translatedFormat('d F Y') }}</span>
                                    <span class="inline-flex items-center rounded-md bg-brand-50 px-2 py-0.5 text-[11px] font-bold text-brand-700">
                                        {{ $sppd->durasiHari() }} hari
                                    </span>
                                </div>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alat Angkut</p>
                                <p class="mt-1.5 text-sm font-medium text-slate-700">{{ $sppd->alat_angkut ?: 'Kendaraan Dinas / Angkutan Umum' }}</p>
                            </div>

                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tingkat Biaya</p>
                                <p class="mt-1.5 text-sm font-medium text-slate-700">{{ $sppd->tingkat_biaya ?: 'Tingkat Standar' }}</p>
                            </div>
                        </div>

                        {{-- Maksud Perjalanan Dinas --}}
                        <div class="p-5 sm:p-6">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Maksud Perjalanan Dinas</p>
                            <div class="mt-2.5 rounded-2xl border-l-4 border-l-brand-600 border-y border-r border-slate-200/80 bg-slate-50/70 p-4 text-xs leading-relaxed text-slate-800">
                                {{ $sppd->maksud_perjalanan }}
                            </div>
                        </div>

                        {{-- Agenda Terkait --}}
                        <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6 bg-slate-50/40">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Agenda Kegiatan Terkait</p>
                                <div class="mt-1 flex items-center gap-2">
                                    @if ($sppd->agenda?->kegiatan?->warna)
                                        <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $sppd->agenda->kegiatan->warna }}"></span>
                                    @endif
                                    <p class="text-sm font-bold text-slate-900">
                                        {{ $sppd->agenda?->kegiatan?->nama ?: 'Agenda #'.$sppd->agenda_id }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('agenda.show', $sppd->agenda_id) }}" class="sikat-btn-secondary text-xs shrink-0">
                                <span>Buka Detail Agenda</span>
                                <x-icon name="arrow-right" class="h-3.5 w-3.5 text-brand-600" />
                            </a>
                        </div>
                    </div>
                </section>

                {{-- Kartu Rincian Anggaran & Biaya --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Rincian Anggaran &amp; Pagu Biaya</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Kalkulasi biaya otomatis berdasarkan volume dan tarif satuan.</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1 text-sm font-extrabold text-emerald-800 ring-1 ring-inset ring-emerald-600/20">
                            <x-icon name="currency-dollar" class="h-4 w-4 text-emerald-600" />
                            {{ $sppd->totalBiayaFormatted() }}
                        </span>
                    </div>

                    @if ($sppd->biaya->isEmpty())
                        <div class="p-8 text-center">
                            <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                <x-icon name="currency-dollar" class="h-6 w-6" />
                            </div>
                            <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada rincian biaya</p>
                            <p class="mt-1 text-xs text-slate-500">Tambahkan rincian komponen biaya perjalanan dinas.</p>
                            @can('update', $sppd)
                                <a href="{{ route('sppd.edit', $sppd) }}" class="sikat-btn-primary mt-4 text-xs">
                                    <x-icon name="plus" class="h-3.5 w-3.5" />
                                    <span>Tambah Rincian Biaya</span>
                                </a>
                            @endcan
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="border-b border-slate-200/80 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th scope="col" class="w-12 px-4 py-3.5 text-center">No</th>
                                        <th scope="col" class="min-w-[180px] px-4 py-3.5">Jenis Biaya</th>
                                        <th scope="col" class="px-4 py-3.5 text-center">Volume</th>
                                        <th scope="col" class="px-4 py-3.5">Satuan</th>
                                        <th scope="col" class="px-4 py-3.5 text-right">Tarif Satuan</th>
                                        <th scope="col" class="px-4 py-3.5 text-right">Jumlah</th>
                                        <th scope="col" class="min-w-[160px] px-4 py-3.5">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white">
                                    @foreach ($sppd->biaya as $index => $item)
                                        <tr class="transition-colors hover:bg-slate-50/60">
                                            <td class="w-12 px-4 py-3.5 text-center font-mono text-xs text-slate-400">{{ $index + 1 }}</td>
                                            <td class="px-4 py-3.5 text-xs font-semibold text-slate-900">{{ $item->jenis_biaya }}</td>
                                            <td class="px-4 py-3.5 text-center text-xs font-semibold text-slate-700">{{ (float) $item->volume }}</td>
                                            <td class="px-4 py-3.5 text-xs text-slate-500">{{ $item->satuan ?: '—' }}</td>
                                            <td class="px-4 py-3.5 text-right font-mono text-xs text-slate-700">{{ $item->tarifFormatted() }}</td>
                                            <td class="px-4 py-3.5 text-right font-mono text-xs font-bold text-emerald-700">{{ $item->jumlahFormatted() }}</td>
                                            <td class="px-4 py-3.5 text-xs text-slate-500">{{ $item->keterangan ?: '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="border-t-2 border-slate-200 bg-slate-50/80 font-bold">
                                    <tr>
                                        <td colspan="5" class="px-4 py-3.5 text-right text-xs uppercase tracking-wider text-slate-600">Total Biaya Perjalanan Dinas</td>
                                        <td class="px-4 py-3.5 text-right font-mono text-sm font-extrabold text-emerald-800">{{ $sppd->totalBiayaFormatted() }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endif
                </section>

                {{-- Pertanggungjawaban & Realisasi Pengeluaran Riil --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Pertanggungjawaban &amp; Realisasi Pengeluaran</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Pencatatan nota riil, rekonsiliasi pagu, dan kuitansi pembayaran.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('sppd.pengeluaran.unduh-word', $sppd) }}" class="sikat-btn-secondary text-xs">
                                <x-icon name="download" class="h-3.5 w-3.5" />
                                <span>Word Pengeluaran</span>
                            </a>
                            <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-primary text-xs">
                                <span>Kelola Pengeluaran Riil</span>
                            </a>
                        </div>
                    </div>
                    <div class="grid gap-4 p-5 sm:grid-cols-3 sm:p-6">
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Realisasi Riil</span>
                            <p class="mt-1.5 text-lg font-extrabold text-slate-900">{{ $sppd->totalPengeluaranRiilFormatted() }}</p>
                            <span class="mt-0.5 block text-[11px] text-slate-400">{{ $sppd->pengeluaranRiil()->count() }} item bukti dicatat</span>
                        </div>
                        <div class="rounded-2xl border border-emerald-200/80 bg-emerald-50/50 p-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Telah Diverifikasi</span>
                            <p class="mt-1.5 text-lg font-extrabold text-emerald-800">{{ $sppd->totalPengeluaranDiverifikasiFormatted() }}</p>
                            <span class="mt-0.5 block text-[11px] text-emerald-600">Disetujui verifikator</span>
                        </div>
                        <div class="rounded-2xl border {{ $sppd->isMelebihiBiayaSppd() ? 'border-rose-300 bg-rose-50/70' : 'border-slate-200/80 bg-slate-50/70' }} p-4">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Pagu / Selisih</span>
                            <p class="mt-1.5 text-lg font-extrabold {{ $sppd->isMelebihiBiayaSppd() ? 'text-rose-700' : 'text-slate-900' }}">
                                {{ $sppd->selisihPengeluaranFormatted() }}
                            </p>
                            <span class="mt-0.5 block text-[11px] {{ $sppd->isMelebihiBiayaSppd() ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">
                                {{ $sppd->isMelebihiBiayaSppd() ? 'Melebihi pagu SPPD' : 'Dalam batas pagu' }}
                            </span>
                        </div>
                    </div>
                </section>

                {{-- Tanda Tangan Digital --}}
                <x-digital-signature-card :document="$sppd" type="sppd" />

                {{-- Riwayat Persetujuan --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Riwayat Persetujuan</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Jejak verifikasi dan persetujuan bertahap SPPD.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6">
                        <x-approval-timeline :riwayat="$riwayat" />
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Tindakan Workflow & Info Dokumen --}}
            <aside class="min-w-0 space-y-6">
                {{-- Status & Tindakan Workflow --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                                <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="min-w-0">
                                <h2 class="sikat-section-title">Tindakan Dokumen</h2>
                                <p class="mt-0.5 text-xs text-slate-500">Verifikasi &amp; persetujuan SPPD.</p>
                            </div>
                        </div>
                        @if ($status === \App\Enums\ApprovalStatus::Diajukan)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-bold text-amber-800 ring-1 ring-inset ring-amber-300">
                                <span class="relative flex h-2 w-2">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
                                    <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span>
                                </span>
                                <span>Sedang Diajukan</span>
                            </span>
                        @else
                            <span class="sikat-badge {{ $statusBadgeClass }}">
                                {{ $status->label() }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-4 p-5 sm:p-6">
                        @if ($langkah)
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-3.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tahap Saat Ini</span>
                                    <span class="inline-flex items-center rounded-md bg-brand-50 px-2 py-0.5 text-[10px] font-semibold text-brand-700 ring-1 ring-inset ring-brand-600/15">
                                        {{ $langkah->role_penyetuju->label() }}
                                    </span>
                                </div>
                                <p class="mt-1.5 text-xs font-bold text-slate-800">
                                    {{ $langkah->nama_tahap }}
                                </p>
                            </div>
                        @endif

                        {{-- Pengajuan Ulang Dokumen: hanya jika status Revisi/Ditolak dan user berhak submit --}}
                        @if (in_array($status, [\App\Enums\ApprovalStatus::Revisi, \App\Enums\ApprovalStatus::Ditolak], true) && auth()->user()->can('submit', $sppd))
                            <x-approval-confirm-modal
                                id="modal-ajukan-sppd"
                                :action="route('sppd.ajukan', $sppd)"
                                title="Ajukan SPPD"
                                message="Dokumen SPPD akan diajukan ke tahap verifikasi. Pastikan rincian biaya telah sesuai."
                                trigger-label="Ajukan SPPD untuk Verifikasi"
                                trigger-class="sikat-btn-primary text-xs py-2.5"
                                confirm-label="Ya, Ajukan SPPD"
                                confirm-class="sikat-btn-primary"
                                icon="arrow-right"
                                :require-note="false"
                                note-label="Catatan Pengajuan"
                                note-placeholder="Catatan pengajuan SPPD (opsional)..."
                            />
                        @endif

                        {{-- Tindakan Verifikasi / Persetujuan --}}
                        @if ($dapatBertindak)
                            <div class="space-y-2.5">
                                @if (auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                                    <x-approval-confirm-modal
                                        id="modal-setujui-sppd"
                                        :action="route('panel.persetujuan.setujui', ['sppd', $sppd->id])"
                                        title="Setujui SPPD"
                                        message="Apakah Anda yakin ingin langsung menyetujui dokumen SPPD ini?"
                                        trigger-label="Setujui SPPD"
                                        trigger-class="sikat-btn-success text-xs py-2.5 shadow-sm"
                                        confirm-label="Ya, Setujui Dokumen"
                                        confirm-class="sikat-btn-success"
                                        icon="check"
                                        :require-note="false"
                                        note-label="Catatan Persetujuan"
                                        note-placeholder="Catatan persetujuan (opsional)..."
                                    />
                                @elseif ($status === \App\Enums\ApprovalStatus::Diajukan && $langkah?->role_penyetuju === \App\Enums\Role::Admin)
                                    <x-approval-confirm-modal
                                        id="modal-verifikasi-sppd"
                                        :action="route('panel.persetujuan.verifikasi', ['sppd', $sppd->id])"
                                        title="Verifikasi SPPD"
                                        message="Pastikan kelengkapan dokumen dan rincian biaya sudah diperiksa dengan teliti."
                                        trigger-label="Verifikasi Kelengkapan"
                                        trigger-class="sikat-btn-primary text-xs py-2.5 shadow-sm"
                                        confirm-label="Simpan Hasil Verifikasi"
                                        confirm-class="sikat-btn-primary"
                                        icon="check"
                                        :require-note="false"
                                        note-label="Catatan Verifikasi"
                                        note-placeholder="Catatan hasil verifikasi..."
                                    />
                                @else
                                    <x-approval-confirm-modal
                                        id="modal-setujui-sppd"
                                        :action="route('panel.persetujuan.setujui', ['sppd', $sppd->id])"
                                        title="Setujui SPPD"
                                        message="Apakah Anda yakin ingin menyetujui dokumen SPPD ini?"
                                        trigger-label="Setujui SPPD"
                                        trigger-class="sikat-btn-success text-xs py-2.5 shadow-sm"
                                        confirm-label="Ya, Setujui Dokumen"
                                        confirm-class="sikat-btn-success"
                                        icon="check"
                                        :require-note="false"
                                        note-label="Catatan Persetujuan"
                                        note-placeholder="Catatan persetujuan (opsional)..."
                                    />
                                @endif

                                {{-- Tombol Sekunder: Minta Revisi & Tolak --}}
                                <div class="grid grid-cols-2 gap-2.5">
                                    <x-approval-confirm-modal
                                        id="modal-revisi-sppd"
                                        :action="route('panel.persetujuan.revisi', ['sppd', $sppd->id])"
                                        title="Kembalikan untuk Revisi"
                                        message="SPPD akan dikembalikan kepada pegawai pelaksana untuk diperbaiki."
                                        trigger-label="Minta Revisi"
                                        trigger-class="sikat-btn-secondary text-xs py-2 px-3 whitespace-nowrap"
                                        confirm-label="Kembalikan untuk Revisi"
                                        confirm-class="sikat-btn-secondary"
                                        icon="refresh-cw"
                                        :require-note="true"
                                        note-label="Catatan Revisi"
                                        note-placeholder="Jelaskan bagian rincian biaya atau dokumen yang wajib direvisi..."
                                    />

                                    <x-approval-confirm-modal
                                        id="modal-tolak-sppd"
                                        :action="route('panel.persetujuan.tolak', ['sppd', $sppd->id])"
                                        title="Tolak SPPD"
                                        message="Dokumen SPPD ini akan ditolak dan tidak dapat diproses lebih lanjut."
                                        trigger-label="Tolak SPPD"
                                        trigger-class="sikat-btn-danger text-xs py-2 px-3 whitespace-nowrap"
                                        confirm-label="Ya, Tolak SPPD"
                                        confirm-class="sikat-btn-danger-solid"
                                        icon="close"
                                        :require-note="true"
                                        note-label="Alasan Penolakan"
                                        note-placeholder="Wajib jelaskan alasan penolakan dokumen SPPD..."
                                    />
                                </div>
                            </div>
                        @endif

                        @if (! $dapatBertindak && ! (in_array($status, [\App\Enums\ApprovalStatus::Revisi, \App\Enums\ApprovalStatus::Ditolak], true) && auth()->user()->can('submit', $sppd)))
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 text-xs leading-relaxed text-slate-600">
                                @if ($status === \App\Enums\ApprovalStatus::Disetujui)
                                    <div class="flex items-start gap-2.5">
                                        <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-100 text-emerald-600">
                                            <x-icon name="check" class="h-3 w-3" />
                                        </span>
                                        <div>
                                            <p class="font-bold text-emerald-800">Dokumen Telah Disetujui</p>
                                            <p class="mt-0.5 text-slate-500">Seluruh tahapan persetujuan SPPD telah selesai.</p>
                                        </div>
                                    </div>
                                @elseif ($status === \App\Enums\ApprovalStatus::Diajukan)
                                    <p><span class="font-semibold text-slate-800">Menunggu Verifikasi.</span> Dokumen sedang diperiksa oleh Administrator.</p>
                                @elseif ($status === \App\Enums\ApprovalStatus::Diperiksa)
                                    <p><span class="font-semibold text-slate-800">Menunggu Persetujuan.</span> Dokumen telah diverifikasi dan menunggu persetujuan pejabat berwenang.</p>
                                @else
                                    <p>Tidak ada tindakan yang diperlukan saat ini. Status dokumen: <span class="font-semibold text-slate-800">{{ $status->label() }}</span>.</p>
                                @endif
                            </div>
                        @endif
                    </div>
                </section>

                {{-- Informasi Dokumen --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Informasi Dokumen</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Jejak administrasi pembuatan SPPD.</p>
                        </div>
                    </div>
                    <dl class="space-y-3.5 p-5 text-xs sm:p-6">
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-400">Dibuat oleh</dt>
                            <dd class="font-semibold text-slate-800">{{ $sppd->createdBy?->name ?? '—' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-slate-400">Tanggal dibuat</dt>
                            <dd class="font-medium text-slate-700">{{ $sppd->created_at?->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                        @if ($sppd->submitted_at)
                            <div class="flex items-center justify-between">
                                <dt class="text-slate-400">Tanggal diajukan</dt>
                                <dd class="font-medium text-slate-700">{{ $sppd->submitted_at->translatedFormat('d M Y, H:i') }}</dd>
                            </div>
                        @endif
                        @if ($sppd->approved_at)
                            <div class="flex items-center justify-between">
                                <dt class="text-slate-400">Tanggal disetujui</dt>
                                <dd class="font-bold text-emerald-700">{{ $sppd->approved_at->translatedFormat('d M Y, H:i') }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
