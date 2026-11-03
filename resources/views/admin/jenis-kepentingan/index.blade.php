<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Master Jenis Kepentingan"
            description="Kelola jenis kepentingan agenda. Jenis nonaktif tidak akan tampil pada dropdown agenda di tahap berikutnya."
            eyebrow="Master Data / Jenis Kepentingan"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.jenis-kepentingan.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Jenis
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.jenis-kepentingan.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="cari" value="Cari jenis kepentingan" />
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Cari nama jenis kepentingan..." />
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="search" class="h-4 w-4" />
                            Cari
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('admin.jenis-kepentingan.index') }}" class="sikat-btn-secondary" title="Atur ulang pencarian">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($jenisKepentingan->isEmpty())
                <x-empty-state
                    title="{{ $search !== '' ? 'Jenis kepentingan tidak ditemukan' : 'Belum ada jenis kepentingan' }}"
                    description="{{ $search !== '' ? 'Coba gunakan kata kunci lain.' : 'Tambahkan jenis kepentingan pertama untuk agenda kegiatan dan perjalanan dinas.' }}"
                    icon="tag"
                >
                    @if ($search === '')
                        <a href="{{ route('admin.jenis-kepentingan.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Jenis
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[660px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">Nama</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($jenisKepentingan as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="grid h-8 w-8 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                                <x-icon name="tag" class="h-4 w-4" />
                                            </span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $item->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span @class([
                                            'sikat-badge',
                                            'bg-emerald-50 text-emerald-700' => $item->is_active,
                                            'bg-slate-100 text-slate-500' => ! $item->is_active,
                                        ])>
                                            <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $item->is_active, 'bg-slate-400' => ! $item->is_active])></span>
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <form method="POST" action="{{ route('admin.jenis-kepentingan.toggle-status', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                    <x-icon name="power" class="h-3.5 w-3.5" />
                                                    {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <a href="{{ route('admin.jenis-kepentingan.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>

                                            <x-confirm-delete
                                                :action="route('admin.jenis-kepentingan.destroy', $item)"
                                                :title="'Hapus jenis '.$item->nama.'?'"
                                                message="Data jenis kepentingan akan dihapus permanen. Data yang sudah digunakan pada agenda tidak dapat dihapus."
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
                        Menampilkan <span class="font-semibold text-slate-700">{{ $jenisKepentingan->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $jenisKepentingan->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $jenisKepentingan->total() }}</span> jenis
                    </p>
                    {{ $jenisKepentingan->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
