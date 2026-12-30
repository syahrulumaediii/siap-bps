@props(['light' => false, 'compact' => false])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <span @class([
        'relative grid h-11 w-11 shrink-0 place-items-center overflow-hidden rounded-xl p-1',
        'bg-white/95 shadow-lg shadow-slate-950/20 ring-1 ring-white/20' => $light,
        'bg-white shadow-sm ring-1 ring-slate-200/80' => ! $light,
    ])>
        <img
            src="{{ asset('images/logo-bps.png') }}"
            alt="Logo BPS"
            class="h-full w-full object-contain"
        >
    </span>

    <span class="min-w-0">
        <span class="flex items-center gap-2">
            <span @class([
                'text-[21px] font-extrabold tracking-[-0.04em]',
                'text-white' => $light,
                'text-slate-900' => ! $light,
            ])>SIAP</span>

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
            ])>Sistem Informasi Agenda Pegawai</span>
        @endif
    </span>
</div>
