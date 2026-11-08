<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Master Kecamatan"
            description="Kelola daftar kecamatan tujuan perjalanan dinas beserta standar biaya/rate transport PP sesuai Keputusan KPA BPS Kabupaten Cirebon."
            eyebrow="Master Data / Kecamatan"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.kecamatan.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Kecamatan
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.kecamatan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="cari" value="Cari kecamatan" />
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Cari kode atau nama kecamatan..." />
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="search" class="h-4 w-4" />
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('admin.kecamatan.index') }}" class="sikat-btn-secondary" title="Atur ulang pencarian">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($kecamatan->isEmpty())
                <x-empty-state
                    title="{{ $search !== '' ? 'Kecamatan tidak ditemukan' : 'Belum ada data kecamatan' }}"
                    description="{{ $search !== '' ? 'Coba gunakan kode atau nama kecamatan lain.' : 'Tambahkan kecamatan pertama untuk melengkapi master tujuan perjalanan dinas.' }}"
                    icon="map-pin"
                >
                    @if ($search === '')
                        <a href="{{ route('admin.kecamatan.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Kecamatan
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[640px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">Kode</th>
                                <th class="px-5 py-3.5">Nama Kecamatan / Tujuan</th>
                                <th class="px-5 py-3.5">Standar Biaya Transport (PP)</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kecamatan as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex min-w-[48px] justify-center rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold tracking-[0.12em] text-slate-700">
                                            {{ $item->kode }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                                <x-icon name="map-pin" class="h-4 w-4" />
                                            </span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $item->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700 ring-1 ring-emerald-600/20">
                                            <span>{{ $item->nilaiTransportFormatted() }}</span>
                                            <span class="text-[10px] font-medium text-emerald-600/70">/ PP</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.kecamatan.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>
                                            <x-confirm-delete
                                                :action="route('admin.kecamatan.destroy', $item)"
                                                :title="'Hapus kecamatan '.$item->nama.'?'"
                                                message="Data kecamatan akan dihapus permanen. Data yang sudah digunakan pada agenda tidak dapat dihapus."
                                            />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $kecamatan->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $kecamatan->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $kecamatan->total() }}</span> kecamatan
                    </p>
                    {{ $kecamatan->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
