<x-app-layout>
    @php
        $statistikOperasional = [
            [
                'label' => 'Total Pegawai Aktif',
                'value' => $employeeCount,
                'description' => 'Akun pegawai yang aktif.',
                'icon' => 'users',
                'route' => 'admin.pegawai.index',
                'accent' => 'bg-brand-50 text-brand-600 ring-brand-100',
            ],
            [
                'label' => 'Agenda Bulan Ini',
                'value' => $agendaBulanIniCount,
                'description' => 'Agenda yang beririsan dengan bulan berjalan.',
                'icon' => 'calendar-days',
                'route' => 'admin.agenda.index',
                'accent' => 'bg-violet-50 text-violet-600 ring-violet-100',
            ],
            [
                'label' => 'Agenda Hari Ini',
                'value' => $agendaHariIniCount,
                'description' => 'Agenda yang berlangsung hari ini.',
                'icon' => 'calendar-check',
                'route' => 'admin.agenda.index',
                'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
            ],
            [
                'label' => 'Pegawai Sedang Cuti Hari Ini',
                'value' => $pegawaiCutiHariIniCount,
                'description' => 'Pegawai unik yang sedang cuti.',
                'icon' => 'calendar-off',
                'route' => 'admin.cuti.index',
                'accent' => 'bg-amber-50 text-amber-600 ring-amber-100',
            ],
            [
                'label' => 'Agenda Tanpa Laporan',
                'value' => $agendaTanpaLaporanCount,
                'description' => 'Agenda yang laporannya belum diisi.',
                'icon' => 'file-text',
                'route' => 'admin.agenda.index',
                'accent' => 'bg-orange-50 text-orange-600 ring-orange-100',
            ],
            [
                'label' => 'Total Hari Kegiatan',
                'value' => $totalHariKegiatanBulanIniCount,
                'description' => 'Hari agenda dalam batas bulan berjalan.',
                'icon' => 'clock',
                'route' => 'admin.agenda.index',
                'accent' => 'bg-slate-100 text-slate-600 ring-slate-200',
            ],
        ];

        $statistikMaster = [
            ['label' => 'Tim', 'value' => $teamCount, 'icon' => 'layers', 'route' => 'admin.tim.index'],
            ['label' => 'Kecamatan', 'value' => $kecamatanCount, 'icon' => 'map-pin', 'route' => 'admin.kecamatan.index'],
            ['label' => 'Kegiatan Aktif', 'value' => $activeKegiatanCount, 'icon' => 'activity', 'route' => 'admin.kegiatan.index'],
            ['label' => 'Jenis Kepentingan', 'value' => $activeJenisKepentinganCount, 'icon' => 'tag', 'route' => 'admin.jenis-kepentingan.index'],
        ];
    @endphp

    <div class="space-y-6">
        @if ($usingDefaultPassword)
            <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5" role="alert">
                <div class="flex items-start gap-3">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                        <x-icon name="alert-triangle" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-amber-950">Kata sandi awal masih digunakan</p>
                        <p class="mt-1 text-xs leading-5 text-amber-800">
                            Segera ubah kata sandi bawaan akun administrator untuk menjaga keamanan aplikasi.
                        </p>
                    </div>
                </div>
                <a href="{{ route('profile.edit') }}#kata-sandi" class="sikat-btn shrink-0 self-start border border-amber-300 bg-white px-4 py-2.5 text-amber-800 shadow-sm hover:bg-amber-100 focus-visible:ring-amber-400/30 sm:self-auto">
                    Ubah Kata Sandi Awal
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        @endif

        {{-- Header Utama Hero Kendali Admin SiKAT --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] shadow-xl shadow-slate-950/10">
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-500/30 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col gap-6 p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between lg:p-10">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.16em] text-blue-100">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Pusat Kendali SiKAT &middot; Admin
                    </div>

                    <h1 class="mt-4 text-2xl font-extrabold tracking-[-0.03em] text-white sm:text-3xl">
                        Selamat {{ $greeting }}, {{ $user->name }}.
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Pantau agenda kegiatan, cuti, laporan, dan distribusi tugas seluruh pegawai BPS Kabupaten Cirebon secara terpadu.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="users" class="h-3.5 w-3.5 text-slate-400" />
                            Total akun aktif: {{ $activeUserCount }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="shield-check" class="h-3.5 w-3.5 text-slate-400" />
                            {{ $adminCount }} administrator
                        </span>
                    </div>
                </div>

                {{-- Tombol Aksi Langsung pada Banner --}}
                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <x-feature-guide-button module="dashboard" />
                    <a href="{{ route('admin.kalender.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition hover:bg-white/20">
                        <x-icon name="calendar-days" class="h-4 w-4 text-blue-200" />
                        Kalender Agenda
                    </a>
                    <a href="{{ route('admin.agenda.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-500 px-4 py-2.5 text-xs font-semibold text-white shadow-lg shadow-brand-500/30 transition hover:bg-brand-600">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Agenda
                    </a>
                </div>
            </div>
        </section>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
            @foreach ($statistikOperasional as $item)
                <a href="{{ route($item['route']) }}" class="sikat-card group p-4 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-xl ring-1 {{ $item['accent'] }}">
                            <x-icon :name="$item['icon']" class="h-4 w-4" />
                        </span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                    </div>
                    <p class="mt-4 text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">{{ $item['label'] }}</p>
                    <p class="mt-1 text-2xl font-extrabold tracking-[-0.04em] text-slate-950">{{ $item['value'] }}</p>
                    <p class="mt-1 text-[10px] leading-4 text-slate-500">{{ $item['description'] }}</p>
                </a>
            @endforeach
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Grafik agenda</h2>
                <p class="mt-1 text-xs text-slate-500">Agenda yang beririsan dengan tahun {{ $tahunGrafik }}.</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-end gap-2">
                <div>
                    <x-input-label for="tahun-grafik" value="Tahun grafik" />
                    <x-select-input id="tahun-grafik" name="tahun" class="mt-1.5">
                        @foreach ($tahunGrafikOptions as $tahun)
                            <option value="{{ $tahun }}" @selected((int) $tahun === $tahunGrafik)>{{ $tahun }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <button type="submit" class="sikat-btn-secondary">
                    <x-icon name="refresh-cw" class="h-4 w-4" />
                    Tampilkan
                </button>
            </form>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Agenda per Bulan</h2>
                        <p class="mt-1 text-xs text-slate-500">Januari sampai Desember selalu ditampilkan.</p>
                    </div>
                    <span class="sikat-badge bg-slate-100 text-slate-600">{{ array_sum(array_column($grafikAgendaPerBulan, 'jumlah')) }} agenda</span>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="flex h-44 items-end gap-1.5 sm:gap-2">
                        @foreach ($grafikAgendaPerBulan as $bulan)
                            <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end">
                                <span class="mb-1 text-[9px] font-semibold text-slate-400">{{ $bulan['jumlah'] }}</span>
                                <div class="flex h-28 w-full items-end overflow-hidden rounded-t-md bg-slate-50">
                                    <div
                                        class="w-full rounded-t-md bg-gradient-to-t from-brand-600 to-brand-400 transition-all duration-500"
                                        style="height: {{ max((float) $bulan['persentase'], $bulan['jumlah'] > 0 ? 4 : 0) }}%;"
                                        title="{{ $bulan['label'] }}: {{ $bulan['jumlah'] }} agenda"
                                    ></div>
                                </div>
                                <span class="mt-1.5 text-[9px] font-semibold text-slate-500">{{ mb_substr($bulan['label'], 0, 3) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Agenda per Tim</h2>
                        <p class="mt-1 text-xs text-slate-500">Berdasarkan tim dari kegiatan, termasuk tim tanpa agenda.</p>
                    </div>
                    <a href="{{ route('admin.tim.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Kelola tim</a>
                </div>

                @if ($grafikAgendaPerTim === [])
                    <div class="flex flex-col items-center justify-center px-6 py-10 text-center">
                        <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-400">
                            <x-icon name="layers" class="h-5 w-5" />
                        </span>
                        <p class="mt-3 text-sm font-semibold text-slate-700">Belum ada tim</p>
                        <p class="mt-1 text-xs text-slate-500">Tambahkan tim untuk mulai mengelompokkan kegiatan.</p>
                    </div>
                @else
                    <div class="space-y-4 p-5 sm:p-6">
                        @foreach ($grafikAgendaPerTim as $tim)
                            <div>
                                <div class="flex items-center justify-between gap-3 text-xs">
                                    <span class="flex min-w-0 items-center gap-2 font-medium text-slate-700">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $tim['warna'] }}"></span>
                                        <span class="truncate">{{ $tim['nama'] }}</span>
                                    </span>
                                    <span class="shrink-0 font-bold text-slate-800">{{ $tim['jumlah'] }} agenda</span>
                                </div>
                                <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                    <div class="h-full rounded-full transition-all duration-500" style="width: {{ max((float) $tim['persentase'], $tim['jumlah'] > 0 ? 2 : 0) }}%; background-color: {{ $tim['warna'] }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">5 agenda terdekat</h2>
                        <p class="mt-1 text-xs text-slate-500">Agenda aktif dan yang akan datang.</p>
                    </div>
                    <a href="{{ route('admin.agenda.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($agendaTerdekat->isEmpty())
                    <x-empty-state
                        title="Belum ada agenda terdekat"
                        description="Agenda yang akan datang akan tampil di sini."
                        icon="calendar-days"
                        class="py-9"
                    />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
                                    <th class="px-5 py-3">Pegawai</th>
                                    <th class="px-3 py-3">Kegiatan</th>
                                    <th class="px-3 py-3">Tanggal</th>
                                    <th class="px-3 py-3">Tujuan</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($agendaTerdekat as $item)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-5 py-3 text-xs font-semibold text-slate-800">{{ $item->user->name }}</td>
                                        <td class="max-w-[170px] px-3 py-3 text-xs text-slate-600">
                                            <span class="line-clamp-1">{{ $item->kegiatan->nama }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">{{ $item->tanggalLabel() }}</td>
                                        <td class="max-w-[130px] px-3 py-3 text-[11px] text-slate-500">
                                            <span class="line-clamp-1">{{ $item->tujuanLabel() }}</span>
                                        </td>
                                        <td class="px-5 py-3 text-right">
                                            <a href="{{ route('admin.agenda.show', $item) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
                                                Detail
                                                <x-icon name="arrow-right" class="h-3 w-3" />
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">5 cuti terdekat</h2>
                        <p class="mt-1 text-xs text-slate-500">Cuti pegawai yang sedang atau akan berlangsung.</p>
                    </div>
                    <a href="{{ route('admin.cuti.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($cutiTerdekat->isEmpty())
                    <x-empty-state
                        title="Belum ada cuti terdekat"
                        description="Data cuti yang akan datang akan tampil di sini."
                        icon="calendar-off"
                        class="py-9"
                    />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left">
                            <thead>
                                <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
                                    <th class="px-5 py-3">Pegawai</th>
                                    <th class="px-3 py-3">Jenis Cuti</th>
                                    <th class="px-3 py-3">Tanggal</th>
                                    <th class="px-3 py-3">Durasi</th>
                                    <th class="px-5 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($cutiTerdekat as $item)
                                    <tr class="hover:bg-slate-50/60">
                                        <td class="px-5 py-3 text-xs font-semibold text-slate-800">{{ $item->user->name }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">{{ $item->jenis_cuti }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">{{ $item->tanggalLabel() }}</td>
                                        <td class="whitespace-nowrap px-3 py-3"><span class="sikat-badge bg-slate-100 text-slate-600">{{ $item->durasiHari() }} hari</span></td>
                                        <td class="px-5 py-3 text-right">
                                            <a href="{{ route('admin.cuti.edit', $item) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
                                                Edit
                                                <x-icon name="arrow-right" class="h-3 w-3" />
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>

        <section class="sikat-card overflow-hidden">
            <div class="sikat-card-header">
                <div>
                    <h2 class="sikat-section-title">5 agenda terbaru tanpa laporan</h2>
                    <p class="mt-1 text-xs text-slate-500">Agenda yang perlu segera dilengkapi laporannya.</p>
                </div>
                <a href="{{ route('admin.agenda.index', ['status_laporan' => 'belum']) }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </div>

            @if ($agendaTanpaLaporanTerbaru->isEmpty())
                <x-empty-state
                    title="Semua agenda sudah memiliki laporan"
                    description="Tidak ada agenda tanpa laporan saat ini."
                    icon="check-circle"
                    class="py-9"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
                                <th class="px-5 py-3">Pegawai</th>
                                <th class="px-3 py-3">Kegiatan</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($agendaTanpaLaporanTerbaru as $item)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 py-3 text-xs font-semibold text-slate-800">{{ $item->user->name }}</td>
                                    <td class="max-w-[300px] px-3 py-3 text-xs text-slate-600">{{ $item->kegiatan->nama }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">{{ $item->tanggalLabel() }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('admin.agenda.show', $item) }}" class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
                                            Detail
                                            <x-icon name="arrow-right" class="h-3 w-3" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Ringkasan master data</h2>
                <p class="mt-1 text-xs text-slate-500">Data referensi yang digunakan oleh agenda dan cuti.</p>
            </div>
            <a href="{{ route('admin.kegiatan.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Kelola kegiatan</a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($statistikMaster as $item)
                <a href="{{ route($item['route']) }}" class="sikat-card group flex items-center gap-3 p-4 transition hover:border-brand-200">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-500">
                        <x-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">{{ $item['label'] }}</p>
                        <p class="mt-0.5 text-xl font-extrabold text-slate-950">{{ $item['value'] }}</p>
                    </div>
                    <x-icon name="arrow-right" class="ml-auto h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Pegawai terbaru</h2>
                        <p class="mt-1 text-xs text-slate-500">5 akun pegawai yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.pegawai.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($recentEmployees as $pegawai)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-[10px] font-bold text-slate-600">{{ $pegawai->initials() }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ $pegawai->name }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $pegawai->nip }} &middot; {{ $pegawai->tim?->nama ?? 'Belum ditentukan' }}</p>
                            </div>
                            <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600" title="Edit pegawai">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-xs text-slate-500">Belum ada data pegawai.</li>
                    @endforelse
                </ul>
            </section>

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Kegiatan terbaru</h2>
                        <p class="mt-1 text-xs text-slate-500">5 kegiatan yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.kegiatan.index') }}" class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($recentActivities as $kegiatan)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="h-9 w-1.5 shrink-0 rounded-full" style="background-color: {{ $kegiatan->warna }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ $kegiatan->nama }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $kegiatan->tim?->nama ?? 'Tanpa tim' }} &middot; {{ $kegiatan->periodeLabel() }}</p>
                            </div>
                            <a href="{{ route('admin.kegiatan.edit', $kegiatan) }}" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600" title="Edit kegiatan">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-xs text-slate-500">Belum ada data kegiatan.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-app-layout>
