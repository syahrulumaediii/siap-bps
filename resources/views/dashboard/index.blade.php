<x-app-layout>
    <div class="space-y-6">
        {{-- Header Utama Hero Ruang Kerja Pegawai --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] shadow-xl shadow-slate-950/10">
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full bg-brand-500/30 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col gap-6 p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between lg:p-10">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-blue-100">
                        <span class="h-1.5 w-1.5 rounded-full {{ $isKepalaTim ? 'bg-amber-400' : 'bg-emerald-400' }}"></span>
                        {{ $isKepalaTim ? 'Ruang Kerja Kepala Tim' : 'Ruang Kerja Pegawai' }} &middot; SiKAT
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold tracking-[-0.03em] text-white sm:text-3xl">
                        Selamat {{ $greeting }}, {{ $user->name }}.
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        @if ($isKepalaTim)
                            Kelola jadwal tim kerja Anda, tinjau permohonan cuti anggota tim yang membutuhkan persetujuan (ACC), serta pantau agenda kegiatan dan perjalanan dinas.
                        @else
                            Catat agenda kegiatan dan perjalanan dinas Anda, lengkapi laporan pelaksanaan, serta pantau jadwal cuti Anda.
                        @endif
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="identification" class="h-3.5 w-3.5 text-slate-400" />
                            NIP {{ $user->nip }}
                        </span>
                        @if ($isKepalaTim)
                            @foreach ($timDipimpin as $tim)
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-amber-400/30 bg-amber-400/15 px-2.5 py-1.5 text-[11px] font-bold text-amber-200">
                                    <x-icon name="shield-check" class="h-3.5 w-3.5 text-amber-300" />
                                    Kepala {{ $tim->nama }}
                                </span>
                            @endforeach
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                                <x-icon name="user" class="h-3.5 w-3.5 text-slate-400" />
                                {{ $user->role->label() }}
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="building" class="h-3.5 w-3.5 text-slate-400" />
                            {{ $user->unit_kerja ?? 'Unit kerja belum diisi' }}
                        </span>
                    </div>
                </div>

                @if ($isKepalaTim)
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <a href="{{ route('persetujuan-cuti.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-amber-500/30 transition hover:bg-amber-600">
                            <x-icon name="clipboard-check" class="h-4 w-4" />
                            Persetujuan Cuti
                            @if ($ajuanCutiPendingCount > 0)
                                <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-extrabold text-amber-800">
                                    {{ $ajuanCutiPendingCount }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ route('tim-saya.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20">
                            <x-icon name="users" class="h-4 w-4 text-blue-200" />
                            Tim Saya
                        </a>
                    </div>
                @endif

            </div>
        </section>

        {{-- Panel Kepala Tim: Persetujuan Cuti & Ringkasan Tim --}}
        @if ($isKepalaTim)
            <div class="space-y-4">
                <div class="grid gap-4 sm:grid-cols-3">
                    <a href="{{ route('persetujuan-cuti.index') }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-amber-300 hover:shadow-lg bg-gradient-to-br from-white to-amber-50/50">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-amber-700 ring-1 ring-amber-200">
                                <x-icon name="clipboard-check" class="h-5 w-5" />
                            </span>
                            @if ($ajuanCutiPendingCount > 0)
                                <span class="rounded-full bg-amber-500 px-2 py-0.5 text-[10px] font-extrabold uppercase text-white animate-pulse">
                                    Perlu ACC
                                </span>
                            @else
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700 border border-emerald-200">
                                    Bersih
                                </span>
                            @endif
                        </div>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.12em] text-amber-800">Cuti Menunggu ACC</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $ajuanCutiPendingCount }}</p>
                        <p class="mt-1.5 text-[11px] text-slate-500">Ajuan cuti anggota tim yang membutuhkan persetujuan.</p>
                    </a>

                    <a href="{{ route('tim-saya.index') }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-lg bg-gradient-to-br from-white to-indigo-50/50">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200">
                                <x-icon name="users" class="h-5 w-5" />
                            </span>
                            <x-icon name="arrow-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-indigo-500" />
                        </div>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.12em] text-indigo-800">Total Anggota Tim</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $anggotaTimCount }}</p>
                        <p class="mt-1.5 text-[11px] text-slate-500">Pegawai yang ditempatkan pada tim yang Anda pimpin.</p>
                    </a>

                    <div class="sikat-card p-5 bg-gradient-to-br from-white to-blue-50/50">
                        <div class="flex items-start justify-between gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-blue-100 text-blue-700 ring-1 ring-blue-200">
                                <x-icon name="activity" class="h-5 w-5" />
                            </span>
                        </div>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.12em] text-blue-800">Agenda Tim Hari Ini</p>
                        <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $agendaTimHariIni->count() }}</p>
                        <p class="mt-1.5 text-[11px] text-slate-500">Anggota tim yang tercatat memiliki jadwal hari ini.</p>
                    </div>
                </div>

                {{-- Tabel Cepat ACC Cuti jika ada pengajuan pending --}}
                @if ($ajuanCutiPending->isNotEmpty())
                    <section class="sikat-card overflow-hidden border-amber-200/90 bg-amber-50/20 shadow-sm">
                        <div class="flex items-center justify-between border-b border-amber-100 bg-amber-50/60 px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid h-8 w-8 place-items-center rounded-xl bg-amber-500 text-white shadow-sm">
                                    <x-icon name="clipboard-check" class="h-4 w-4" />
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Ajuan Cuti Anggota Tim Memerlukan Persetujuan (ACC)</h3>
                                    <p class="text-[11px] text-slate-500">Tinjau dan proses permohonan cuti anggota tim Anda.</p>
                                </div>
                            </div>
                            <a href="{{ route('persetujuan-cuti.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-900">
                                Lihat Semua &rarr;
                            </a>
                        </div>

                        <div class="divide-y divide-slate-100 bg-white">
                            @foreach ($ajuanCutiPending as $c)
                                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between transition hover:bg-slate-50/80">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold text-white">
                                            {{ $c->user?->initials() ?? '—' }}
                                        </span>
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $c->user?->name }}</p>
                                            <p class="text-[11px] text-slate-500">
                                                <span class="font-semibold text-slate-700">{{ $c->jenis_cuti }}</span> &bull; {{ $c->tanggalLabel() }} ({{ $c->durasiHari() }} hari)
                                            </p>
                                            @if ($c->keterangan)
                                                <p class="text-[11px] italic text-slate-400 mt-0.5">"{{ $c->keterangan }}"</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <form method="POST" action="{{ route('persetujuan-cuti.setujui', $c) }}" onsubmit="return confirm('Setujui (ACC) pengajuan cuti atas nama {{ addslashes($c->user?->name ?? 'pegawai') }}?')">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm hover:bg-emerald-700">
                                                <x-icon name="check" class="h-3.5 w-3.5" />
                                                Setujui (ACC)
                                            </button>
                                        </form>
                                        <a href="{{ route('persetujuan-cuti.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            Tinjau Detail
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
        @endif

        {{-- Pemberitahuan Pengingat Agenda H-1 & Hari-H untuk Pegawai --}}
        @if (($agendaHariIni ?? collect())->isNotEmpty() || ($agendaBesok ?? collect())->isNotEmpty())
            <section class="rounded-3xl border border-amber-200/90 bg-gradient-to-r from-amber-50/90 via-white to-blue-50/60 p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-amber-500 text-white shadow-sm shadow-amber-500/30">
                            <x-icon name="bell" class="h-5 w-5" />
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                    Pengingat Jadwal Anda
                                </span>
                                <h2 class="text-sm font-extrabold text-slate-900 sm:text-base">
                                    Pemberitahuan Agenda Hari Ini (Hari-H) &amp; Besok (H-1)
                                </h2>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-600">
                                Pastikan persiapan Surat Tugas/SPPD, pelaksanaan kegiatan, dan dokumentasi lapangan Anda berjalan lancar.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach (($agendaHariIni ?? collect()) as $itemHariIni)
                        <div class="flex items-start justify-between gap-3 rounded-2xl border border-rose-200 bg-white p-4 shadow-xs">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 rounded-md bg-rose-600 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                        HARI INI (HARI-H)
                                    </span>
                                    @if ($itemHariIni->no_surat_tugas)
                                        <span class="font-mono text-[11px] font-semibold text-slate-500">
                                            {{ $itemHariIni->no_surat_tugas }}
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate text-sm font-bold text-slate-900">
                                    {{ $itemHariIni->kegiatan?->nama ?? 'Agenda Kegiatan' }}
                                </p>
                                <p class="text-xs text-slate-600">
                                    Tujuan: <span class="font-semibold text-slate-800">{{ $itemHariIni->tujuanLabel() }}</span>
                                    &bull; {{ $itemHariIni->tanggalLabel() }}
                                </p>
                            </div>
                            <a href="{{ route('agenda.show', $itemHariIni) }}" class="sikat-btn-primary text-xs py-1.5 px-3 shrink-0">
                                Detail
                            </a>
                        </div>
                    @endforeach

                    @foreach (($agendaBesok ?? collect()) as $itemBesok)
                        <div class="flex items-start justify-between gap-3 rounded-2xl border border-amber-200 bg-white p-4 shadow-xs">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center gap-1 rounded-md bg-amber-500 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white">
                                        BESOK (H-1)
                                    </span>
                                    @if ($itemBesok->no_surat_tugas)
                                        <span class="font-mono text-[11px] font-semibold text-slate-500">
                                            {{ $itemBesok->no_surat_tugas }}
                                        </span>
                                    @endif
                                </div>
                                <p class="truncate text-sm font-bold text-slate-900">
                                    {{ $itemBesok->kegiatan?->nama ?? 'Agenda Kegiatan' }}
                                </p>
                                <p class="text-xs text-slate-600">
                                    Tujuan: <span class="font-semibold text-slate-800">{{ $itemBesok->tujuanLabel() }}</span>
                                    &bull; {{ $itemBesok->tanggalLabel() }}
                                </p>
                            </div>
                            <a href="{{ route('agenda.show', $itemBesok) }}" class="sikat-btn-secondary text-xs py-1.5 px-3 shrink-0">
                                Detail
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('agenda.index') }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                        <x-icon name="calendar-days" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </div>
                <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Agenda Bulan Ini</p>
                <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $agendaBulanIniCount }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Total agenda pada bulan berjalan.</p>
            </a>

            <a href="{{ route('agenda.index') }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </div>
                <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Hari Kegiatan Bulan Ini</p>
                <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $hariKegiatanBulanIniCount }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Jumlah hari yang terpakai untuk kegiatan.</p>
            </a>

            <a href="{{ route('cuti-saya.index') }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-violet-50 text-violet-600 ring-1 ring-violet-100">
                        <x-icon name="calendar-off" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </div>
                <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Hari Cuti Tahun Ini</p>
                <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $hariCutiTahunIniCount }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Total hari cuti pada tahun berjalan.</p>
            </a>

            <a href="{{ route('agenda.index', ['status_laporan' => 'belum']) }}" class="sikat-card group p-5 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                <div class="flex items-start justify-between gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                        <x-icon name="file-text" class="h-5 w-5" />
                    </span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </div>
                <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Agenda Belum Laporan</p>
                <p class="mt-1 text-3xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $agendaTanpaLaporanCount }}</p>
                <p class="mt-1.5 text-[11px] text-slate-500">Agenda yang perlu dilengkapi laporannya.</p>
            </a>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Agenda terdekat</h2>
                        <p class="mt-1 text-xs text-slate-500">Maksimal 5 agenda Anda yang sedang atau akan berlangsung.</p>
                    </div>
                    <a href="{{ route('agenda.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($agendaTerdekat->isEmpty())
                    <x-empty-state
                        title="Belum ada agenda kegiatan"
                        description="Belum ada agenda kegiatan. Tambahkan agenda untuk mencatat jadwal kegiatan atau perjalanan dinas Anda."
                        icon="clipboard-list"
                    >
                        <a href="{{ route('agenda.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Agenda
                        </a>
                    </x-empty-state>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($agendaTerdekat as $item)
                            <li class="flex items-start gap-3 px-5 py-4">
                                <div class="grid w-12 shrink-0 place-items-center rounded-xl bg-brand-50 py-2 text-brand-700 ring-1 ring-brand-100">
                                    <span class="text-lg font-extrabold leading-none">{{ $item->tanggal_mulai->translatedFormat('d') }}</span>
                                    <span class="mt-1 text-[9px] font-bold uppercase tracking-wide">{{ $item->tanggal_mulai->translatedFormat('M') }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('agenda.show', $item) }}" class="truncate text-sm font-semibold text-slate-800 hover:text-brand-700">{{ $item->kegiatan->nama }}</a>
                                        <span @class([
                                            'sikat-badge',
                                            'bg-emerald-50 text-emerald-700' => $item->sudahAdaLaporan(),
                                            'bg-amber-50 text-amber-700' => ! $item->sudahAdaLaporan(),
                                        ])>{{ $item->sudahAdaLaporan() ? 'Sudah Diisi' : 'Belum Diisi' }}</span>
                                    </div>
                                    <p class="mt-1 text-[11px] text-slate-500">{{ $item->tanggalLabel() }} &middot; {{ $item->durasiHari() }} hari</p>
                                    <p class="mt-0.5 flex items-center gap-1 text-[11px] text-slate-400">
                                        <x-icon name="map-pin" class="h-3 w-3 shrink-0" />
                                        {{ $item->tujuanLabel() }}
                                    </p>
                                </div>
                                <a href="{{ route('agenda.show', $item) }}" class="mt-1 grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600" title="Lihat detail agenda">
                                    <x-icon name="chevron-right" class="h-4 w-4" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <div class="space-y-6">
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Akses cepat</h2>
                            <p class="mt-1 text-xs text-slate-500">Menu yang sering Anda gunakan.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="sparkles" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="space-y-2 p-5">
                        <a href="{{ route('agenda.create') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon name="plus" class="h-4 w-4" /></span>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Tambah agenda</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Catat kegiatan atau perjalanan dinas.</p>
                            </div>
                        </a>
                        <a href="{{ route('cuti-saya.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600"><x-icon name="calendar-off" class="h-4 w-4" /></span>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Lihat cuti saya</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Data cuti yang dicatat administrator.</p>
                            </div>
                        </a>
                        <a href="{{ route('profile.edit') }}#kata-sandi" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-600"><x-icon name="key" class="h-4 w-4" /></span>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Ganti kata sandi</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Jaga keamanan akun SiKAT Anda.</p>
                            </div>
                        </a>
                        <a href="{{ route('kalender.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="calendar-days" class="h-4 w-4" /></span>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Buka Kalender Saya</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Lihat agenda dan cuti dalam kalender.</p>
                            </div>
                        </a>
                        <a href="{{ route('agenda.index') }}" class="flex items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-brand-200 hover:bg-brand-50/50">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-600"><x-icon name="clipboard-list" class="h-4 w-4" /></span>
                            <div>
                                <p class="text-xs font-semibold text-slate-800">Lihat Semua Agenda</p>
                                <p class="mt-0.5 text-[11px] text-slate-500">Buka daftar lengkap agenda Anda.</p>
                            </div>
                        </a>
                    </div>
                </section>

                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Cuti terdekat</h2>
                            <p class="mt-1 text-xs text-slate-500">Maksimal 3 cuti Anda yang sedang atau akan berlangsung.</p>
                        </div>
                        <a href="{{ route('cuti-saya.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                    </div>

                    @if ($cutiTerdekat->isEmpty())
                        <div class="px-5 py-8 text-center">
                            <span class="mx-auto grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-400">
                                <x-icon name="calendar-off" class="h-5 w-5" />
                            </span>
                            <p class="mt-3 text-xs font-semibold text-slate-700">Belum ada cuti terdekat</p>
                            <p class="mt-1 text-[11px] text-slate-500">Data cuti yang dicatat administrator akan tampil di sini.</p>
                        </div>
                    @else
                        <ul class="divide-y divide-slate-100">
                            @foreach ($cutiTerdekat as $cuti)
                                <li class="flex items-start gap-3 px-5 py-3.5">
                                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-violet-50 text-violet-600">
                                        <x-icon name="calendar-off" class="h-4 w-4" />
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-xs font-semibold text-slate-800">{{ $cuti->jenis_cuti }}</p>
                                        <p class="mt-0.5 text-[11px] text-slate-500">{{ $cuti->tanggalLabel() }}</p>
                                    </div>
                                    <span class="sikat-badge shrink-0 bg-slate-100 text-slate-600">{{ $cuti->durasiHari() }} hari</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Profil singkat</h2>
                            <p class="mt-1 text-xs text-slate-500">Data kepegawaian Anda.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-500">
                            <x-icon name="identification" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <dl class="space-y-3 p-5 text-xs">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Jabatan</dt>
                            <dd class="max-w-[180px] text-right font-medium text-slate-700">{{ $user->jabatan ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Golongan</dt>
                            <dd class="text-right font-medium text-slate-700">{{ $user->golongan ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-500">Unit kerja</dt>
                            <dd class="max-w-[180px] text-right font-medium text-slate-700">{{ $user->unit_kerja ?? 'Belum diisi' }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4 sm:px-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                <x-icon name="calendar-days" class="h-4 w-4" />
            </span>
            <div>
                <p class="text-sm font-semibold text-brand-950">Kalender interaktif sudah aktif</p>
                <p class="mt-1 text-xs leading-5 text-brand-800/80">
                    Agenda dan cuti kini tersedia dalam tampilan kalender bulanan. Buka menu Kalender Saya untuk melihat jadwal Anda.
                </p>
            </div>
            <a href="{{ route('kalender.index') }}" class="sikat-btn-secondary ml-auto hidden shrink-0 sm:inline-flex">
                Buka Kalender
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>
</x-app-layout>
