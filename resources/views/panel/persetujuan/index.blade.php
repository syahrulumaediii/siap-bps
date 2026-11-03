<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Persetujuan Dokumen"
            description="Riwayat dan antrean persetujuan agenda, SPPD, SPJ, dan surat."
            eyebrow="Panel / Persetujuan"
        >
            <x-slot name="actions">
                <a href="{{ route('panel.dashboard') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Dashboard
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('panel.persetujuan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="modul" value="Modul" />
                        <x-select-input id="modul" name="modul" class="mt-2">
                            <option value="">Semua modul</option>
                            @foreach ($daftarModul as $itemModul)
                                <option value="{{ $itemModul }}" @selected($modul === $itemModul)>{{ ucfirst($itemModul) }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div class="flex-1">
                        <x-input-label for="status" value="Status" />
                        <x-select-input id="status" name="status" class="mt-2">
                            <option value="">Semua status</option>
                            @foreach ($daftarStatus as $itemStatus)
                                <option value="{{ $itemStatus->value }}" @selected($status === $itemStatus->value)>{{ $itemStatus->label() }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <button type="submit" class="sikat-btn-primary">Terapkan</button>
                    @if ($modul !== '' || $status !== '')
                        <a href="{{ route('panel.persetujuan.index') }}" class="sikat-btn-secondary">Reset</a>
                    @endif
                </form>
            </div>

            @if ($riwayat->isEmpty())
                <x-empty-state title="Belum ada riwayat" description="Belum ada dokumen yang diajukan atau ditindaklanjuti." icon="clipboard-list" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Modul</th>
                                <th class="px-5 py-3">Dokumen</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Oleh</th>
                                <th class="px-5 py-3">Catatan</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($riwayat as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">
                                        {{ $item->acted_at?->translatedFormat('d M Y, H:i') ?? $item->created_at?->translatedFormat('d M Y, H:i') }}
                                    </td>
                                    <td class="px-5 py-3 text-xs font-semibold text-slate-700">{{ ucfirst($item->modul) }}</td>
                                    <td class="px-5 py-3 text-xs text-slate-600">#{{ $item->reference_id }}</td>
                                    <td class="px-5 py-3"><x-status-badge :status="$item->status" /></td>
                                    <td class="px-5 py-3 text-xs text-slate-600">{{ $item->actedBy?->name ?? 'Sistem' }}</td>
                                    <td class="max-w-[220px] truncate px-5 py-3 text-xs text-slate-500" title="{{ $item->catatan }}">{{ $item->catatan ?: '—' }}</td>
                                    <td class="px-5 py-3 text-right">
                                        @if (in_array($item->modul, ['agenda', 'sppd'], true))
                                            <a href="{{ route('panel.persetujuan.show', [$item->modul, $item->reference_id]) }}" class="sikat-btn-secondary !px-3 !py-1.5 text-[11px]">
                                                Lihat
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $riwayat->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
