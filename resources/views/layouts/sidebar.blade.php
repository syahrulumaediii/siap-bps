@php
    $pengguna = auth()->user();
    $adalahAdmin = $pengguna->isAdmin();
    $trackingSpjUrl = config('services.tracking_spj.url') ?: route('spj.tracking');

    $grupNavigasi = $adalahAdmin
        ? [
            'Menu Utama' => [
                ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard'],
                ['label' => 'Kalender Agenda', 'icon' => 'calendar-days', 'route' => 'admin.kalender.index', 'active' => 'admin.kalender.*'],
                ['label' => 'Manajemen Agenda', 'icon' => 'clipboard-list', 'route' => 'admin.agenda.index', 'active' => 'admin.agenda.*'],
                ['label' => 'SPPD', 'icon' => 'file-text', 'route' => 'sppd.index', 'active' => 'sppd.*'],
                ['label' => 'Tracking SPJ', 'icon' => 'chart-bar', 'url' => $trackingSpjUrl, 'active' => 'spj.tracking', 'is_external' => true, 'target' => '_blank'],
                ['label' => 'Data Cuti', 'icon' => 'calendar-off', 'route' => 'admin.cuti.index', 'active' => 'admin.cuti.*'],
                [
                    'label' => 'Rekap',
                    'icon' => 'chart-bar',
                    'active' => 'admin.rekap.*',
                    'children' => [
                        ['label' => 'Per Kegiatan', 'route' => 'admin.rekap.kegiatan', 'active' => 'admin.rekap.kegiatan'],
                        ['label' => 'Per Pegawai', 'route' => 'admin.rekap.pegawai', 'active' => 'admin.rekap.pegawai'],
                        ['label' => 'Per Periode', 'route' => 'admin.rekap.periode', 'active' => 'admin.rekap.periode'],
                        ['label' => 'Per Tujuan', 'route' => 'admin.rekap.tujuan', 'active' => 'admin.rekap.tujuan'],
                        ['label' => 'Jenis Kepentingan', 'route' => 'admin.rekap.jenis-kepentingan', 'active' => 'admin.rekap.jenis-kepentingan'],
                    ],
                ],
            ],
            'Master Data' => [
                ['label' => 'Pegawai', 'icon' => 'users', 'route' => 'admin.pegawai.index', 'active' => 'admin.pegawai.*'],
                ['label' => 'Tim', 'icon' => 'layers', 'route' => 'admin.tim.index', 'active' => 'admin.tim.*'],
                ['label' => 'Kegiatan', 'icon' => 'activity', 'route' => 'admin.kegiatan.index', 'active' => 'admin.kegiatan.*'],
                ['label' => 'Kecamatan', 'icon' => 'map-pin', 'route' => 'admin.kecamatan.index', 'active' => 'admin.kecamatan.*'],
                ['label' => 'Jenis Kepentingan', 'icon' => 'tag', 'route' => 'admin.jenis-kepentingan.index', 'active' => 'admin.jenis-kepentingan.*'],
            ],
            // 'Persuratan & Disposisi' => [
            //     ['label' => 'Surat Masuk', 'icon' => 'inbox', 'route' => 'surat.masuk', 'active' => 'surat.masuk'],
            //     ['label' => 'Surat Keluar', 'icon' => 'send', 'route' => 'surat.keluar', 'active' => 'surat.keluar'],
            //     ['label' => 'Manajemen Disposisi', 'icon' => 'share-2', 'route' => 'disposisi.index', 'active' => 'disposisi.index'],
            //     ['label' => 'Disposisi Saya', 'icon' => 'mail', 'route' => 'disposisi.saya', 'active' => 'disposisi.saya'],
            //     ['label' => 'Arsip Surat', 'icon' => 'archive', 'route' => 'surat.arsip', 'active' => 'surat.arsip'],
            // ],
            'Operasional' => [
                ['label' => 'Verifikasi Pengeluaran', 'icon' => 'currency-dollar', 'route' => 'panel.pengeluaran.verifikasi', 'active' => 'panel.pengeluaran.*'],
                ['label' => 'Pengaturan Laporan', 'icon' => 'shield-check', 'route' => 'admin.pengaturan-laporan.edit', 'active' => 'admin.pengaturan-laporan.*'],
                ['label' => 'Template Laporan', 'icon' => 'file-text', 'route' => 'admin.template-laporan.index', 'active' => 'admin.template-laporan.*'],
                ['label' => 'Notifikasi', 'icon' => 'bell', 'route' => 'notifications.index', 'active' => 'notifications.*'],
            ],
        ]
        : ($pengguna->isPanelUser()
            ? [
                'Menu Utama' => array_values(array_filter([
                    ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'panel.dashboard'],
                    ['label' => 'Persetujuan', 'icon' => 'clipboard-list', 'route' => 'panel.persetujuan.index', 'active' => 'panel.persetujuan.*'],
                    ['label' => 'Daftar SPPD', 'icon' => 'file-text', 'route' => 'sppd.index', 'active' => 'sppd.*'],
                    ['label' => 'Tracking SPJ', 'icon' => 'chart-bar', 'url' => $trackingSpjUrl, 'active' => 'spj.tracking', 'is_external' => true, 'target' => '_blank'],
                    $pengguna->can('pengeluaran.verify')
                        ? ['label' => 'Verifikasi Pengeluaran', 'icon' => 'currency-dollar', 'route' => 'panel.pengeluaran.verifikasi', 'active' => 'panel.pengeluaran.*']
                        : null,
                    ['label' => 'Notifikasi', 'icon' => 'bell', 'route' => 'notifications.index', 'active' => 'notifications.*'],
                ])),
                'Persuratan & Disposisi' => array_values(array_filter([
                    ['label' => 'Disposisi Saya', 'icon' => 'mail', 'route' => 'disposisi.saya', 'active' => 'disposisi.saya'],
                    $pengguna->can('surat.disposisi') || $pengguna->isPimpinan()
                        ? ['label' => 'Manajemen Disposisi', 'icon' => 'share-2', 'route' => 'disposisi.index', 'active' => 'disposisi.index']
                        : null,
                    ['label' => 'Surat Masuk', 'icon' => 'inbox', 'route' => 'surat.masuk', 'active' => 'surat.masuk'],
                    ['label' => 'Surat Keluar', 'icon' => 'send', 'route' => 'surat.keluar', 'active' => 'surat.keluar'],
                    ['label' => 'Arsip Surat', 'icon' => 'archive', 'route' => 'surat.arsip', 'active' => 'surat.arsip'],
                ])),
            ]
            : [
                'Menu Utama' => [
                    ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard'],
                    ['label' => 'Kalender Saya', 'icon' => 'calendar-days', 'route' => 'kalender.index', 'active' => 'kalender.*'],
                    ['label' => 'Agenda Saya', 'icon' => 'clipboard-list', 'route' => 'agenda.index', 'active' => 'agenda.*'],
                    ['label' => 'SPPD Saya', 'icon' => 'file-text', 'route' => 'sppd.index', 'active' => 'sppd.*'],
                    ['label' => 'SPJ Saya', 'icon' => 'chart-bar', 'route' => 'spj.index', 'active' => 'spj.*'],
                    ['label' => 'Tracking SPJ', 'icon' => 'chart-bar', 'url' => $trackingSpjUrl, 'active' => 'spj.tracking', 'is_external' => true, 'target' => '_blank'],
                    ['label' => 'Cuti Saya', 'icon' => 'calendar-off', 'route' => 'cuti-saya.index', 'active' => 'cuti-saya.*'],
                    ['label' => 'Notifikasi', 'icon' => 'bell', 'route' => 'notifications.index', 'active' => 'notifications.*'],
                ],
                // 'Persuratan' => [
                //     ['label' => 'Disposisi Saya', 'icon' => 'mail', 'route' => 'disposisi.saya', 'active' => 'disposisi.saya'],
                //     ['label' => 'Surat Masuk', 'icon' => 'inbox', 'route' => 'surat.masuk', 'active' => 'surat.masuk'],
                //     ['label' => 'Surat Keluar', 'icon' => 'send', 'route' => 'surat.keluar', 'active' => 'surat.keluar'],
                // ],
            ]);

    $menuAkses = [];

    if ($pengguna->isSuperAdmin()) {
        $menuAkses[] = ['label' => 'Role & Permission', 'icon' => 'shield-check', 'route' => 'admin.roles.index', 'active' => 'admin.roles.*'];
    }

    if ($pengguna->can('approval.configure')) {
        $menuAkses[] = ['label' => 'Alur Persetujuan', 'icon' => 'clipboard-list', 'route' => 'admin.persetujuan.flows.index', 'active' => 'admin.persetujuan.*'];
    }

    if ($pengguna->can('audit.view')) {
        $menuAkses[] = ['label' => 'Audit Log', 'icon' => 'file-text', 'route' => 'admin.audit.index', 'active' => 'admin.audit.*'];
    }

    if ($menuAkses !== []) {
        $grupNavigasi['Akses & Persetujuan'] = $menuAkses;
    }
