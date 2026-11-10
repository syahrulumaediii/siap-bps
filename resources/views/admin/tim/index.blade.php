<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Master Tim"
            description="Kelola tim atau seksi BPS beserta warna identitasnya. Tim yang masih digunakan tidak dapat dihapus."
            eyebrow="Master Data / Tim"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.tim.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Tim
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.tim.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="cari" value="Cari tim" />
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Cari kode atau nama tim..." />
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="search" class="h-4 w-4" />
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('admin.tim.index') }}" class="sikat-btn-secondary" title="Atur ulang pencarian">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($tim->isEmpty())
                <x-empty-state
                    title="{{ $search !== '' ? 'Tim tidak ditemukan' : 'Belum ada data tim' }}"
                    description="{{ $search !== '' ? 'Coba gunakan kata kunci lain atau atur ulang pencarian.' : 'Tambahkan tim pertama untuk mulai mengelompokkan pegawai dan kegiatan.' }}"
                    icon="layers"
                >
                    @if ($search === '')
                        <a href="{{ route('admin.tim.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Tim
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[820px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">Kode</th>
                                <th class="px-5 py-3.5">Nama Tim</th>
                                <th class="px-5 py-3.5">Kepala Tim</th>
                                <th class="px-5 py-3.5">Warna</th>
                                <th class="px-5 py-3.5">Keterangan</th>
                                <th class="px-5 py-3.5">Relasi</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($tim as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="rounded-lg bg-slate-100 px-2 py-1 font-mono text-[11px] font-semibold text-slate-600">{{ $item->kode }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="h-8 w-1.5 shrink-0 rounded-full" style="background-color: {{ $item->warna }}"></span>
                                            <div>
                                                <p class="text-sm font-semibold text-slate-900">{{ $item->nama }}</p>
                                                <p class="mt-0.5 text-[11px] text-slate-400">Dibuat {{ $item->created_at->translatedFormat('d F Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($item->kepalaTim)
                                            <div class="flex items-center gap-2.5">
                                                <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-brand-50 text-[10px] font-bold text-brand-700 ring-1 ring-brand-200/60">
                                                    {{ $item->kepalaTim->initials() }}
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="text-xs font-semibold text-slate-800">{{ $item->kepalaTim->name }}</p>
                                                    <p class="font-mono text-[10px] text-slate-400">NIP {{ $item->kepalaTim->nip }}</p>
                                                </div>
                                            </div>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-dashed border-slate-200 px-2.5 py-1 text-[11px] text-slate-400">
                                                <span class="h-1.5 w-1.5 rounded-full bg-slate-300"></span>
                                                Belum ditentukan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5">
                                            <span class="h-4 w-4 rounded-md ring-1 ring-black/5" style="background-color: {{ $item->warna }}"></span>
                                            <span class="font-mono text-[11px] font-semibold text-slate-600">{{ $item->warna }}</span>
                                        </div>
                                    </td>
                                    <td class="max-w-[240px] px-5 py-4 text-xs leading-5 text-slate-500">
                                        {{ $item->keterangan ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex flex-wrap gap-1.5 text-[11px]">
                                            <span class="sikat-badge bg-slate-100 text-slate-600">{{ $item->users_count }} pegawai</span>
                                            <span class="sikat-badge bg-slate-100 text-slate-600">{{ $item->kegiatan_count }} kegiatan</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.tim.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>

                                            <x-confirm-delete
                                                :action="route('admin.tim.destroy', $item)"
                                                :title="'Hapus tim '.$item->nama.'?'"
                                                message="Data tim akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
                                                :disabled="$item->users_count > 0 || $item->kegiatan_count > 0"
                                                reason="Tim tidak dapat dihapus karena masih digunakan oleh pegawai atau kegiatan."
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
                        Menampilkan <span class="font-semibold text-slate-700">{{ $tim->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $tim->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $tim->total() }}</span> tim
                    </p>
                    {{ $tim->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
