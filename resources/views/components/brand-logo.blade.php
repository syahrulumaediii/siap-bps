@props(['light' => false, 'compact' => false])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <span @class([
        'relative grid h-11 w-11 shrink-0 place-items-center rounded-2xl shadow-lg',
        'bg-white/10 text-white ring-1 ring-white/15 shadow-slate-950/20' => $light,
        'bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-brand-600/25' => ! $light,
    ])>
        <x-icon name="calendar-days" class="h-[22px] w-[22px]" />
        <span class="absolute -right-1 -top-1 grid h-4 w-4 place-items-center rounded-full bg-emerald-400 ring-2 ring-white">
            <x-icon name="check" class="h-2.5 w-2.5 text-emerald-950" />
        </span>
    </span>

    <span class="min-w-0">
        <span class="flex items-center gap-2">
            <span @class([
                'text-[21px] font-extrabold tracking-[-0.04em]',
                'text-white' => $light,
                'text-slate-900' => ! $light,
            ])>SiKAT</span>

            @if (! $compact)
                <span @class([
                    'rounded-full px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.14em]',
                    'bg-white/10 text-brand-100 ring-1 ring-white/10' => $light,
                    'bg-brand-50 text-brand-700 ring-1 ring-brand-100' => ! $light,
                ])>BPS</span>
            @endif
        </span>

        @if (! $compact)
            <span @class([
                'mt-0.5 block max-w-[180px] text-[10px] font-medium leading-[1.25]',
                'text-blue-100/70' => $light,
                'text-slate-500' => ! $light,
            ])>Sistem Informasi Kalender Aktivitas Terpadu</span>
        @endif
    </span>
</div>