@endphp

<aside
    id="sidebar"
    class="sidebar-scroll fixed inset-y-0 left-0 z-50 flex w-72 transform flex-col overflow-y-auto bg-[#0b1730] text-white shadow-2xl shadow-slate-950/30 transition-transform duration-300 ease-in-out lg:translate-x-0"
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    aria-label="Navigasi utama SiKAT"
>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-br from-brand-500/25 via-brand-700/10 to-transparent blur-2xl" aria-hidden="true"></div>

    <div class="relative flex h-[72px] shrink-0 items-center justify-between border-b border-white/[0.07] px-5">
        <x-brand-logo light />

        <button
            type="button"
            class="grid h-9 w-9 place-items-center rounded-xl text-slate-300 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white/30 lg:hidden"
            x-on:click="sidebarOpen = false"
            aria-label="Tutup menu navigasi"
        >
            <x-icon name="close" class="h-5 w-5" />
        </button>
    </div>

    <nav class="relative flex-1 px-4 py-6" aria-label="Menu aplikasi">
        @foreach ($grupNavigasi as $namaGrup => $itemNavigasi)
            <div class="{{ $loop->first ? '' : 'mt-7' }}">
                <p class="px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500">
                    {{ $namaGrup }}
                </p>

                <div class="mt-2 space-y-1">
                    @foreach ($itemNavigasi as $item)
                        @php
                            $isAktif = isset($item['route']) && request()->routeIs($item['active'] ?? $item['route']);
                            $isExternal = !empty($item['is_external']);
                            $itemUrl = $item['url'] ?? (isset($item['route']) ? route($item['route']) : '#');
                            $target = $item['target'] ?? null;
                        @endphp

                        @if (isset($item['children']))
                            @php
                                $submenuAktif = request()->routeIs($item['active'] ?? '');
                            @endphp
                            <details class="group" @if ($submenuAktif) open @endif>
                                <summary
                                    @class([
                                        'flex cursor-pointer list-none items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-150 [&::-webkit-details-marker]:hidden',
                                        'bg-white/[0.07] text-white' => $submenuAktif,
                                        'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! $submenuAktif,
                                    ])
                                >
                                    <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0" />
                                    <span>{{ $item['label'] }}</span>
                                    <span class="ml-auto rounded-md bg-white/[0.05] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-400">
                                        {{ count($item['children']) }}
                                    </span>
                                    <x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 text-slate-500 transition group-open:rotate-180" />
                                </summary>

                                <div class="mt-1 space-y-1 border-l border-white/10 pl-3 ml-5">
                                    @foreach ($item['children'] as $child)
                                        @php
                                            $childAktif = request()->routeIs($child['active'] ?? $child['route']);
                                        @endphp
                                        <a
                                            href="{{ route($child['route']) }}"
                                            x-on:click="sidebarOpen = false"
                                            @class([
                                                'flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium transition duration-150',
                                                'bg-brand-600/90 text-white shadow-sm' => $childAktif,
                                                'text-slate-400 hover:bg-white/[0.06] hover:text-white' => ! $childAktif,
                                            ])
                                            @if ($childAktif) aria-current="page" @endif
                                        >
                                            <span class="h-1 w-1 shrink-0 rounded-full {{ $childAktif ? 'bg-white' : 'bg-slate-600' }}"></span>
                                            {{ $child['label'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </details>
                        @elseif (isset($item['route']) || isset($item['url']))
                            <a
                                href="{{ $itemUrl }}"
                                @if ($target)
                                    target="{{ $target }}"
                                    rel="noopener noreferrer"
                                @else
                                    x-on:click="sidebarOpen = false"
                                @endif
                                @class([
                                    'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition duration-150',
                                    'bg-brand-600 text-white shadow-lg shadow-brand-950/25' => $isAktif && !$isExternal,
                                    'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! ($isAktif && !$isExternal),
                                ])
                                @if ($isAktif && !$isExternal) aria-current="page" @endif
                                @if ($isExternal) title="{{ $item['label'] }} (Buka aplikasi di tab baru)" @endif
                            >
                                <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0 text-slate-300 transition-colors group-hover:text-white" />
                                <span class="truncate">{{ $item['label'] }}</span>

                                @if ($isExternal)
                                    <x-icon
                                        name="external-link"
                                        class="ml-auto h-3.5 w-3.5 shrink-0 text-slate-400 transition-all duration-150 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-white"
                                    />
                                @endif
                            </a>
                        @else
                            <div
                                class="group flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500"
                                title="Tersedia pada Tahap {{ $item['stage'] }}"
                                aria-disabled="true"
                            >
                                <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0 opacity-70" />
                                <span>{{ $item['label'] }}</span>
                                <span class="ml-auto rounded-md bg-white/[0.05] px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-slate-500">
                                    Tahap {{ $item['stage'] }}
                                </span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="mt-7 rounded-2xl border border-white/[0.08] bg-white/[0.035] p-4">
            <div class="flex items-center justify-between gap-3">
                <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Progres aplikasi</span>
                <span class="text-[10px] font-semibold text-blue-200">Tahap 6 / 7</span>
            </div>
            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/10">
                <div class="h-full w-[85.71%] rounded-full bg-gradient-to-r from-brand-400 to-emerald-400"></div>
            </div>
            <p class="mt-2.5 text-[11px] leading-4 text-slate-400">
                Laporan Word dan pengaturan template telah aktif untuk administrator.
            </p>
        </div>
    </nav>

    <div class="relative shrink-0 border-t border-white/[0.07] px-4 py-4">
        <div class="mb-3 flex items-center gap-3 rounded-xl bg-white/[0.04] p-3">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 text-xs font-bold text-white ring-1 ring-white/10">
                {{ $pengguna->initials() }}
            </span>
            <span class="min-w-0">
                <span class="block truncate text-xs font-semibold text-white">{{ $pengguna->name }}</span>
                <span class="mt-0.5 block text-[10px] font-medium text-slate-400">{{ $pengguna->role->label() }}</span>
            </span>
        </div>

        <div class="space-y-1">
            <a
                href="{{ route('profile.edit') }}"
                x-on:click="sidebarOpen = false"
                @class([
                    'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                    'bg-white/[0.08] text-white' => request()->routeIs('profile.edit'),
                    'text-slate-300 hover:bg-white/[0.06] hover:text-white' => ! request()->routeIs('profile.edit'),
                ])
                @if (request()->routeIs('profile.edit')) aria-current="page" @endif
            >
                <x-icon name="user" class="h-[18px] w-[18px]" />
                <span>Profil Saya</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-red-500/10 hover:text-red-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-400/40"
                >
                    <x-icon name="logout" class="h-[18px] w-[18px]" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>

        <p class="mt-3 px-3 text-[10px] text-slate-600">SiKAT v1.0 &middot; BPS Cirebon</p>
    </div>
</aside>
