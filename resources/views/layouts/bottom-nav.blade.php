@php
    $pengguna = auth()->user();
    $tampilkanBottomNav = $pengguna !== null && ! $pengguna->isAdmin();

    if ($tampilkanBottomNav) {
        $adalahPimpinan = $pengguna->isPimpinan() || $pengguna->isPanelUser();

        if ($adalahPimpinan) {
            $cutiPendingCount = \App\Models\Cuti::query()
                ->where('status', \App\Models\Cuti::STATUS_MENUNGGU)
                ->count();

            $itemBottomNav = array_values(array_filter([
                [
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard',
                    'route' => 'pimpinan.dashboard',
                    'active' => ['pimpinan.dashboard', 'panel.dashboard'],
                ],
                [
                    'label' => 'Agenda',
                    'icon' => 'clipboard-list',
                    'route' => 'pimpinan.persetujuan.index',
                    'active' => ['pimpinan.persetujuan.*', 'panel.persetujuan.*'],
                ],
                [
                    'label' => 'Cuti',
                    'icon' => 'calendar-off',
                    'route' => 'persetujuan-cuti.index',
                    'active' => ['persetujuan-cuti.*'],
                    'badge' => $cutiPendingCount > 0 ? $cutiPendingCount : null,
                ],
                $pengguna->can('pengeluaran.verify')
                    ? [
                        'label' => 'Verifikasi Pengeluaran',
                        'icon' => 'currency-dollar',
                        'route' => 'pimpinan.pengeluaran.verifikasi',
                        'active' => ['pimpinan.pengeluaran.*', 'panel.pengeluaran.*'],
                    ]
                    : null,
            ]));
        } else {
            $itemBottomNav = [
                [
                    'label' => 'Dashboard',
                    'icon' => 'layout-dashboard',
                    'route' => 'dashboard',
                    'active' => ['dashboard'],
                ],
                [
                    'label' => 'Kalender',
                    'icon' => 'calendar-days',
                    'route' => 'kalender.index',
                    'active' => ['kalender.*'],
                ],
                [
                    'label' => 'Agenda',
                    'icon' => 'clipboard-list',
                    'route' => 'agenda.index',
                    'active' => ['agenda.*'],
                ],
                [
                    'label' => 'Cuti',
                    'icon' => 'calendar-off',
                    'route' => 'cuti-saya.index',
                    'active' => ['cuti-saya.*'],
                ],
            ];
        }

        $kolomClass = match (count($itemBottomNav)) {
            3 => 'grid-cols-3',
            5 => 'grid-cols-5',
            default => 'grid-cols-4',
        };
    }
@endphp

@if ($tampilkanBottomNav)
    <nav
        id="mobile-bottom-nav"
        x-data="{
            keyboardOpen: false,
            isTextInput(el) {
                if (!el) return false;
                if (el.tagName === 'TEXTAREA') return true;
                if (el.tagName === 'SELECT') return true;
                if (el.tagName === 'INPUT') {
                    const nonText = ['checkbox', 'radio', 'button', 'submit', 'reset', 'file', 'color', 'range', 'hidden'];
                    return !nonText.includes((el.type || '').toLowerCase());
                }
                return el.isContentEditable === true;
            },
            init() {
                document.addEventListener('focusin', (e) => {
                    if (window.innerWidth < 1024 && this.isTextInput(e.target)) {
                        this.keyboardOpen = true;
                    }
                });
                document.addEventListener('focusout', () => {
                    setTimeout(() => {
                        if (!this.isTextInput(document.activeElement)) {
                            this.keyboardOpen = false;
                        }
                    }, 120);
                });
            }
        }"
        x-show="!keyboardOpen && !sidebarOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-full opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-full opacity-0"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 shadow-[0_-4px_20px_-6px_rgba(15,23,42,0.08)] backdrop-blur-xl pb-safe lg:hidden"
        aria-label="Navigasi bawah mobile"
    >
        <div class="mx-auto grid max-w-lg {{ $kolomClass }}">
            @foreach ($itemBottomNav as $item)
                @php
                    $aktif = request()->routeIs(...$item['active']);
                    $hasBadge = ! empty($item['badge']);
                    $isLongLabel = strlen($item['label']) > 12;
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'group relative flex min-h-[64px] flex-col items-center justify-center gap-1 px-1.5 pb-1 pt-2 text-center transition focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-brand-500/40',
                        'text-brand-600' => $aktif,
                        'text-slate-400 hover:text-slate-700' => ! $aktif,
                    ])
                    @if ($aktif) aria-current="page" @endif
                    aria-label="{{ $item['label'] }}"
                >
                    @if ($aktif)
                        <span class="absolute inset-x-4 top-0 h-0.5 rounded-full bg-brand-600" aria-hidden="true"></span>
                    @endif

                    <span class="relative inline-flex items-center justify-center">
                        <x-icon :name="$item['icon']" class="h-[22px] w-[22px] transition-transform duration-150 group-active:scale-95" />

                        @if ($hasBadge)
                            <span class="absolute -right-2.5 -top-1.5 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-amber-500 px-1 text-[9px] font-extrabold leading-none text-white shadow ring-2 ring-white">
                                {{ $item['badge'] > 9 ? '9+' : $item['badge'] }}
                            </span>
                        @endif
                    </span>

                    <span @class([
                        'leading-tight',
                        'text-[10px]' => $isLongLabel,
                        'text-[11px]' => ! $isLongLabel,
                        'font-bold' => $aktif,
                        'font-medium' => ! $aktif,
                    ])>
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach
        </div>
    </nav>
@endif
