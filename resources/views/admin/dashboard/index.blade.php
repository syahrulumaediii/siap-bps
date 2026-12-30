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
            [
                'label' => 'Kecamatan',
                'value' => $kecamatanCount,
                'icon' => 'map-pin',
                'route' => 'admin.kecamatan.index',
            ],
            [
                'label' => 'Kegiatan Aktif',
                'value' => $activeKegiatanCount,
                'icon' => 'activity',
                'route' => 'admin.kegiatan.index',
            ],
            [
                'label' => 'Jenis Kepentingan',
                'value' => $activeJenisKepentinganCount,
                'icon' => 'tag',
                'route' => 'admin.jenis-kepentingan.index',
            ],
        ];
    @endphp

    <div class="space-y-6">
        @if ($usingDefaultPassword)
            <div class="flex flex-col gap-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5"
                role="alert">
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
                <a href="{{ route('profile.edit') }}#kata-sandi"
                    class="siap-btn shrink-0 self-start border border-amber-300 bg-white px-4 py-2.5 text-amber-800 shadow-sm hover:bg-amber-100 focus-visible:ring-amber-400/30 sm:self-auto">
                    Ubah Kata Sandi Awal
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        @endif

        {{-- Header Utama Hero Kendali Admin SIAP-BPS --}}
        <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] shadow-xl shadow-slate-950/10">
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-500/30 blur-3xl" aria-hidden="true">
            </div>
            <div class="absolute -bottom-28 left-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"
                aria-hidden="true"></div>

            <div class="relative flex flex-col gap-6 p-6 sm:p-8 lg:flex-row lg:items-center lg:justify-between lg:p-10">
                <div class="max-w-2xl">

                    <h1 class="mt-4 text-2xl font-extrabold tracking-[-0.03em] text-white sm:text-3xl">
                        Selamat {{ $greeting }}, {{ $user->name }}.
                    </h1>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Pantau agenda kegiatan, cuti, laporan, dan distribusi tugas seluruh pegawai BPS Kabupaten
                        Cirebon secara terpadu.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="users" class="h-3.5 w-3.5 text-slate-400" />
                            Total akun aktif: {{ $activeUserCount }}
                        </span>
                        <span
                            class="inline-flex items-center gap-1.5 rounded-lg border border-white/10 bg-white/[0.05] px-2.5 py-1.5 text-[11px] font-medium text-slate-300">
                            <x-icon name="shield-check" class="h-3.5 w-3.5 text-slate-400" />
                            {{ $adminCount }} administrator
                        </span>
                    </div>
                </div>


            </div>
        </section>

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
            @foreach ($statistikOperasional as $item)
                <a href="{{ route($item['route']) }}"
                    class="siap-card group p-4 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-xl ring-1 {{ $item['accent'] }}">
                            <x-icon :name="$item['icon']" class="h-4 w-4" />
                        </span>
                        <x-icon name="arrow-right"
                            class="h-3.5 w-3.5 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                    </div>
                    <p class="mt-4 text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">{{ $item['label'] }}
                    </p>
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
                            <option value="{{ $tahun }}" @selected((int) $tahun === $tahunGrafik)>{{ $tahun }}
                            </option>
                        @endforeach
                    </x-select-input>
                </div>
            </form>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">Agenda per Bulan</h2>
                        <p class="mt-1 text-xs text-slate-500">Januari sampai Desember selalu ditampilkan.</p>
                    </div>
                    <span
                        class="siap-badge bg-slate-100 text-slate-600">{{ array_sum(array_column($grafikAgendaPerBulan, 'jumlah')) }}
                        agenda</span>
                </div>

                @php
                    $bulanItems = array_values($grafikAgendaPerBulan);
                    $bulanCount = count($bulanItems);
                    $maxAgendaBulan = max(1, (int) max(array_column($bulanItems, 'jumlah') ?: [0]));

                    // Hitung koordinat SVG (viewBox 600x210)
                    $chartLeft = 36;
                    $chartRight = 580;
                    $chartTop = 20;
                    $chartBottom = 172;
                    $chartWidth = $chartRight - $chartLeft;
                    $chartHeight = $chartBottom - $chartTop;

                    // Nice integer Y-axis ticks
                    $yTicks =
                        $maxAgendaBulan <= 2
                            ? range(0, $maxAgendaBulan)
                            : [0, (int) ceil($maxAgendaBulan / 2), $maxAgendaBulan];
                    $yTicks = array_values(array_unique($yTicks));

                    $points = [];
                    foreach ($bulanItems as $i => $bulan) {
                        $x =
                            $bulanCount > 1
                                ? $chartLeft + $i * ($chartWidth / ($bulanCount - 1))
                                : ($chartLeft + $chartRight) / 2;
                        $ratio = ((int) $bulan['jumlah']) / $maxAgendaBulan;
                        $y = $chartBottom - $ratio * $chartHeight;

                        $points[] = [
                            'index' => $i,
                            'label' => $bulan['label'],
                            'short' => mb_substr($bulan['label'], 0, 3),
                            'jumlah' => (int) $bulan['jumlah'],
                            'x' => round($x, 2),
                            'y' => round($y, 2),
                        ];
                    }

                    // Bangun path kurva halus (smooth horizontal-tangent cubic bezier)
                    $linePath = '';
                    $areaPath = '';
                    if ($points !== []) {
                        $linePath = "M {$points[0]['x']} {$points[0]['y']}";
                        for ($i = 1; $i < count($points); $i++) {
                            $prev = $points[$i - 1];
                            $curr = $points[$i];
                            $midX = round(($prev['x'] + $curr['x']) / 2, 2);
                            $linePath .= " C {$midX} {$prev['y']}, {$midX} {$curr['y']}, {$curr['x']} {$curr['y']}";
                        }
                        $last = $points[count($points) - 1];
                        $first = $points[0];
                        $areaPath = $linePath . " L {$last['x']} {$chartBottom} L {$first['x']} {$chartBottom} Z";
                    }
                @endphp

                <div class="p-4 sm:p-6" x-data="{
                    mounted: false,
                    activeIndex: null,
                    points: @js($points),
                    pathLength: 1000,
                    get activePoint() {
                        return this.activeIndex !== null ? this.points[this.activeIndex] : null;
                    }
                }" x-init="if ($refs.linePath && typeof $refs.linePath.getTotalLength === 'function') {
                    pathLength = $refs.linePath.getTotalLength();
                }
                requestAnimationFrame(() => requestAnimationFrame(() => { mounted = true }));">
                    <div class="relative w-full">
                        {{-- Tooltip mengambang interaktif --}}
                        <div x-show="activePoint !== null" x-transition.opacity.duration.150ms x-cloak
                            class="pointer-events-none absolute z-10 -translate-x-1/2 -translate-y-full rounded-xl border border-slate-200/90 bg-slate-900 px-2.5 py-1.5 text-center shadow-lg shadow-slate-900/15"
                            x-bind:style="activePoint ?
                                `left: ${(activePoint.x / 600) * 100}%; top: ${Math.max(14, (activePoint.y / 210) * 100 - 4)}%;` :
                                ''">
                            <p class="whitespace-nowrap text-[10px] font-medium text-slate-300"
                                x-text="activePoint?.label"></p>
                            <p class="whitespace-nowrap text-xs font-bold text-white"
                                x-text="activePoint ? activePoint.jumlah + ' agenda' : ''"></p>
                        </div>

                        <svg viewBox="0 0 600 210" class="h-48 w-full overflow-visible sm:h-52" role="img"
                            aria-label="Grafik garis agenda per bulan">
                            <defs>
                                <linearGradient id="agendaLineAreaGrad" x1="0" y1="0" x2="0"
                                    y2="1">
                                    <stop offset="0%" stop-color="#2563EB" stop-opacity="0.22" />
                                    <stop offset="100%" stop-color="#2563EB" stop-opacity="0.0" />
                                </linearGradient>
                                <linearGradient id="agendaLineStrokeGrad" x1="0" y1="0" x2="1"
                                    y2="0">
                                    <stop offset="0%" stop-color="#3B82F6" />
                                    <stop offset="100%" stop-color="#1D4ED8" />
                                </linearGradient>
                            </defs>

                            {{-- Gridline horizontal & label sumbu Y --}}
                            @foreach ($yTicks as $tick)
                                @php
                                    $tickY = round($chartBottom - ($tick / $maxAgendaBulan) * $chartHeight, 2);
                                @endphp
                                <line x1="{{ $chartLeft }}" y1="{{ $tickY }}" x2="{{ $chartRight }}"
                                    y2="{{ $tickY }}" stroke="{{ $tick === 0 ? '#CBD5E1' : '#E2E8F0' }}"
                                    stroke-width="1" @if ($tick > 0) stroke-dasharray="4 4" @endif />
                                <text x="{{ $chartLeft - 10 }}" y="{{ $tickY + 3.5 }}" text-anchor="end"
                                    class="fill-slate-400 text-[10px] font-medium">{{ $tick }}</text>
                            @endforeach

                            {{-- Garis pandu vertikal saat hover --}}
                            <line x-show="activePoint !== null" x-bind:x1="activePoint ? activePoint.x : 0"
                                x-bind:x2="activePoint ? activePoint.x : 0" y1="{{ $chartTop }}"
                                y2="{{ $chartBottom }}" stroke="#93C5FD" stroke-width="1.25"
                                stroke-dasharray="3 3" x-cloak />

                            {{-- Area gradasi di bawah garis --}}
                            <path d="{{ $areaPath }}" fill="url(#agendaLineAreaGrad)"
                                class="transition-opacity duration-700 ease-out" x-bind:opacity="mounted ? 1 : 0"
                                style="transition-delay: 250ms" />

                            {{-- Garis utama dengan animasi draw-in --}}
                            <path x-ref="linePath" d="{{ $linePath }}" fill="none"
                                stroke="url(#agendaLineStrokeGrad)" stroke-width="2.75" stroke-linecap="round"
                                stroke-linejoin="round" x-bind:stroke-dasharray="pathLength"
                                x-bind:stroke-dashoffset="mounted ? 0 : pathLength"
                                style="transition: stroke-dashoffset 1s cubic-bezier(0.22, 1, 0.36, 1);" />

                            {{-- Titik data & area hover per bulan --}}
                            @foreach ($points as $pt)
                                {{-- Label sumbu X --}}
                                <text x="{{ $pt['x'] }}" y="{{ $chartBottom + 20 }}" text-anchor="middle"
                                    class="cursor-pointer text-[10px] transition-colors duration-200"
                                    x-bind:class="activeIndex === {{ $pt['index'] }} ? 'fill-brand-700 font-bold' :
                                        'fill-slate-500 font-semibold'"
                                    x-on:mouseenter="activeIndex = {{ $pt['index'] }}"
                                    x-on:mouseleave="activeIndex = null">{{ $pt['short'] }}</text>

                                {{-- Ring luar saat hover --}}
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="9" fill="#2563EB"
                                    class="pointer-events-none transition-all duration-200"
                                    x-bind:opacity="activeIndex === {{ $pt['index'] }} ? 0.16 : 0" />

                                {{-- Titik data --}}
                                <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}"
                                    fill="{{ $pt['jumlah'] > 0 ? '#2563EB' : '#FFFFFF' }}"
                                    stroke="{{ $pt['jumlah'] > 0 ? '#FFFFFF' : '#94A3B8' }}" stroke-width="2"
                                    class="pointer-events-none transition-all duration-300 ease-out"
                                    style="transition-delay: {{ $pt['index'] * 45 }}ms"
                                    x-bind:r="activeIndex === {{ $pt['index'] }} ? 5.5 : (
                                        {{ $pt['jumlah'] > 0 ? '4' : '2.8' }})"
                                    x-bind:opacity="mounted ? 1 : 0" />

                                {{-- Area hover lebar agar mudah disentuh kursor --}}
                                <rect x="{{ round($pt['x'] - $chartWidth / max(1, $bulanCount - 1) / 2, 2) }}"
                                    y="{{ $chartTop - 8 }}"
                                    width="{{ round($chartWidth / max(1, $bulanCount - 1), 2) }}"
                                    height="{{ $chartHeight + 34 }}" fill="transparent" class="cursor-pointer"
                                    x-on:mouseenter="activeIndex = {{ $pt['index'] }}"
                                    x-on:mouseleave="activeIndex = null">
                                    <title>{{ $pt['label'] }}: {{ $pt['jumlah'] }} agenda</title>
                                </rect>
                            @endforeach
                        </svg>
                    </div>
                </div>
            </section>

            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">Agenda per Tim</h2>
                        <p class="mt-1 text-xs text-slate-500">Berdasarkan tim dari kegiatan, termasuk tim tanpa
                            agenda.</p>
                    </div>
                    <a href="{{ route('admin.tim.index') }}"
                        class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Kelola tim</a>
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
                    @php
                        $totalAgendaTim = array_sum(array_column($grafikAgendaPerTim, 'jumlah'));
                        $donutRadius = 70;
                        $donutCircumference = 2 * M_PI * $donutRadius;
                        $cumulativePercent = 0;
                        $donutSegments = [];

                        foreach ($grafikAgendaPerTim as $idx => $tim) {
                            $percent = $totalAgendaTim > 0 ? ($tim['jumlah'] / $totalAgendaTim) * 100 : 0;
                            $dashLength = ($percent / 100) * $donutCircumference;
                            $dashOffset = -(($cumulativePercent / 100) * $donutCircumference);
                            $cumulativePercent += $percent;

                            $donutSegments[] = [
                                'index' => $idx,
                                'nama' => $tim['nama'],
                                'jumlah' => (int) $tim['jumlah'],
                                'warna' => $tim['warna'],
                                'persen' => round($percent, 1),
                                'dashLength' => round($dashLength, 3),
                                'dashOffset' => round($dashOffset, 3),
                            ];
                        }
                    @endphp

                    <div class="flex flex-col items-center gap-6 p-5 sm:flex-row sm:items-center sm:p-6"
                        x-data="{
                            mounted: false,
                            activeIndex: null,
                            total: {{ $totalAgendaTim }},
                            circumference: {{ round($donutCircumference, 3) }},
                            segments: @js($donutSegments),
                            get activeSegment() {
                                return this.activeIndex !== null ? this.segments[this.activeIndex] : null;
                            }
                        }" x-init="requestAnimationFrame(() => requestAnimationFrame(() => { mounted = true }))">
                        {{-- Grafik Lingkaran (Donut) Interaktif --}}
                        <div class="relative h-48 w-48 shrink-0">
                            <svg viewBox="0 0 180 180" class="h-full w-full -rotate-90 drop-shadow-sm" role="img"
                                aria-label="Grafik lingkaran agenda per tim">
                                {{-- Ring dasar --}}
                                <circle cx="90" cy="90" r="{{ $donutRadius }}" fill="none"
                                    stroke="#F1F5F9" stroke-width="20" />

                                {{-- Segmen tiap tim dengan animasi transisi --}}
                                @foreach ($donutSegments as $seg)
                                    @if ($seg['jumlah'] > 0)
                                        <circle cx="90" cy="90" r="{{ $donutRadius }}" fill="none"
                                            stroke="{{ $seg['warna'] }}" stroke-linecap="butt"
                                            class="cursor-pointer transition-all duration-700 ease-out"
                                            style="transition-delay: {{ $seg['index'] * 80 }}ms"
                                            x-bind:stroke-width="activeIndex === {{ $seg['index'] }} ? 24 : 20"
                                            x-bind:stroke-dasharray="mounted ? '{{ $seg['dashLength'] }} {{ round($donutCircumference, 3) }}' :
                                                '0 {{ round($donutCircumference, 3) }}'"
                                            x-bind:stroke-dashoffset="'{{ $seg['dashOffset'] }}'"
                                            x-bind:opacity="activeIndex === null || activeIndex === {{ $seg['index'] }} ? 1 : 0.3"
                                            x-on:mouseenter="activeIndex = {{ $seg['index'] }}"
                                            x-on:mouseleave="activeIndex = null">
                                            <title>{{ $seg['nama'] }}: {{ $seg['jumlah'] }} agenda
                                                ({{ number_format($seg['persen'], 1, ',', '.') }}%)
                                            </title>
                                        </circle>
                                    @endif
                                @endforeach
                            </svg>

                            {{-- Label tengah dinamis --}}
                            <div
                                class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center px-5 text-center transition-all duration-300">
                                <span
                                    class="text-3xl font-extrabold leading-none tracking-[-0.04em] text-slate-900 transition-all duration-200"
                                    x-text="activeSegment ? activeSegment.jumlah : total">{{ $totalAgendaTim }}</span>
                                <span
                                    class="mt-1 max-w-[110px] truncate text-[11px] font-semibold text-slate-500 transition-all duration-200"
                                    x-text="activeSegment ? activeSegment.nama : '{{ $totalAgendaTim > 0 ? 'Total agenda' : 'Belum ada agenda' }}'">{{ $totalAgendaTim > 0 ? 'Total agenda' : 'Belum ada agenda' }}</span>
                                <span class="mt-0.5 text-[10px] font-bold transition-all duration-200"
                                    x-show="activeSegment !== null" x-transition.opacity.duration.200ms
                                    x-bind:style="activeSegment ? 'color: ' + activeSegment.warna : ''"
                                    x-text="activeSegment ? activeSegment.persen.toFixed(1).replace('.', ',') + '%' : ''"
                                    x-cloak></span>
                            </div>
                        </div>

                        {{-- Legenda Interaktif --}}
                        <div class="w-full min-w-0 flex-1 space-y-1.5">
                            @foreach ($donutSegments as $seg)
                                <div class="flex cursor-pointer items-center justify-between gap-3 rounded-xl px-2.5 py-2 text-xs transition-all duration-200"
                                    x-bind:class="activeIndex === {{ $seg['index'] }} ? 'bg-slate-100/90 translate-x-0.5' : (
                                        activeIndex !== null ? 'opacity-50' : 'hover:bg-slate-50')"
                                    x-on:mouseenter="activeIndex = {{ $seg['index'] }}"
                                    x-on:mouseleave="activeIndex = null">
                                    <span class="flex min-w-0 items-center gap-2.5 font-medium text-slate-700">
                                        <span
                                            class="h-2.5 w-2.5 shrink-0 rounded-full transition-transform duration-200"
                                            style="background-color: {{ $seg['warna'] }}"
                                            x-bind:class="activeIndex === {{ $seg['index'] }} ? 'scale-125' : ''"></span>
                                        <span class="truncate">{{ $seg['nama'] }}</span>
                                    </span>
                                    <span class="flex shrink-0 items-center gap-2">
                                        @if ($totalAgendaTim > 0 && $seg['jumlah'] > 0)
                                            <span
                                                class="text-[11px] font-medium text-slate-400">{{ number_format($seg['persen'], 0, ',', '.') }}%</span>
                                        @endif
                                        <span class="font-bold text-slate-800">{{ $seg['jumlah'] }} agenda</span>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">5 agenda terdekat</h2>
                        <p class="mt-1 text-xs text-slate-500">Agenda aktif dan yang akan datang.</p>
                    </div>
                    <a href="{{ route('admin.agenda.index') }}"
                        class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($agendaTerdekat->isEmpty())
                    <x-empty-state title="Belum ada agenda terdekat"
                        description="Agenda yang akan datang akan tampil di sini." icon="calendar-days"
                        class="py-9" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[700px] text-left">
                            <thead>
                                <tr
                                    class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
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
                                        <td class="px-5 py-3 text-xs font-semibold text-slate-800">
                                            {{ $item->user->name }}</td>
                                        <td class="max-w-[170px] px-3 py-3 text-xs text-slate-600">
                                            <span class="line-clamp-1">{{ $item->kegiatan->nama }}</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">
                                            {{ $item->tanggalLabel() }}</td>
                                        <td class="max-w-[130px] px-3 py-3 text-[11px] text-slate-500">
                                            <span class="line-clamp-1">{{ $item->tujuanLabel() }}</span>
                                        </td>
                                        <td class="px-5 py-3 text-right">
                                            <a href="{{ route('admin.agenda.show', $item) }}"
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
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

            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">5 cuti terdekat</h2>
                        <p class="mt-1 text-xs text-slate-500">Cuti pegawai yang sedang atau akan berlangsung.</p>
                    </div>
                    <a href="{{ route('admin.cuti.index') }}"
                        class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                @if ($cutiTerdekat->isEmpty())
                    <x-empty-state title="Belum ada cuti terdekat"
                        description="Data cuti yang akan datang akan tampil di sini." icon="calendar-off"
                        class="py-9" />
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left">
                            <thead>
                                <tr
                                    class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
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
                                        <td class="px-5 py-3 text-xs font-semibold text-slate-800">
                                            {{ $item->user->name }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-600">
                                            {{ $item->jenis_cuti }}</td>
                                        <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">
                                            {{ $item->tanggalLabel() }}</td>
                                        <td class="whitespace-nowrap px-3 py-3"><span
                                                class="siap-badge bg-slate-100 text-slate-600">{{ $item->durasiHari() }}
                                                hari</span></td>
                                        <td class="px-5 py-3 text-right">
                                            <a href="{{ route('admin.cuti.edit', $item) }}"
                                                class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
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

        <section class="siap-card overflow-hidden">
            <div class="siap-card-header">
                <div>
                    <h2 class="siap-section-title">5 agenda terbaru tanpa laporan</h2>
                    <p class="mt-1 text-xs text-slate-500">Agenda yang perlu segera dilengkapi laporannya.</p>
                </div>
                <a href="{{ route('admin.agenda.index', ['status_laporan' => 'belum']) }}"
                    class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
            </div>

            @if ($agendaTanpaLaporanTerbaru->isEmpty())
                <x-empty-state title="Semua agenda sudah memiliki laporan"
                    description="Tidak ada agenda tanpa laporan saat ini." icon="check-circle" class="py-9" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">
                                <th class="px-5 py-3">Pegawai</th>
                                <th class="px-3 py-3">Kegiatan</th>
                                <th class="px-3 py-3">Tanggal</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($agendaTanpaLaporanTerbaru as $item)
                                <tr class="hover:bg-slate-50/60">
                                    <td class="px-5 py-3 text-xs font-semibold text-slate-800">{{ $item->user->name }}
                                    </td>
                                    <td class="max-w-[300px] px-3 py-3 text-xs text-slate-600">
                                        {{ $item->kegiatan->nama }}</td>
                                    <td class="whitespace-nowrap px-3 py-3 text-[11px] text-slate-500">
                                        {{ $item->tanggalLabel() }}</td>
                                    <td class="px-5 py-3 text-right">
                                        <a href="{{ route('admin.agenda.show', $item) }}"
                                            class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-600 hover:text-brand-700">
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
            <a href="{{ route('admin.kegiatan.index') }}"
                class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Kelola kegiatan</a>
        </div>

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($statistikMaster as $item)
                <a href="{{ route($item['route']) }}"
                    class="siap-card group flex items-center gap-3 p-4 transition hover:border-brand-200">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-slate-100 text-slate-500">
                        <x-icon :name="$item['icon']" class="h-4 w-4" />
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">
                            {{ $item['label'] }}</p>
                        <p class="mt-0.5 text-xl font-extrabold text-slate-950">{{ $item['value'] }}</p>
                    </div>
                    <x-icon name="arrow-right"
                        class="ml-auto h-4 w-4 text-slate-300 transition group-hover:translate-x-0.5 group-hover:text-brand-500" />
                </a>
            @endforeach
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">Pegawai terbaru</h2>
                        <p class="mt-1 text-xs text-slate-500">5 akun pegawai yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.pegawai.index') }}"
                        class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($recentEmployees as $pegawai)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span
                                class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-[10px] font-bold text-slate-600">{{ $pegawai->initials() }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ $pegawai->name }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $pegawai->nip }} &middot;
                                    {{ $pegawai->tim?->nama ?? 'Belum ditentukan' }}</p>
                            </div>
                            <a href="{{ route('admin.pegawai.edit', $pegawai) }}"
                                class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600"
                                title="Edit pegawai">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-xs text-slate-500">Belum ada data pegawai.</li>
                    @endforelse
                </ul>
            </section>

            <section class="siap-card overflow-hidden">
                <div class="siap-card-header">
                    <div>
                        <h2 class="siap-section-title">Kegiatan terbaru</h2>
                        <p class="mt-1 text-xs text-slate-500">5 kegiatan yang terakhir ditambahkan.</p>
                    </div>
                    <a href="{{ route('admin.kegiatan.index') }}"
                        class="text-[11px] font-semibold text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>

                <ul class="divide-y divide-slate-100">
                    @forelse ($recentActivities as $kegiatan)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <span class="h-9 w-1.5 shrink-0 rounded-full"
                                style="background-color: {{ $kegiatan->warna }}"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ $kegiatan->nama }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-400">
                                    {{ $kegiatan->tim?->nama ?? 'Tanpa tim' }} &middot;
                                    {{ $kegiatan->periodeLabel() }}</p>
                            </div>
                            <a href="{{ route('admin.kegiatan.edit', $kegiatan) }}"
                                class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-brand-50 hover:text-brand-600"
                                title="Edit kegiatan">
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
