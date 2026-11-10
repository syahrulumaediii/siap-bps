@props(['title', 'description' => null, 'eyebrow' => 'Master Data', 'guideModule' => null])

<div class="flex flex-col gap-3">
    <div class="flex flex-wrap items-center gap-2 text-[11px] font-medium text-slate-400">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="transition hover:text-brand-600">Dashboard</a>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-slate-500">{{ $eyebrow }}</span>
    </div>

    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
        <div class="min-w-0 sm:min-w-[280px]">
            <h1 class="text-2xl font-extrabold leading-tight tracking-[-0.035em] text-slate-950 sm:text-3xl">{{ $title }}</h1>

            @if ($description)
                <p class="mt-1.5 max-w-xl text-sm leading-6 text-slate-500">{{ $description }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2.5 md:justify-end">
            <x-feature-guide-button :module="$guideModule" :title="$title" :eyebrow="$eyebrow" />
            @isset($actions)
                {{ $actions }}
            @endisset
        </div>
    </div>
</div>
