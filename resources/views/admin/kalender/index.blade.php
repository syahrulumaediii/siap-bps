<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Kalender Agenda Pegawai"
            description="Pantau agenda kegiatan, perjalanan dinas, dan cuti seluruh pegawai dalam satu kalender."
            eyebrow="Kalender / Agenda Pegawai"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.cuti.create') }}" class="sikat-btn-secondary">
                    <x-icon name="calendar-off" class="h-4 w-4" />
                    Tambah Cuti
                </a>
                <a href="{{ route('admin.agenda.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Agenda
                </a>
            </x-slot>
        </x-page-header>

        {{-- Filter Kalender  --}}
        <section class="rounded-2xl border border-slate-200/80 bg-white p-3 shadow-sm sm:p-3.5">
            <form id="kalender-filter" class="space-y-2">
                <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 lg:grid-cols-12 items-end">
                    {{-- Filter Pegawai --}}
                    <div class="lg:col-span-3">
                        <label for="filter-pegawai" class="block text-[11px] font-semibold text-slate-700 mb-1">
                            Pegawai
                        </label>
                        <select
                            id="filter-pegawai"
                            name="user_id"
                            class="h-9 w-44 rounded-xl border border-slate-200 bg-slate-50/50 py-1.5 pl-3 pr-8 text-xs text-slate-800 transition focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        >
                            <option value="">Semua pegawai aktif</option>
                            @foreach ($daftarPegawai as $pegawai)
                                <option value="{{ $pegawai->id }}">{{ $pegawai->name }} - {{ $pegawai->nip }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Tim --}}
                    <div class="lg:col-span-3">
                        <label for="filter-tim" class="block text-[11px] font-semibold text-slate-700 mb-1">
                            Tim
                        </label>
                        <select
                            id="filter-tim"
                            name="tim_id"
                            class="h-9 w-44 rounded-xl border border-slate-200 bg-slate-50/50 py-1.5 pl-3 pr-8 text-xs text-slate-800 transition focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        >
                            <option value="">Semua tim</option>
                            @foreach ($daftarTim as $tim)
                                <option value="{{ $tim->id }}">{{ $tim->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter Kegiatan --}}
                    <div class="lg:col-span-3">
                        <label for="filter-kegiatan" class="block text-[11px] font-semibold text-slate-700 mb-1">
                            Kegiatan
                        </label>
                        <select
                            id="filter-kegiatan"
                            name="kegiatan_id"
                            class="h-9 w-44 rounded-xl border border-slate-200 bg-slate-50/50 py-1.5 pl-3 pr-8 text-xs text-slate-800 transition focus:border-brand-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        >
                            <option value="">Semua kegiatan aktif</option>
                            @foreach ($daftarKegiatan as $kegiatan)
                                <option value="{{ $kegiatan->id }}">{{ $kegiatan->nama }} ({{ $kegiatan->tahun }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Aksi Sebaris (Terapkan & Reset) --}}
                    <div class="flex items-center gap-1.5 lg:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex h-9 flex-1 items-center justify-center gap-1.5 rounded-xl bg-brand-600 px-3 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/30"
                            title="Terapkan Filter"
                        >
                            <x-icon name="filter" class="h-3.5 w-3.5" />
                            <span>Terapkan</span>
                        </button>
                        <button
                            type="button"
                            class="inline-flex h-9 items-center justify-center gap-1 rounded-xl border border-slate-200 bg-white px-2.5 text-xs font-medium text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            data-kalender-reset
                            title="Reset Filter"
                        >
                            <x-icon name="refresh-cw" class="h-3.5 w-3.5 text-slate-400" />
                            <span class="sr-only sm:not-sr-only">Reset</span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-[11px] text-slate-400">
                    <p class="flex items-center gap-1.5">
                        <x-icon name="info" class="h-3.5 w-3.5 shrink-0 text-slate-400" />
                        <span>Filter tim dan kegiatan hanya memfilter agenda. Event cuti tetap ditampilkan, kecuali bila filter pegawai dipilih.</span>
                    </p>
                    <span class="hidden items-center gap-1 text-[10px] font-medium text-slate-400 sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        Tanpa reload halaman
                    </span>
                </div>
            </form>
        </section>

        <div
            id="kalender-app"
            data-events-url="{{ $eventsUrl }}"
            data-agenda-create-url="{{ $agendaCreateUrl }}"
            data-cuti-create-url="{{ $cutiCreateUrl }}"
            data-is-admin="true"
        >
            <div
                id="kalender-error"
                class="mb-5 hidden items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-red-900"
                role="alert"
                aria-live="assertive"
            >
                <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-red-100 text-red-700">
                    <x-icon name="alert-triangle" class="h-4 w-4" />
                </span>
                <div>
                    <p class="text-sm font-semibold">Kalender tidak dapat dimuat</p>
                    <p class="mt-0.5 text-sm leading-6">Data kalender gagal dimuat. Silakan muat ulang halaman.</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
                <section class="sikat-card min-w-0 overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Kalender Seluruh Pegawai</h2>
                            <p class="mt-1 text-xs text-slate-500">Klik event untuk membuka detail agenda atau informasi cuti.</p>
                        </div>
                        <span class="sikat-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100">
                            <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                            Asia/Jakarta
                        </span>
                    </div>

                    <div class="min-w-0 p-2 sm:p-4">
                        <div class="kalender-shell">
                            <div id="kalender" aria-label="Kalender agenda seluruh pegawai"></div>
                        </div>
                        <noscript>
                            <p class="px-3 py-6 text-center text-sm text-slate-500">
                                Aktifkan JavaScript untuk menampilkan kalender interaktif.
                            </p>
                        </noscript>
                    </div>
                </section>

                <aside class="space-y-4">
                    <section class="sikat-card overflow-hidden">
                        <div class="sikat-card-header">
                            <div>
                                <h2 class="sikat-section-title">Legenda</h2>
                                <p class="mt-1 text-xs text-slate-500">Makna warna pada kalender.</p>
                            </div>
                        </div>

                        <div class="space-y-3 p-5">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 min-w-5 shrink-0 place-items-center rounded bg-brand-600 px-1 text-[9px] font-extrabold text-white shadow-sm">DL</span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">DL (Dinas Luar / Kegiatan)</p>
                                    <p class="mt-0.5 text-[11px] leading-5 text-slate-500">Agenda kegiatan dan perjalanan dinas.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 min-w-5 shrink-0 place-items-center rounded bg-slate-500 px-1 text-[9px] font-extrabold text-white shadow-sm">CT</span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">CT (Cuti)</p>
                                    <p class="mt-0.5 text-[11px] leading-5 text-slate-500">Event cuti kerja pegawai.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="sikat-card overflow-hidden">
                        <div class="sikat-card-header">
                            <div>
                                <h2 class="sikat-section-title">Petunjuk</h2>
                                <p class="mt-1 text-xs text-slate-500">Interaksi kalender admin.</p>
                            </div>
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                                <x-icon name="info" class="h-[18px] w-[18px]" />
                            </span>
                        </div>

                        <div class="space-y-3 p-5">
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="plus" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-500" />
                                <span>Klik tanggal atau icon DL/CT untuk membuka popup daftar kegiatan &amp; cuti pada tanggal tersebut.</span>
                            </div>
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="eye" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                                <span>Di dalam popup, klik salah satu kegiatan atau cuti untuk membuka popup rincian detailnya.</span>
                            </div>
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="calendar-check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-500" />
                                <span>Gunakan tombol Tambah Agenda atau Tambah Cuti di dalam popup untuk menjadwalkan penugasan.</span>
                            </div>
                        </div>
                    </section>

                    <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                            <x-icon name="calendar-check" class="h-4 w-4" />
                        </span>
                        <p class="text-[11px] leading-5 text-brand-900/80">
                            Filter pegawai, tim, atau kegiatan pada panel atas akan otomatis menyesuaikan daftar icon kegiatan dan cuti pada kalender.
                        </p>
                    </div>
                </aside>
            </div>
        </div>

        <x-kalender-modal :is-admin="true" />
    </div>

    @vite('resources/js/kalender.js')
</x-app-layout>
