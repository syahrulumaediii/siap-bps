<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Data Cuti Pegawai"
            description="Kelola cuti seluruh pegawai. Sistem mencegah cuti yang beririsan dengan agenda atau cuti lain."
            eyebrow="Data Cuti"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.cuti.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Cuti
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.cuti.index') }}" class="flex flex-col gap-3 2xl:flex-row 2xl:items-end">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <x-input-label for="cari" value="Cari cuti" />
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Nama pegawai atau NIP..." />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="filter-jenis-cuti" value="Jenis Cuti" />
                            <x-select-input id="filter-jenis-cuti" name="jenis_cuti" class="mt-2">
                                <option value="">Semua jenis</option>
                                @foreach ($daftarJenisCuti as $jenis)
                                    <option value="{{ $jenis }}" @selected($jenisCuti === $jenis)>{{ $jenis }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-bulan" value="Bulan" />
                            <x-select-input id="filter-bulan" name="bulan" class="mt-2">
                                <option value="">Semua bulan</option>
                                <x-bulan-options :selected="$bulan" />
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-tahun" value="Tahun" />
                            <x-select-input id="filter-tahun" name="tahun" class="mt-2">
                                <option value="">Semua tahun</option>
                                <x-tahun-options :selected="$tahun" />
                            </x-select-input>
                        </div>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="filter" class="h-4 w-4" />
                            Terapkan
                        </button>
                        @if ($search !== '' || $jenisCuti !== '' || $bulan > 0 || $tahun > 0)
                            <a href="{{ route('admin.cuti.index') }}" class="sikat-btn-secondary" title="Atur ulang filter">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($cuti->isEmpty())
                <x-empty-state
                    title="{{ $search !== '' || $jenisCuti !== '' || $bulan > 0 || $tahun > 0 ? 'Data cuti tidak ditemukan' : 'Belum ada data cuti' }}"
                    description="{{ $search !== '' || $jenisCuti !== '' || $bulan > 0 || $tahun > 0 ? 'Ubah kata kunci atau filter untuk menemukan data cuti.' : 'Tambahkan data cuti pertama untuk mencatat cuti pegawai.' }}"
                    icon="calendar-off"
                >
                    @if ($search === '' && $jenisCuti === '' && $bulan === 0 && $tahun === 0)
                        <a href="{{ route('admin.cuti.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Cuti
                        </a>
                    @else
                        <a href="{{ route('admin.cuti.index') }}" class="sikat-btn-secondary">Atur Ulang Filter</a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[1260px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-4 py-3.5">No.</th>
                                <th class="px-4 py-3.5">Nama Pegawai</th>
                                <th class="px-4 py-3.5">NIP</th>
                                <th class="px-4 py-3.5">Jenis Cuti</th>
                                <th class="px-4 py-3.5">Tanggal Mulai</th>
                                <th class="px-4 py-3.5">Tanggal Selesai</th>
                                <th class="px-4 py-3.5">Durasi</th>
                                <th class="px-4 py-3.5">Keterangan</th>
                                <th class="px-4 py-3.5">Dibuat Oleh</th>
                                <th class="sticky right-0 z-20 border-l border-slate-200/70 bg-slate-50 px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($cuti as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-400">{{ $cuti->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex min-w-[190px] items-center gap-2.5">
                                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-slate-100 text-[10px] font-bold text-slate-600">
                                                {{ $item->user->initials() }}
                                            </span>
                                            <span class="max-w-[180px] truncate text-xs font-semibold text-slate-800">{{ $item->user->name }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-mono text-[11px] text-slate-600">{{ $item->user->nip }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span class="sikat-badge bg-brand-50 text-brand-700">{{ $item->jenis_cuti }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs font-medium text-slate-700">{{ $item->tanggal_mulai->translatedFormat('d F Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs font-medium text-slate-700">{{ $item->tanggal_selesai->translatedFormat('d F Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span class="sikat-badge bg-slate-100 text-slate-600">{{ $item->durasiHari() }} hari</span>
                                    </td>
                                    <td class="max-w-[230px] px-4 py-4 text-xs leading-5 text-slate-500" title="{{ $item->keterangan }}">
                                        <span class="line-clamp-2">{{ $item->keterangan ?: '—' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-500">{{ $item->createdBy?->name ?? '—' }}</td>
                                    <td class="sticky right-0 z-10 border-l border-slate-100 bg-white px-4 py-4 shadow-[-10px_0_15px_-15px_rgba(15,23,42,0.35)]">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.cuti.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>
                                            <x-confirm-delete
                                                :action="route('admin.cuti.destroy', $item)"
                                                :title="'Hapus cuti '.$item->user->name.'?'"
                                                message="Data cuti akan dihapus permanen. Tindakan ini tidak dapat dibatalkan."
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
                        Menampilkan <span class="font-semibold text-slate-700">{{ $cuti->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $cuti->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $cuti->total() }}</span> cuti
                    </p>
                    {{ $cuti->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
