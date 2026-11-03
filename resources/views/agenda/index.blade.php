<x-app-layout>
    @php
        $hasActiveFilter = $search !== '' || $bulan > 0 || $tahun > 0 || $kegiatanId > 0 || $statusLaporan !== '';
        $activeFilterCount = ($search !== '' ? 1 : 0)
            + ($bulan > 0 ? 1 : 0)
            + ($tahun > 0 ? 1 : 0)
            + ($kegiatanId > 0 ? 1 : 0)
            + ($statusLaporan !== '' ? 1 : 0);
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Agenda Saya"
            description="Catat dan kelola kegiatan atau perjalanan dinas Anda. Sistem mencegah bentrok agenda dan tanggal cuti."
            eyebrow="Agenda Saya"
        >
            <x-slot name="actions">
                <a href="{{ route('agenda.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Agenda</span>
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            {{-- Toolbar Pencarian & Penyaringan --}}
            <div class="border-b border-slate-100 bg-white p-4 sm:p-5">
                <form method="GET" action="{{ route('agenda.index') }}" class="space-y-3.5">
                    {{-- Baris 1: Pencarian Cepat & Tombol Aksi --}}
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="relative flex-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <x-text-input
                                id="cari"
                                name="cari"
                                type="search"
                                :value="$search"
                                class="w-full pl-10 pr-4 text-sm"
                                placeholder="Cari berdasarkan kegiatan, nomor surat tugas, tujuan..."
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit" class="sikat-btn-primary shrink-0">
                                <x-icon name="filter" class="h-4 w-4" />
                                <span>Terapkan</span>
                            </button>
                            @if ($hasActiveFilter)
                                <a href="{{ route('agenda.index') }}" class="sikat-btn-secondary shrink-0" title="Atur ulang filter">
                                    <x-icon name="refresh-cw" class="h-4 w-4 text-slate-400" />
                                    <span>Reset</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Baris 2: Dropdown Filter Terstruktur (4 Kolom Rata) --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <x-input-label for="filter-kegiatan" value="Kegiatan" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-kegiatan" name="kegiatan" class="mt-1.5 w-full text-xs">
                                <option value="">Semua kegiatan</option>
                                @foreach ($daftarKegiatanFilter as $kegiatanFilter)
                                    <option value="{{ $kegiatanFilter->id }}" @selected((int) $kegiatanId === $kegiatanFilter->id)>{{ $kegiatanFilter->nama }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-bulan" value="Bulan" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-bulan" name="bulan" class="mt-1.5 w-full text-xs">
                                <option value="">Semua bulan</option>
                                <x-bulan-options :selected="$bulan" />
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-tahun" value="Tahun" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-tahun" name="tahun" class="mt-1.5 w-full text-xs">
                                <option value="">Semua tahun</option>
                                <x-tahun-options :selected="$tahun" />
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-status-laporan" value="Status Laporan" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-status-laporan" name="status_laporan" class="mt-1.5 w-full text-xs">
                                <option value="">Semua status</option>
                                <option value="belum" @selected($statusLaporan === 'belum')>Belum Diisi</option>
                                <option value="sudah" @selected($statusLaporan === 'sudah')>Sudah Diisi</option>
                            </x-select-input>
                        </div>
                    </div>

                    {{-- Baris 3: Status Filter Aktif --}}
                    @if ($hasActiveFilter)
                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 text-xs text-slate-500">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                                    {{ $activeFilterCount }} Filter Aktif
                                </span>
                                <span class="text-slate-400">&bull;</span>
                                <span>Menampilkan agenda yang sesuai kriteria penyaringan</span>
                            </div>
                            <a href="{{ route('agenda.index') }}" class="font-medium text-brand-600 transition hover:text-brand-800 hover:underline">
                                Hapus Semua Filter
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            @if ($agenda->isEmpty())
                <x-empty-state
                    title="{{ $hasActiveFilter ? 'Agenda tidak ditemukan' : 'Belum ada agenda kegiatan' }}"
                    description="{{ $hasActiveFilter ? 'Ubah kata kunci atau atur ulang filter untuk menemukan agenda Anda.' : 'Tambahkan agenda untuk mencatat jadwal kegiatan atau perjalanan dinas Anda.' }}"
                    icon="clipboard-list"
                >
                    @if (! $hasActiveFilter)
                        <a href="{{ route('agenda.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Agenda
                        </a>
                    @else
                        <a href="{{ route('agenda.index') }}" class="sikat-btn-secondary">
                            <x-icon name="refresh-cw" class="h-4 w-4" />
                            Atur Ulang Filter
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[1150px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-200/80 bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                                <th scope="col" class="w-12 px-3 py-3.5 text-center">No.</th>
                                <th scope="col" class="min-w-[240px] px-4 py-3.5">Kegiatan</th>
                                <th scope="col" class="min-w-[160px] whitespace-nowrap px-4 py-3.5">Tanggal Pelaksanaan</th>
                                <th scope="col" class="min-w-[140px] whitespace-nowrap px-4 py-3.5">Jenis Kepentingan</th>
                                <th scope="col" class="min-w-[170px] px-4 py-3.5">Tujuan</th>
                                <th scope="col" class="min-w-[170px] whitespace-nowrap px-4 py-3.5">Nomor Surat Tugas</th>
                                <th scope="col" class="min-w-[130px] whitespace-nowrap px-4 py-3.5 text-center">Status Laporan</th>
                                <th scope="col" class="min-w-[110px] whitespace-nowrap px-4 py-3.5 text-center">Dokumentasi</th>
                                <th scope="col" class="sticky right-0 z-20 min-w-[140px] whitespace-nowrap border-l border-slate-200/80 bg-slate-50 px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($agenda as $item)
                                <tr class="group transition-colors hover:bg-slate-50/70">
                                    {{-- No --}}
                                    <td class="w-12 whitespace-nowrap px-3 py-4 text-center text-xs font-semibold text-slate-400">
                                        {{ $agenda->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Kegiatan --}}
                                    <td class="min-w-[240px] px-4 py-4">
                                        <div class="flex items-start gap-3">
                                            <span class="mt-1 h-7 w-1 shrink-0 rounded-full" style="background-color: {{ $item->kegiatan->warna }}"></span>
                                            <div class="min-w-0">
                                                <a href="{{ route('agenda.show', $item) }}" class="text-xs font-bold leading-5 text-slate-900 transition hover:text-brand-600 line-clamp-2">
                                                    {{ $item->kegiatan->nama }}
                                                </a>
                                                <p class="mt-0.5 text-[11px] text-slate-400">
                                                    {{ $item->kegiatan->tim->nama }} &bull; <span class="font-mono text-slate-500">{{ $item->kegiatan->kodeLabel() }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Tanggal Pelaksanaan --}}
                                    <td class="min-w-[160px] whitespace-nowrap px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-slate-100 text-slate-500">
                                                <x-icon name="calendar" class="h-3.5 w-3.5" />
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800">{{ $item->tanggalLabel() }}</p>
                                                <p class="text-[11px] text-slate-400">{{ $item->durasiHari() }} hari kerja</p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Jenis Kepentingan --}}
                                    <td class="min-w-[140px] whitespace-nowrap px-4 py-4">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-700">
                                            {{ $item->jenisKepentingan->nama }}
                                        </span>
                                    </td>

                                    {{-- Tujuan --}}
                                    <td class="min-w-[170px] px-4 py-4">
                                        <div class="flex items-start gap-1.5 text-xs text-slate-600">
                                            <x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                                            <span class="line-clamp-2 leading-relaxed">{{ $item->tujuanLabel() }}</span>
                                        </div>
                                    </td>

                                    {{-- Nomor Surat Tugas --}}
                                    <td class="min-w-[170px] whitespace-nowrap px-4 py-4">
                                        @if ($item->no_surat_tugas)
                                            <span class="inline-flex items-center rounded-md border border-slate-200/80 bg-slate-50 px-2 py-0.5 font-mono text-[11px] font-medium text-slate-700">
                                                {{ $item->no_surat_tugas }}
                                            </span>
                                        @else
                                            <span class="text-xs font-mono text-slate-300">—</span>
                                        @endif
                                    </td>

                                    {{-- Status Laporan --}}
                                    <td class="min-w-[130px] whitespace-nowrap px-4 py-4 text-center">
                                        @if ($item->sudahAdaLaporan())
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Sudah Diisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                Belum Diisi
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Dokumentasi --}}
                                    <td class="min-w-[110px] whitespace-nowrap px-4 py-4 text-center">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200/80 bg-slate-50/80 px-2 py-1 text-[11px] font-medium text-slate-600">
                                            <x-icon name="file-text" class="h-3 w-3 text-slate-400" />
                                            {{ $item->dokumentasi_count }} file
                                        </span>
                                    </td>

                                    {{-- Aksi (Sticky Column) --}}
                                    <td class="sticky right-0 z-10 min-w-[140px] whitespace-nowrap border-l border-slate-100 bg-white px-4 py-4 shadow-[-8px_0_12px_-12px_rgba(15,23,42,0.25)] transition-colors group-hover:bg-slate-50/70">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('agenda.show', $item) }}" class="inline-flex h-8 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700" title="Lihat detail agenda">
                                                <x-icon name="eye" class="h-3.5 w-3.5" />
                                                <span>Detail</span>
                                            </a>
                                            <a href="{{ route('agenda.edit', $item) }}" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700" title="Ubah agenda" aria-label="Ubah agenda {{ $item->kegiatan->nama }}">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                            </a>
                                            <x-confirm-delete
                                                :action="route('agenda.destroy', $item)"
                                                :title="'Hapus agenda '.$item->kegiatan->nama.'?'"
                                                message="Agenda beserta seluruh dokumentasinya akan dihapus."
                                                label=""
                                            />
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Footer --}}
                <div class="flex flex-col gap-3 border-t border-slate-100 bg-slate-50/40 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $agenda->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $agenda->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $agenda->total() }}</span> agenda
                    </p>
                    {{ $agenda->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
