@props([
    'module' => null,
    'title' => null,
    'eyebrow' => null,
    'compact' => false,
])

@php
    $semua = \App\Services\PanduanService::semuaPanduan();
    $panduan = ($module && isset($semua[$module]))
        ? $semua[$module]
        : \App\Services\PanduanService::untukHalamanSaatIni(request()->route()?->getName(), $title, $eyebrow);
@endphp

<div x-data="{ openGuide: false }" class="inline-flex items-center">
    <button
        type="button"
        x-on:click="openGuide = true"
        title="Panduan & Alur Penggunaan {{ $panduan['title'] }}"
        aria-label="Panduan & Alur Penggunaan {{ $panduan['title'] }}"
        @class([
            'transition duration-150 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500/30',
            'grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-200/70 hover:bg-amber-100 hover:text-amber-700' => ! $compact,
            'inline-flex items-center gap-1.5 rounded-xl bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 ring-1 ring-amber-200/70 hover:bg-amber-100' => $compact,
        ])
    >
        <x-icon name="info" class="h-[18px] w-[18px] shrink-0" />
        @if ($compact)
            <span>Lihat Popup Alur</span>
        @endif
    </button>

    <template x-teleport="body">
        <div
            x-cloak
            x-show="openGuide"
            x-transition.opacity
            x-on:keydown.escape.window="openGuide = false"
            class="fixed inset-0 z-[90] flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            aria-label="Panduan {{ $panduan['title'] }}"
        >
            <div
                x-show="openGuide"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                x-on:click.outside="openGuide = false"
                class="flex max-h-[90vh] w-full max-w-3xl flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl"
            >
                {{-- Header Modal --}}
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 bg-slate-50/60 px-6 py-5">
                    <div class="flex items-start gap-3.5">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-200/70">
                            <x-icon name="info" class="h-[18px] w-[18px]" />
                        </span>
                        <div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-amber-700 ring-1 ring-amber-200/60">
                                    Panduan &amp; Alur Halaman Ini
                                </span>
                                @if (! empty($panduan['current_location']))
                                    <span class="rounded-full bg-brand-50 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-brand-700 ring-1 ring-brand-200/60">
                                        {{ $panduan['current_location'] }}
                                    </span>
                                @endif
                                @foreach ($panduan['roles'] as $roleName)
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                                        {{ $roleName }}
                                    </span>
                                @endforeach
                            </div>
                            <h2 class="mt-1.5 text-lg font-extrabold text-slate-900 sm:text-xl">
                                {{ $panduan['title'] }}
                            </h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $panduan['subtitle'] }}
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        x-on:click="openGuide = false"
                        class="grid h-9 w-9 shrink-0 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tutup panduan"
                    >
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Body Modal --}}
                <div class="overflow-y-auto px-6 py-5 space-y-6">
                    {{-- Kondisi & Posisi Pengguna Saat Ini --}}
                    @if (! empty($panduan['condition_note']))
                        <div class="flex items-start gap-3 rounded-2xl border border-brand-200/80 bg-brand-50/70 p-4">
                            <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-lg bg-brand-600 text-white">
                                <x-icon name="shield-check" class="h-3.5 w-3.5" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-800">
                                    Kondisi Halaman &amp; Role Anda Saat Ini
                                </p>
                                <p class="mt-0.5 text-xs leading-relaxed text-brand-950">
                                    {{ $panduan['condition_note'] }}
                                </p>
                            </div>
                        </div>
                    @endif

                    {{-- Ringkasan --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tentang Halaman Ini</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-700">
                            {{ $panduan['summary'] }}
                        </p>
                    </div>

                    {{-- Flowchart Alur Kerja Fitur --}}
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                Flowchart Alur Kerja
                            </p>
                            <span class="text-[11px] text-slate-400">{{ count($panduan['flow']) }} Tahapan</span>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($panduan['flow'] as $f)
                                <div class="relative flex flex-col justify-between rounded-2xl border border-slate-200/90 bg-white p-3.5 shadow-xs">
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg bg-brand-600 text-[11px] font-extrabold text-white">
                                                {{ $f['step'] }}
                                            </span>
                                            @if (! $loop->last)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-brand-600">
                                                    <span>Lanjut</span>
                                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                                </span>
                                            @else
                                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-bold text-emerald-700">
                                                    Selesai
                                                </span>
                                            @endif
                                        </div>
                                        <h3 class="mt-2.5 text-xs font-bold text-slate-900">{{ $f['title'] }}</h3>
                                        <p class="mt-1 text-[11px] leading-relaxed text-slate-600">{{ $f['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Cara Penggunaan Langkah demi Langkah --}}
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-slate-800">
                            Cara Penggunaan (Langkah demi Langkah)
                        </p>
                        <ol class="mt-3 space-y-2.5">
                            @foreach ($panduan['steps'] as $no => $langkah)
                                <li class="flex items-start gap-3 rounded-xl border border-slate-100 bg-white p-3 shadow-xs">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-50 text-[11px] font-bold text-amber-700 ring-1 ring-amber-200/70">
                                        {{ $no + 1 }}
                                    </span>
                                    <span class="text-xs leading-relaxed text-slate-700">{{ $langkah }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    {{-- Tips Penting --}}
                    @if (! empty($panduan['tips']))
                        <div class="rounded-2xl border border-amber-200/80 bg-amber-50/60 p-4">
                            <p class="text-xs font-bold text-amber-900">Tips &amp; Catatan Penting</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-4 text-xs text-amber-900/90">
                                @foreach ($panduan['tips'] as $tip)
                                    <li>{{ $tip }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                {{-- Footer Modal --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 bg-slate-50 px-6 py-4">
                    <a
                        href="{{ route('panduan.index') }}#modul-{{ $panduan['key'] }}"
                        class="inline-flex items-center gap-2 text-xs font-bold text-brand-600 transition hover:text-brand-800"
                    >
                        <span>Buka Halaman Info Panduan Lengkap</span>
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>

                    <button
                        type="button"
                        x-on:click="openGuide = false"
                        class="sikat-btn-primary !py-2 !px-4 text-xs"
                    >
                        Mengerti, Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
