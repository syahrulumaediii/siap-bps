@php
    $items = $items ?? [];
@endphp

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
    @foreach ($items as $item)
        <div class="sikat-card p-4">
            <div class="flex items-start justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">{{ $item['label'] }}</p>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg ring-1 {{ $item['accent'] ?? 'bg-brand-50 text-brand-600 ring-brand-100' }}">
                    <x-icon :name="$item['icon'] ?? 'chart-bar'" class="h-4 w-4" />
                </span>
            </div>
            <p class="mt-3 text-2xl font-extrabold tracking-[-0.035em] text-slate-950">{{ $item['value'] }}</p>
            @if (filled($item['description'] ?? null))
                <p class="mt-1 text-[11px] leading-4 text-slate-500">{{ $item['description'] }}</p>
            @endif
        </div>
    @endforeach
</div>
