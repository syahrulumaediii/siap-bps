<x-app-layout>
    @php
        $hasActiveFilter = $search !== '' || $pegawaiId > 0 || $timId > 0 || $kegiatanId > 0 || $jenisKepentinganId > 0 || $bulan > 0 || $tahun > 0 || $statusLaporan !== '';
        $activeFilterCount = ($search !== '' ? 1 : 0)
            + ($pegawaiId > 0 ? 1 : 0)
            + ($timId > 0 ? 1 : 0)
            + ($kegiatanId > 0 ? 1 : 0)
            + ($jenisKepentinganId > 0 ? 1 : 0)
            + ($bulan > 0 ? 1 : 0)
            + ($tahun > 0 ? 1 : 0)
            + ($statusLaporan !== '' ? 1 : 0);
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Manajemen Agenda Pegawai"
            description="Pantau dan kelola agenda kegiatan serta perjalanan dinas seluruh pegawai."
            eyebrow="Manajemen Agenda"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.agenda.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Agenda</span>
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden" x-data="{ detail: null }" x-on:keydown.escape.window="detail = null">
            {{-- Toolbar Pencarian & Penyaringan --}}
            <div class="border-b border-slate-100 bg-white p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.agenda.index') }}" class="space-y-3.5">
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
                                placeholder="Cari pegawai, NIP, kegiatan, nomor surat tugas, tujuan..."
                            />
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit" class="sikat-btn-primary shrink-0">
                                <x-icon name="filter" class="h-4 w-4" />
                                <span>Terapkan</span>
                            </button>
                            @if ($hasActiveFilter)
                                <a href="{{ route('admin.agenda.index') }}" class="sikat-btn-secondary shrink-0" title="Atur ulang filter">
                                    <x-icon name="refresh-cw" class="h-4 w-4 text-slate-400" />
                                    <span>Reset</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Baris 2: Dropdown Filter Terstruktur --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        <div>
                            <x-input-label for="filter-pegawai" value="Pegawai" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-pegawai" name="pegawai" class="mt-1.5 w-full text-xs">
                                <option value="">Semua pegawai</option>
                                @foreach ($daftarPegawaiFilter as $pegawaiFilter)
                                    <option value="{{ $pegawaiFilter->id }}" @selected($pegawaiId === $pegawaiFilter->id)>{{ $pegawaiFilter->name }} - {{ $pegawaiFilter->nip }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-tim" value="Tim Kerja" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-tim" name="tim" class="mt-1.5 w-full text-xs">
                                <option value="">Semua tim</option>
                                @foreach ($daftarTimFilter as $timFilter)
                                    <option value="{{ $timFilter->id }}" @selected($timId === $timFilter->id)>{{ $timFilter->nama }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-kegiatan" value="Kegiatan" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-kegiatan" name="kegiatan" class="mt-1.5 w-full text-xs">
                                <option value="">Semua kegiatan</option>
                                @foreach ($daftarKegiatanFilter as $kegiatanFilter)
                                    <option value="{{ $kegiatanFilter->id }}" @selected($kegiatanId === $kegiatanFilter->id)>{{ $kegiatanFilter->nama }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-jenis" value="Jenis Kepentingan" class="text-[11px] font-semibold uppercase tracking-wider text-slate-500" />
                            <x-select-input id="filter-jenis" name="jenis_kepentingan" class="mt-1.5 w-full text-xs">
                                <option value="">Semua jenis</option>
                                @foreach ($daftarJenisKepentinganFilter as $jenisFilter)
                                    <option value="{{ $jenisFilter->id }}" @selected($jenisKepentinganId === $jenisFilter->id)>{{ $jenisFilter->nama }}</option>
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
                                <span>Menampilkan agenda pegawai yang sesuai kriteria penyaringan</span>
                            </div>
                            <a href="{{ route('admin.agenda.index') }}" class="font-medium text-brand-600 transition hover:text-brand-800 hover:underline">
                                Hapus Semua Filter
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            @if ($agenda->isEmpty())
                <x-empty-state
                    title="{{ $hasActiveFilter ? 'Agenda tidak ditemukan' : 'Belum ada data agenda' }}"
                    description="{{ $hasActiveFilter ? 'Ubah kata kunci atau atur ulang filter untuk menemukan agenda pegawai.' : 'Tambahkan agenda untuk mencatat jadwal kegiatan atau perjalanan dinas pegawai.' }}"
                    icon="clipboard-list"
                >
                    @if (! $hasActiveFilter)
                        <a href="{{ route('admin.agenda.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Agenda
                        </a>
                    @else
                        <a href="{{ route('admin.agenda.index') }}" class="sikat-btn-secondary">
                            <x-icon name="refresh-cw" class="h-4 w-4" />
                            Atur Ulang Filter
                        </a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1040px] text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/60 text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                                <th scope="col" class="w-12 py-3 pl-5 pr-2 text-center">#</th>
                                <th scope="col" class="px-4 py-3">Pegawai</th>
                                <th scope="col" class="px-4 py-3">Kegiatan</th>
                                <th scope="col" class="px-4 py-3">Pelaksanaan</th>
                                <th scope="col" class="px-4 py-3">Tujuan &amp; Surat Tugas</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="sticky right-0 z-20 w-[120px] bg-slate-50 py-3 pl-3 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($agenda as $item)
                                @php
                                    $detailData = [
                                        'kegiatan' => $item->kegiatan->nama,
                                        'warna' => $item->kegiatan->warna,
                                        'timKegiatan' => $item->kegiatan->tim->nama,
                                        'jenis' => $item->jenisKepentingan->nama,
                                        'pegawai' => $item->user->name,
                                        'nip' => $item->user->nip,
                                        'inisial' => $item->user->initials(),
                                        'warnaTim' => $item->user->tim?->warna ?? '#94A3B8',
                                        'timPegawai' => $item->user->tim?->nama,
                                        'tanggal' => $item->tanggalLabel(),
                                        'durasi' => $item->durasiHari(),
                                        'tujuan' => $item->tujuanLabel(),
                                        'noSt' => $item->no_surat_tugas,
                                        'keterangan' => $item->keterangan,
                                        'laporan' => $item->laporan,
                                        'sudahLaporan' => $item->sudahAdaLaporan(),
                                        'dokumentasi' => $item->dokumentasi_count,
                                        'urlDetail' => route('admin.agenda.show', $item),
                                        'urlEdit' => route('admin.agenda.edit', $item),
                                    ];
                                @endphp
                                <tr class="group transition-colors hover:bg-slate-50">
                                    {{-- No --}}
                                    <td class="py-4 pl-5 pr-2 text-center align-top text-xs font-medium tabular-nums text-slate-400">
                                        {{ $agenda->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Pegawai: nama, NIP, tim --}}
                                    <td class="px-4 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            <span
                                                class="grid h-9 w-9 shrink-0 place-items-center rounded-full text-[11px] font-bold text-white shadow-sm"
                                                style="background-color: {{ $item->user->tim?->warna ?? '#94A3B8' }}"
                                            >
                                                {{ $item->user->initials() }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="max-w-[220px] truncate text-sm font-semibold text-slate-800" title="{{ $item->user->name }}">
                                                    {{ $item->user->name }}
                                                </p>
                                                <p class="mt-0.5 font-mono text-[11px] text-slate-400">{{ $item->user->nip }}</p>
                                                @if ($item->user->tim)
                                                    <p class="mt-1 inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                                                        <span class="h-1.5 w-1.5 rounded-full" style="background-color: {{ $item->user->tim->warna }}"></span>
                                                        {{ $item->user->tim->nama }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kegiatan --}}
                                    <td class="px-4 py-4 align-top">
                                        <div class="flex items-start gap-2.5">
                                            <span class="mt-1 h-8 w-1 shrink-0 rounded-full" style="background-color: {{ $item->kegiatan->warna }}"></span>
                                            <div class="min-w-0 max-w-[260px]">
                                                <button
                                                    type="button"
                                                    class="line-clamp-2 text-left text-sm font-semibold leading-snug text-slate-900 transition hover:text-brand-600 focus:outline-none focus-visible:text-brand-600"
                                                    x-on:click="detail = @js($detailData)"
                                                >
                                                    {{ $item->kegiatan->nama }}
                                                </button>
                                                <div class="mt-1.5 flex flex-wrap items-center gap-1.5">
                                                    <span class="text-[11px] text-slate-400">{{ $item->kegiatan->tim->nama }}</span>
                                                    <span class="text-slate-300">&middot;</span>
                                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-600">
                                                        {{ $item->jenisKepentingan->nama }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Pelaksanaan --}}
                                    <td class="whitespace-nowrap px-4 py-4 align-top">
                                        <p class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-700">
                                            <x-icon name="calendar" class="h-3.5 w-3.5 text-slate-400" />
                                            {{ $item->tanggalLabel() }}
                                        </p>
                                        <p class="mt-1 pl-5 text-[11px] text-slate-400">{{ $item->durasiHari() }} hari kerja</p>
                                    </td>

                                    {{-- Tujuan & Surat Tugas --}}
                                    <td class="px-4 py-4 align-top">
                                        <div class="max-w-[220px]">
                                            <p class="flex items-start gap-1.5 text-xs text-slate-600">
                                                <x-icon name="map-pin" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                                                <span class="line-clamp-2 leading-relaxed">{{ $item->tujuanLabel() }}</span>
                                            </p>
                                            <p class="mt-1.5 flex items-center gap-1.5 text-[11px]">
                                                <x-icon name="file-text" class="h-3.5 w-3.5 shrink-0 text-slate-400" />
                                                @if ($item->no_surat_tugas)
                                                    <span class="truncate font-mono text-slate-600" title="{{ $item->no_surat_tugas }}">{{ $item->no_surat_tugas }}</span>
                                                @else
                                                    <span class="italic text-slate-400">Belum ada nomor</span>
                                                @endif
                                            </p>
                                        </div>
                                    </td>

                                    {{-- Status laporan & dokumentasi --}}
                                    <td class="whitespace-nowrap px-4 py-4 align-top">
                                        <div class="flex flex-col items-start gap-1.5">
                                            @if ($item->sudahAdaLaporan())
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/15">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Laporan diisi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/15">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                                    Belum laporan
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center gap-1 text-[11px] text-slate-400">
                                                <x-icon name="file-text" class="h-3 w-3" />
                                                {{ $item->dokumentasi_count }} dokumentasi
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="sticky right-0 z-10 bg-white py-4 pl-3 pr-5 align-top transition-colors group-hover:bg-slate-50">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.agenda.show', $item) }}" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-600" title="Lihat detail" aria-label="Lihat detail agenda {{ $item->user->name }}">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                            <a href="{{ route('admin.agenda.edit', $item) }}" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600" title="Ubah agenda" aria-label="Ubah agenda {{ $item->user->name }}">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </a>
                                            <x-confirm-delete
                                                :action="route('admin.agenda.destroy', $item)"
                                                :title="'Hapus agenda '.$item->user->name.'?'"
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

            {{-- Popup Ringkasan Agenda --}}
            <template x-teleport="body">
                <div
                    x-cloak
                    x-show="detail !== null"
                    x-transition.opacity
                    class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/50 p-4 backdrop-blur-sm sm:items-center"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Ringkasan agenda"
                >
                    <div
                        x-show="detail !== null"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        x-on:click.outside="detail = null"
                        class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl bg-white shadow-2xl shadow-slate-950/20"
                    >
                        <template x-if="detail">
                            <div class="flex min-h-0 flex-col">
                                {{-- Header --}}
                                <div class="relative border-b border-slate-100 px-6 pb-5 pt-6">
                                    <span class="absolute inset-x-0 top-0 h-1" x-bind:style="`background-color: ${detail.warna}`"></span>
                                    <button type="button" x-on:click="detail = null" class="absolute right-4 top-4 grid h-8 w-8 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600" aria-label="Tutup">
                                        <x-icon name="close" class="h-4 w-4" />
                                    </button>
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400" x-text="detail.timKegiatan"></p>
                                    <h2 class="mt-1 pr-8 text-lg font-bold leading-snug text-slate-900" x-text="detail.kegiatan"></h2>
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-600" x-text="detail.jenis"></span>
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset"
                                            x-bind:class="detail.sudahLaporan ? 'bg-emerald-50 text-emerald-700 ring-emerald-600/15' : 'bg-amber-50 text-amber-700 ring-amber-600/15'"
                                        >
                                            <span class="h-1.5 w-1.5 rounded-full" x-bind:class="detail.sudahLaporan ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                                            <span x-text="detail.sudahLaporan ? 'Laporan diisi' : 'Belum laporan'"></span>
                                        </span>
                                    </div>
                                </div>

                                {{-- Body --}}
                                <div class="min-h-0 flex-1 space-y-5 overflow-y-auto px-6 py-5">
                                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-xs font-bold text-white" x-bind:style="`background-color: ${detail.warnaTim}`" x-text="detail.inisial"></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-800" x-text="detail.pegawai"></p>
                                            <p class="text-[11px] text-slate-500">
                                                <span class="font-mono" x-text="detail.nip"></span>
                                                <span x-show="detail.timPegawai"> &middot; <span x-text="detail.timPegawai"></span></span>
                                            </p>
                                        </div>
                                    </div>

                                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Pelaksanaan</dt>
                                            <dd class="mt-1 text-sm font-medium text-slate-800" x-text="detail.tanggal"></dd>
                                            <dd class="text-[11px] text-slate-400"><span x-text="detail.durasi"></span> hari kerja</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Tujuan</dt>
                                            <dd class="mt-1 text-sm text-slate-700" x-text="detail.tujuan"></dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Nomor Surat Tugas</dt>
                                            <dd class="mt-1 font-mono text-sm text-slate-700" x-show="detail.noSt" x-text="detail.noSt"></dd>
                                            <dd class="mt-1 text-sm italic text-slate-400" x-show="!detail.noSt">Belum ada nomor</dd>
                                        </div>
                                        <div>
                                            <dt class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Dokumentasi</dt>
                                            <dd class="mt-1 text-sm text-slate-700"><span x-text="detail.dokumentasi"></span> file</dd>
                                        </div>
                                    </dl>

                                    <div x-show="detail.keterangan">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Keterangan</p>
                                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700" x-text="detail.keterangan"></p>
                                    </div>

                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Laporan Kegiatan</p>
                                        <p class="mt-1 line-clamp-6 whitespace-pre-line rounded-xl border border-slate-100 bg-slate-50/60 p-3 text-sm leading-relaxed text-slate-700" x-show="detail.laporan" x-text="detail.laporan"></p>
                                        <p class="mt-1 text-sm italic text-slate-400" x-show="!detail.laporan">Laporan belum diisi oleh pegawai.</p>
                                    </div>
                                </div>

                                {{-- Footer --}}
                                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/60 px-6 py-4 sm:flex-row sm:justify-end">
                                    <button type="button" class="sikat-btn-secondary" x-on:click="detail = null">Tutup</button>
                                    <a x-bind:href="detail.urlEdit" class="sikat-btn-secondary">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                        Ubah
                                    </a>
                                    <a x-bind:href="detail.urlDetail" class="sikat-btn-primary">
                                        <x-icon name="eye" class="h-4 w-4" />
                                        Detail Lengkap
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </section>
    </div>
</x-app-layout>
