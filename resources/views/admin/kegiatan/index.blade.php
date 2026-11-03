<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Master Kegiatan"
            description="Kelola kegiatan tahunan, tim pelaksana, ketua tim, periode, dan warna kegiatan untuk kalender."
            eyebrow="Master Data / Kegiatan"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.kegiatan.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Kegiatan
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex flex-col gap-3 2xl:flex-row 2xl:items-end">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <x-input-label for="cari" value="Cari kegiatan" />
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Kode atau nama kegiatan..." />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="filter-tim" value="Tim" />
                            <x-select-input id="filter-tim" name="tim" class="mt-2">
                                <option value="">Semua tim</option>
                                @foreach ($daftarTim as $timOption)
                                    <option value="{{ $timOption->id }}" @selected($timId === $timOption->id)>{{ $timOption->nama }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-tahun" value="Tahun" />
                            <x-select-input id="filter-tahun" name="tahun" class="mt-2">
                                <option value="">Semua tahun</option>
                                @foreach ($tahunOptions as $tahunOption)
                                    <option value="{{ $tahunOption }}" @selected($tahun === (int) $tahunOption)>{{ $tahunOption }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-status" value="Status" />
                            <x-select-input id="filter-status" name="status" class="mt-2">
                                <option value="">Semua status</option>
                                <option value="aktif" @selected($statusAktif === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected($statusAktif === 'nonaktif')>Nonaktif</option>
                            </x-select-input>
                        </div>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="filter" class="h-4 w-4" />
                            Terapkan
                        </button>
                        @if ($search !== '' || $timId > 0 || $tahun > 0 || $statusAktif !== '')
                            <a href="{{ route('admin.kegiatan.index') }}" class="sikat-btn-secondary" title="Atur ulang filter">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($kegiatan->isEmpty())
                <x-empty-state
                    title="Kegiatan tidak ditemukan"
                    description="Ubah kata kunci atau filter untuk menemukan data kegiatan."
                    icon="activity"
                >
                    @if ($search === '' && $timId === 0 && $tahun === 0 && $statusAktif === '')
                        <a href="{{ route('admin.kegiatan.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Kegiatan
                        </a>
                    @else
                        <a href="{{ route('admin.kegiatan.index') }}" class="sikat-btn-secondary">Atur Ulang Filter</a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[1220px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">Kode</th>
                                <th class="px-5 py-3.5">Nama Kegiatan</th>
                                <th class="px-5 py-3.5">Tim</th>
                                <th class="px-5 py-3.5">Ketua Tim</th>
                                <th class="px-5 py-3.5">Tahun</th>
                                <th class="px-5 py-3.5">Periode Pelaksanaan</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="sticky right-0 z-20 border-l border-slate-200/70 bg-slate-50 px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($kegiatan as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex min-w-[46px] justify-center rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold text-slate-700">
                                            {{ $item->kodeLabel() }}
                                        </span>
                                    </td>
                                    <td class="max-w-[300px] px-5 py-4">
                                        <div class="flex items-start gap-3">
                                            <span class="mt-1 h-8 w-1.5 shrink-0 rounded-full" style="background-color: {{ $item->warna }}"></span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold leading-5 text-slate-900">{{ $item->nama }}</p>
                                                @if ($item->jadwal_teks)
                                                    <p class="mt-1 flex items-start gap-1.5 text-[11px] leading-4 text-slate-400">
                                                        <x-icon name="clock" class="mt-0.5 h-3 w-3 shrink-0" />
                                                        <span>{{ $item->jadwal_teks }}</span>
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                                            <span class="h-2 w-2 rounded-full" style="background-color: {{ $item->tim->warna }}"></span>
                                            {{ $item->tim->nama }}
                                        </span>
                                    </td>
                                    <td class="max-w-[190px] px-5 py-4">
                                        @if ($item->ketuaTim)
                                            <div>
                                                <p class="truncate text-xs font-semibold text-slate-700">{{ $item->ketuaTim->name }}</p>
                                                <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $item->ketuaTim->nip }}</p>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs font-semibold text-slate-600">{{ $item->tahun }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-start gap-2 text-xs leading-5 text-slate-600">
                                            <x-icon name="calendar" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                                            <span>{{ $item->periodeLabel() }}</span>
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
                                    <td class="sticky right-0 z-10 border-l border-slate-100 bg-white px-5 py-4 shadow-[-10px_0_15px_-15px_rgba(15,23,42,0.35)]">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.kegiatan.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>

                                            <form method="POST" action="{{ route('admin.kegiatan.toggle-status', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700" title="{{ $item->is_active ? 'Nonaktifkan kegiatan' : 'Aktifkan kegiatan' }}" aria-label="{{ $item->is_active ? 'Nonaktifkan kegiatan '.$item->nama : 'Aktifkan kegiatan '.$item->nama }}">
                                                    <x-icon name="power" class="h-3.5 w-3.5" />
                                                </button>
                                            </form>

                                            <x-confirm-delete
                                                :action="route('admin.kegiatan.destroy', $item)"
                                                :title="'Hapus kegiatan '.$item->nama.'?'"
                                                message="Kegiatan akan dihapus menggunakan soft delete. Riwayat relasi tetap tersimpan."
                                                label=""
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
                        Menampilkan <span class="font-semibold text-slate-700">{{ $kegiatan->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $kegiatan->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $kegiatan->total() }}</span> kegiatan
                    </p>
                    {{ $kegiatan->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
