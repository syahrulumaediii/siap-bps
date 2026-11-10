<x-app-layout>
    @php
        $user = auth()->user();
        $roleAktif = $user->role->label();
        $groupedPanduan = collect($daftarPanduan)->groupBy('category');
        $defaultKey = collect($daftarPanduan)->pluck('key')->contains('agenda')
            ? 'agenda'
            : (collect($daftarPanduan)->first()['key'] ?? 'dashboard');
    @endphp

    <div
        x-data="{
            mainTab: 'fitur',
            activeFeature: '{{ $defaultKey }}',
            subTab: 'crud',
            cari: '',
            init() {
                const hash = window.location.hash.replace('#modul-', '').trim();
                const validKeys = @js(collect($daftarPanduan)->pluck('key')->values());
                if (hash && validKeys.includes(hash)) {
                    this.activeFeature = hash;
                }
            },
            pilihFitur(key) {
                this.activeFeature = key;
                this.subTab = 'crud';
                history.replaceState(null, null, '#modul-' + key);
            },
            cocok(judul, ringkasan) {
                const q = this.cari.trim().toLowerCase();
                return !q || (judul + ' ' + ringkasan).toLowerCase().includes(q);
            }
        }"
        class="space-y-5"
    >
        <x-page-header
            title="Info Panduan & Alur Kerja ({{ $roleAktif }})"
            description="Panduan fitur, operasi CRUD, dan flowchart yang disesuaikan khusus untuk akses {{ $roleAktif }}."
            eyebrow="Pusat Bantuan / Info Panduan / {{ $roleAktif }}"
            guide-module="dashboard"
        >
            <x-slot name="actions">
                <div class="inline-flex rounded-2xl border border-slate-200 bg-white p-1 shadow-xs">
                    <button
                        type="button"
                        @click="mainTab = 'fitur'"
                        :class="mainTab === 'fitur' ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                    >
                        <x-icon name="layers" class="h-3.5 w-3.5" />
                        <span>Panduan Fitur {{ $roleAktif }}</span>
                    </button>
                    <button
                        type="button"
                        @click="mainTab = 'alur'"
                        :class="mainTab === 'alur' ? 'bg-brand-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                        class="inline-flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                    >
                        <x-icon name="clipboard-list" class="h-3.5 w-3.5" />
                        <span>Flowchart Alur {{ $roleAktif }}</span>
                    </button>
                </div>
            </x-slot>
        </x-page-header>

        {{-- ======================================================================= --}}
        {{-- TAB 1: EXPLORER PANDUAN PER FITUR (SPLIT PANE, TANPA SCROLL PANJANG)    --}}
        {{-- ======================================================================= --}}
        <div x-show="mainTab === 'fitur'" x-transition.opacity class="grid gap-6 lg:grid-cols-12 items-start">
            {{-- SIDEBAR KIRI: DAFTAR FITUR DIKELOMPOKKAN PER KATEGORI --}}
            <aside class="lg:col-span-4 xl:col-span-3 space-y-4 lg:sticky lg:top-20">
                <div class="sikat-card p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-brand-100 bg-brand-50/70 px-3 py-2">
                        <span class="text-[11px] font-semibold text-brand-800">Role Aktif:</span>
                        <span class="rounded-lg bg-brand-600 px-2.5 py-0.5 text-[11px] font-bold text-white">
                            {{ $roleAktif }}
                        </span>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Cari Fitur {{ $roleAktif }}</label>
                        <div class="relative">
                            <input
                                type="search"
                                x-model="cari"
                                placeholder="Ketik nama fitur..."
                                class="sikat-input w-full py-2 pl-3 pr-3 text-xs"
                            />
                        </div>
                    </div>
                </div>

                {{-- Daftar Kelompok Fitur --}}
                <div class="sikat-card divide-y divide-slate-100 overflow-hidden">
                    @foreach ($groupedPanduan as $kategori => $items)
                        <div class="p-3">
                            <p class="px-2.5 pb-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">
                                {{ $kategori }}
                            </p>
                            <div class="space-y-1">
                                @foreach ($items as $item)
                                    <button
                                        type="button"
                                        x-show="cocok(@js($item['title']), @js($item['summary'] . ' ' . $item['subtitle']))"
                                        @click="pilihFitur('{{ $item['key'] }}')"
                                        :class="activeFeature === '{{ $item['key'] }}'
                                            ? 'bg-brand-600 text-white shadow-sm'
                                            : 'text-slate-700 hover:bg-slate-100'"
                                        class="flex w-full items-center justify-between gap-2.5 rounded-xl px-3 py-2.5 text-left text-xs font-semibold transition"
                                    >
                                        <span class="flex items-center gap-2.5 min-w-0">
                                            <span
                                                :class="activeFeature === '{{ $item['key'] }}'
                                                    ? 'bg-white/20 text-white'
                                                    : 'bg-slate-100 text-slate-600'"
                                                class="grid h-7 w-7 shrink-0 place-items-center rounded-lg transition"
                                            >
                                                <x-icon :name="$item['icon'] ?? 'file-text'" class="h-4 w-4" />
                                            </span>
                                            <span class="truncate">{{ $item['title'] }}</span>
                                        </span>
                                        <span
                                            :class="activeFeature === '{{ $item['key'] }}' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'"
                                            class="shrink-0 rounded-md px-1.5 py-0.5 text-[10px] font-bold"
                                        >
                                            {{ count($item['crud_guides'] ?? []) }}
                                        </span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>

            {{-- PANEL KANAN: ISI PANDUAN FITUR YANG DIPILIH --}}
            <div class="lg:col-span-8 xl:col-span-9 min-w-0">
                @foreach ($daftarPanduan as $item)
                    <section
                        x-show="activeFeature === '{{ $item['key'] }}'"
                        x-cloak
                        class="sikat-card overflow-hidden"
                    >
                        {{-- Header Fitur Aktif --}}
                        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-900 to-[#0b1730] p-6 text-white">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-full bg-amber-400/20 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-300 ring-1 ring-amber-300/30">
                                        {{ $item['category'] }}
                                    </span>
                                    @foreach ($item['roles'] as $r)
                                        <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold text-slate-200">
                                            {{ $r }}
                                        </span>
                                    @endforeach
                                </div>
                                <span class="text-[11px] text-slate-300">
                                    {{ count($item['crud_guides'] ?? []) }} Panduan Aksi &bull; {{ count($item['flow']) }} Tahap Alur
                                </span>
                            </div>

                            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                                {{ $item['title'] }}
                            </h2>
                            <p class="mt-1.5 text-xs leading-relaxed text-slate-300 sm:text-sm">
                                {{ $item['summary'] }}
                            </p>

                            {{-- Sub-Tab Navigasi di dalam Fitur --}}
                            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-white/10 pt-4">
                                <button
                                    type="button"
                                    @click="subTab = 'crud'"
                                    :class="subTab === 'crud'
                                        ? 'bg-white text-slate-900 shadow-sm'
                                        : 'bg-white/10 text-slate-200 hover:bg-white/15'"
                                    class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                                >
                                    <x-icon name="layers" class="h-3.5 w-3.5" />
                                    <span>Panduan CRUD &amp; Aksi ({{ count($item['crud_guides'] ?? []) }})</span>
                                </button>

                                <button
                                    type="button"
                                    @click="subTab = 'flowchart'"
                                    :class="subTab === 'flowchart'
                                        ? 'bg-white text-slate-900 shadow-sm'
                                        : 'bg-white/10 text-slate-200 hover:bg-white/15'"
                                    class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                                >
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                    <span>Flowchart Alur ({{ count($item['flow']) }} Tahap)</span>
                                </button>

                                <button
                                    type="button"
                                    @click="subTab = 'tips'"
                                    :class="subTab === 'tips'
                                        ? 'bg-white text-slate-900 shadow-sm'
                                        : 'bg-white/10 text-slate-200 hover:bg-white/15'"
                                    class="inline-flex items-center gap-2 rounded-xl px-3.5 py-2 text-xs font-bold transition"
                                >
                                    <x-icon name="info" class="h-3.5 w-3.5" />
                                    <span>Ringkasan Cepat &amp; Tips</span>
                                </button>
                            </div>
                        </div>

                        {{-- ISI SUB-TAB 1: PANDUAN CRUD & AKSI FITUR --}}
                        <div x-show="subTab === 'crud'" class="p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">
                                        Daftar Panduan Operasi &amp; CRUD pada {{ $item['title'] }}
                                    </h3>
                                    <p class="text-xs text-slate-500">
                                        Panduan terkelompok untuk menambah data (Create), melihat/filter (Read), mengubah/laporan (Update), menghapus (Delete), dan cetak/verifikasi.
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-4 md:grid-cols-2">
                                @foreach (($item['crud_guides'] ?? []) as $crud)
                                    @php
                                        $badgeStyles = match ($crud['color'] ?? 'blue') {
                                            'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 border-l-emerald-500',
                                            'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20 border-l-amber-500',
                                            'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/20 border-l-rose-500',
                                            default => 'bg-blue-50 text-blue-700 ring-blue-600/20 border-l-blue-500',
                                        };
                                        $borderLeft = match ($crud['color'] ?? 'blue') {
                                            'emerald' => 'border-l-emerald-500',
                                            'amber' => 'border-l-amber-500',
                                            'rose' => 'border-l-rose-500',
                                            default => 'border-l-blue-500',
                                        };
                                    @endphp
                                    <div class="rounded-2xl border border-slate-200/90 border-l-4 {{ $borderLeft }} bg-white p-5 shadow-xs flex flex-col justify-between">
                                        <div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center rounded-lg px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wider ring-1 ring-inset {{ $badgeStyles }}">
                                                    {{ $crud['badge'] }}
                                                </span>
                                            </div>

                                            <h4 class="mt-3 text-sm font-extrabold text-slate-900">
                                                {{ $crud['title'] }}
                                            </h4>

                                            <ol class="mt-3 space-y-2">
                                                @foreach ($crud['steps'] as $no => $langkahCrud)
                                                    <li class="flex items-start gap-2.5 text-xs leading-relaxed text-slate-600">
                                                        <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-700">
                                                            {{ $no + 1 }}
                                                        </span>
                                                        <span>{{ $langkahCrud }}</span>
                                                    </li>
                                                @endforeach
                                            </ol>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- ISI SUB-TAB 2: FLOWCHART ALUR PENGGUNAAN FITUR --}}
                        <div x-show="subTab === 'flowchart'" x-cloak class="p-6 space-y-5">
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-extrabold text-slate-900">
                                            Flowchart Alur Kerja: {{ $item['title'] }}
                                        </h3>
                                        <p class="text-xs text-slate-500">Urutan langkah dari awal hingga selesai pada fitur ini.</p>
                                    </div>
                                    <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-bold text-brand-700">
                                        {{ count($item['flow']) }} Langkah
                                    </span>
                                </div>

                                <div class="mt-4 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($item['flow'] as $fl)
                                        <div class="relative flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
                                            <div>
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-xl bg-brand-600 text-xs font-extrabold text-white">
                                                        {{ $fl['step'] }}
                                                    </span>
                                                    @if (! $loop->last)
                                                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-brand-600">
                                                            <span>Lanjut</span>
                                                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                                        </span>
                                                    @else
                                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700">
                                                            Selesai
                                                        </span>
                                                    @endif
                                                </div>
                                                <h4 class="mt-3 text-xs font-extrabold text-slate-900">
                                                    {{ $fl['title'] }}
                                                </h4>
                                                <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                                    {{ $fl['desc'] }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- ISI SUB-TAB 3: RINGKASAN CEPAT & TIPS PENTING --}}
                        <div x-show="subTab === 'tips'" x-cloak class="p-6">
                            <div class="grid gap-5 lg:grid-cols-2">
                                <div class="rounded-2xl border border-slate-200/80 bg-white p-5">
                                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                        Ringkasan Penggunaan Cepat
                                    </h3>
                                    <ol class="mt-3 space-y-2.5">
                                        @foreach ($item['steps'] as $idx => $st)
                                            <li class="flex items-start gap-3 rounded-xl border border-slate-100 bg-slate-50/50 px-3.5 py-2.5">
                                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-brand-600 text-[10px] font-bold text-white">
                                                    {{ $idx + 1 }}
                                                </span>
                                                <span class="text-xs leading-relaxed text-slate-700">{{ $st }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>

                                <div class="rounded-2xl border border-[#F8DFB6] bg-[#FEF6E7]/60 p-5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="grid h-8 w-8 place-items-center rounded-xl bg-[#FEF6E7] text-[#C86D00] ring-1 ring-[#F8DFB6]">
                                            <x-icon name="info" class="h-4 w-4" />
                                        </span>
                                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#9A5200]">
                                            Catatan &amp; Tips Penting
                                        </h3>
                                    </div>
                                    <ul class="mt-3.5 list-disc space-y-2.5 pl-4 text-xs leading-relaxed text-amber-950/90">
                                        @foreach ($item['tips'] as $tip)
                                            <li>{{ $tip }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- ======================================================================= --}}
        {{-- TAB 2: FLOWCHART UTAMA SESUAI ROLE YANG SEDANG LOGIN                    --}}
        {{-- ======================================================================= --}}
        <div x-show="mainTab === 'alur'" x-cloak x-transition.opacity class="space-y-6">
            <section class="relative overflow-hidden rounded-3xl bg-[#0b1730] p-6 text-white shadow-xl shadow-slate-950/10 sm:p-8">
                <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.07] px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-amber-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                        Flowchart Alur Kerja Role {{ $roleAktif }}
                    </span>
                    <h2 class="mt-3 text-xl font-extrabold tracking-tight text-white sm:text-2xl">
                        Tahapan Alur Kerja Utama — {{ $roleAktif }}
                    </h2>
                    <p class="mt-1 max-w-3xl text-xs leading-relaxed text-slate-300 sm:text-sm">
                        Urutan penggunaan fitur di SiKAT BPS Kabupaten Cirebon dari awal hingga selesai khusus untuk akun <strong>{{ $roleAktif }}</strong>.
                    </p>

                    <div class="mt-6 grid gap-3.5 md:grid-cols-5">
                        @foreach ($alurUtama as $tahap)
                            <div class="relative flex flex-col justify-between rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center justify-center rounded-lg bg-gradient-to-br {{ $tahap['color'] }} px-2.5 py-1 font-mono text-xs font-extrabold text-white shadow">
                                            TAHAP {{ $tahap['no'] }}
                                        </span>
                                        @if (! $loop->last)
                                            <span class="hidden items-center gap-1 text-[10px] font-bold text-amber-300 md:inline-flex">
                                                <span>Lanjut</span>
                                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </span>
                                        @else
                                            <span class="rounded-full bg-emerald-400/20 px-2 py-0.5 text-[10px] font-bold text-emerald-300">
                                                Tuntas
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-3 text-sm font-bold leading-snug text-white">
                                        {{ $tahap['title'] }}
                                    </h3>
                                    <p class="mt-1.5 text-[11px] leading-relaxed text-slate-300">
                                        {{ $tahap['desc'] }}
                                    </p>
                                </div>

                                <div class="mt-4 border-t border-white/10 pt-2.5">
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-blue-200">
                                        Role: {{ $roleAktif }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
