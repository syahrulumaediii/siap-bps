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
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Ruang Kerja Pegawai &middot; SiKAT
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold tracking-[-0.03em] text-white sm:text-3xl">
                        Selamat {{ $greeting }}, {{ $user->name }}.
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Catat agenda kegiatan dan perjalanan dinas Anda, lengkapi laporan pelaksanaan, serta pantau jadwal cuti Anda.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="identification" class="h-3.5 w-3.5 text-slate-400" />
                            NIP {{ $user->nip }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="user" class="h-3.5 w-3.5 text-slate-400" />
                            {{ $user->role->label() }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="building" class="h-3.5 w-3.5 text-slate-400" />
                            {{ $user->unit_kerja ?? 'Unit kerja belum diisi' }}
                        </span>
                    </div>
                </div>

                {{-- Tombol Aksi Langsung pada Banner --}}
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="{{ route('cuti-saya.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        <x-icon name="calendar-off" class="h-4 w-4 text-blue-200" />
                        Cuti Saya
                    </a>
                    <a href="{{ route('agenda.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-600">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Agenda
                    </a>
                </div>
            </div>
        </section>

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
