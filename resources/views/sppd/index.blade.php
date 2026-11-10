<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Surat Perintah Perjalanan Dinas (SPPD)"
            description="Pengelolaan dokumen administrasi, pembiayaan, dan persetujuan perjalanan dinas."
            eyebrow="Perjalanan Dinas / SPPD"
        >
            <x-slot name="actions">
                <a href="{{ route('sppd.export.excel', request()->query()) }}" class="sikat-btn-secondary">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Ekspor Excel
                </a>
                @can('create', \App\Models\Sppd::class)
                    <a href="{{ route('sppd.create') }}" class="sikat-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        Buat SPPD Baru
                    </a>
                @endcan
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            {{-- Tab Cepat Filter Status --}}
            <div class="border-b border-slate-100 bg-slate-50/70 p-3 sm:px-5 flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('sppd.index', array_merge(request()->except(['status', 'page']))) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold transition {{ $status === '' ? 'bg-white text-slate-800 shadow-sm ring-1 ring-slate-200' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}"
                >
                    <span>Semua SPPD</span>
                    <span class="rounded-full bg-slate-100 px-1.5 py-0.5 text-[10px] text-slate-600">{{ $totalSemua }}</span>
                </a>

                <a
                    href="{{ route('sppd.index', array_merge(request()->except(['page']), ['status' => 'diajukan'])) }}"
                    class="inline-flex items-center gap-2 rounded-xl px-3 py-1.5 text-xs font-semibold transition {{ $status === 'diajukan' ? 'bg-amber-500 text-white shadow-sm ring-1 ring-amber-600' : 'bg-amber-50 text-amber-800 ring-1 ring-amber-200 hover:bg-amber-100' }}"
                >
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full {{ $status === 'diajukan' ? 'bg-white' : 'bg-amber-400' }} opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full {{ $status === 'diajukan' ? 'bg-white' : 'bg-amber-500' }}"></span>
                    </span>
                    <span>Sedang Diajukan</span>
                    <span class="rounded-full {{ $status === 'diajukan' ? 'bg-white/20 text-white' : 'bg-amber-200 text-amber-900' }} px-1.5 py-0.5 text-[10px] font-bold">
                        {{ $totalDiajukan }}
                    </span>
                </a>

                <a
                    href="{{ route('sppd.index', array_merge(request()->except(['page']), ['status' => 'disetujui'])) }}"
                    class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-semibold transition {{ $status === 'disetujui' ? 'bg-emerald-600 text-white shadow-sm ring-1 ring-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-white/60' }}"
                >
                    <span>Disetujui</span>
                    <span class="rounded-full {{ $status === 'disetujui' ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-600' }} px-1.5 py-0.5 text-[10px]">
                        {{ $totalDisetujui }}
                    </span>
                </a>
            </div>

            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('sppd.index') }}" class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
                    <div>
                        <x-input-label for="search" value="Pencarian" />
                        <x-text-input
                            id="search"
                            name="search"
                            type="search"
                            class="mt-2"
                            placeholder="Cari nomor, kota, pegawai..."
                            :value="$search"
                        />
                    </div>
                    <div>
                        <x-input-label for="status" value="Status" />
                        <x-select-input id="status" name="status" class="mt-2">
                            <option value="">Semua status</option>
                            @foreach ($daftarStatus as $itemStatus)
                                <option value="{{ $itemStatus->value }}" @selected($status === $itemStatus->value)>{{ $itemStatus->label() }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="bulan" value="Bulan" />
                        <x-select-input id="bulan" name="bulan" class="mt-2">
                            <option value="">Semua bulan</option>
                            @for ($i = 1; $i <= 12; $i++)
                                <option value="{{ $i }}" @selected($bulan === (string) $i)>
                                    {{ \Carbon\Carbon::create(2026, $i, 1)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="tahun" value="Tahun" />
                        <x-select-input id="tahun" name="tahun" class="mt-2">
                            <option value="">Semua tahun</option>
                            @foreach (range(now()->year + 1, 2024) as $th)
                                <option value="{{ $th }}" @selected($tahun === (string) $th)>{{ $th }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary flex-1 justify-center">Terapkan</button>
                        @if ($search !== '' || $status !== '' || $bulan !== '' || $tahun !== '')
                            <a href="{{ route('sppd.index') }}" class="sikat-btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($sppdList->isEmpty())
                <x-empty-state
                    title="Belum ada data SPPD"
                    description="SPPD dibuat berdasarkan agenda perjalanan dinas pegawai."
                    icon="file-text"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[950px] text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Nomor SPPD / ST</th>
                                <th class="px-5 py-3">Pegawai Pelaksana</th>
                                <th class="px-5 py-3">Rute Perjalanan</th>
                                <th class="px-5 py-3">Pelaksanaan</th>
                                <th class="px-5 py-3">Total Biaya</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($sppdList as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-5 py-3">
                                        <p class="font-mono text-xs font-bold text-slate-800">
                                            {{ $item->nomor_sppd ?: 'SPPD #'.$item->id }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-slate-400">
                                            ST: {{ $item->nomor_surat_tugas ?: ($item->agenda?->no_surat_tugas ?: '—') }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3">
                                        <p class="text-xs font-semibold text-slate-800">{{ $item->user?->name ?? '—' }}</p>
                                        <p class="font-mono text-[10px] text-slate-400">{{ $item->user?->nip }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-600">
                                        <p class="font-medium text-slate-800">{{ $item->kota_tujuan }}</p>
                                        <p class="text-[11px] text-slate-400">Dari: {{ $item->kota_asal }}</p>
                                        <p class="mt-0.5 max-w-[240px] truncate text-[11px] text-slate-500" title="{{ $item->maksud_perjalanan }}">
                                            {{ $item->maksud_perjalanan }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3 text-xs text-slate-600">
                                        <p>{{ $item->tanggal_berangkat?->translatedFormat('d M Y') }} s.d. {{ $item->tanggal_kembali?->translatedFormat('d M Y') }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $item->durasiHari() }} hari</p>
                                    </td>
                                    <td class="px-5 py-3 text-xs font-bold text-emerald-700">
                                        {{ $item->totalBiayaFormatted() }}
                                    </td>
                                    <td class="px-5 py-3">
                                        <x-status-badge :status="$item->status" />
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a
                                                href="{{ route('sppd.unduh-word', $item) }}"
                                                class="sikat-btn-secondary !px-2.5 !py-1 text-[11px]"
                                                title="Unduh Word SPPD"
                                            >
                                                <x-icon name="download" class="h-3.5 w-3.5" />
                                                Word
                                            </a>
                                            <a
                                                href="{{ route('sppd.show', $item) }}"
                                                class="sikat-btn-primary !px-2.5 !py-1 text-[11px]"
                                            >
                                                Lihat
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $sppdList->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
