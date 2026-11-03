@props(['riwayat'])

<div class="space-y-4">
    @forelse ($riwayat as $item)
        <div class="relative border-l border-slate-200 pb-4 pl-5 last:pb-0">
            <span class="absolute -left-[5px] top-1.5 h-2.5 w-2.5 rounded-full bg-brand-500 ring-4 ring-white"></span>
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$item->status" />
                <span class="text-xs font-semibold text-slate-700">
                    {{ $item->actedBy?->name ?? 'Sistem' }}
                </span>
                <span class="text-[11px] text-slate-400">
                    {{ $item->acted_at?->translatedFormat('d F Y, H:i') ?? $item->created_at?->translatedFormat('d F Y, H:i') }}
                </span>
            </div>
            @if (filled($item->catatan))
                <p class="mt-2 rounded-xl bg-slate-50 px-3 py-2 text-xs leading-5 text-slate-600">
                    {{ $item->catatan }}
                </p>
            @endif
        </div>
    @empty
        <p class="text-xs text-slate-500">Belum ada riwayat persetujuan.</p>
    @endforelse
</div>
