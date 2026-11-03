<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Surat Masuk"
            description="Pencatatan surat masuk, penerimaan berkas resmi kantor, dan pengelolaan alur disposisi."
            eyebrow="Persuratan & Disposisi / Surat Masuk"
        >
            <x-slot name="actions">
                <a href="{{ route('surat.export.excel', array_merge(request()->query(), ['jenis' => 'masuk'])) }}" class="sikat-btn-secondary text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Ekspor Excel
                </a>
                <a href="{{ route('surat.create', ['jenis' => 'masuk']) }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Catat Surat Masuk
                </a>
            </x-slot>
        </x-page-header>

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-100 text-blue-700">
                    <x-icon name="inbox" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Total Masuk</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($statistik['total']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-700">
                    <x-icon name="document-text" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Diterima</div>
                    <div class="text-xl font-bold text-sky-900">{{ number_format($statistik['diterima']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-purple-100 text-purple-700">
                    <x-icon name="share-2" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Didisposisikan</div>
                    <div class="text-xl font-bold text-purple-900">{{ number_format($statistik['didisposisikan']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                    <x-icon name="clock" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Diproses</div>
                    <div class="text-xl font-bold text-amber-900">{{ number_format($statistik['diproses']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-700">
                    <x-icon name="check-circle" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Selesai</div>
                    <div class="text-xl font-bold text-emerald-900">{{ number_format($statistik['selesai']) }}</div>
                </div>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="sikat-card p-4">
            <form action="{{ route('surat.masuk') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Cari Surat</label>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Nomor surat, perihal, pengirim..."
                        class="sikat-input w-full text-xs py-1.5"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select name="status" class="sikat-input w-full text-xs py-1.5">
                        <option value="">-- Semua Status --</option>
                        @foreach (['diterima', 'didisposisikan', 'diproses', 'selesai', 'ditolak'] as $st)
                            <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Sifat</label>
                    <select name="sifat" class="sikat-input w-full text-xs py-1.5">
                        <option value="">-- Semua Sifat --</option>
                        @foreach (['biasa', 'penting', 'segera', 'rahasia'] as $sf)
                            <option value="{{ $sf }}" @selected(($filters['sifat'] ?? '') === $sf)>{{ ucfirst($sf) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="sikat-btn-secondary w-full text-xs py-1.5">
                        <x-icon name="search" class="h-3.5 w-3.5" />
                        Filter
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('surat.masuk') }}" class="sikat-btn-secondary text-xs py-1.5 text-rose-600">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Daftar Surat Masuk --}}
        <div class="sikat-card overflow-hidden">
            @if ($suratList->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="inbox" class="h-6 w-6" />
                    </div>
                    <div class="text-sm font-semibold text-slate-800">Tidak ada surat masuk</div>
                    <p class="text-xs text-slate-500 mt-1">Belum ada surat masuk yang tercatat atau sesuai filter pencarian.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 uppercase font-semibold">
                            <tr>
                                <th class="px-4 py-3">Surat</th>
                                <th class="px-4 py-3">Asal / Pengirim</th>
                                <th class="px-4 py-3">Perihal & Klasifikasi</th>
                                <th class="px-4 py-3">Sifat & Status</th>
                                <th class="px-4 py-3">Disposisi</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($suratList as $surat)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-slate-900">
                                            {{ $surat->nomor_surat ?: 'Tanpa Nomor' }}
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            Tgl: {{ $surat->formattedTanggalSurat() }}
                                            @if ($surat->tanggal_diterima)
                                                <span class="text-slate-400">•</span> Diterima: {{ $surat->formattedTanggalDiterima() }}
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-slate-800">{{ $surat->pengirim ?: '-' }}</div>
                                        @if ($surat->penerima)
                                            <div class="text-[11px] text-slate-500">Kpd: {{ $surat->penerima }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <div class="font-medium text-slate-900 line-clamp-1" title="{{ $surat->perihal }}">
                                            {{ $surat->perihal }}
                                        </div>
                                        @if ($surat->klasifikasi)
                                            <div class="text-[11px] text-indigo-600 font-mono">{{ $surat->klasifikasi }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex flex-col gap-1 items-start">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $surat->sifatBadgeColor() }}">
                                                {{ $surat->sifatLabel() }}
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $surat->statusBadgeColor() }}">
                                                {{ $surat->statusLabel() }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($surat->disposisi->isEmpty())
                                            <span class="text-[11px] text-slate-400 italic">Belum ada</span>
                                        @else
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 font-semibold text-[10px]">
                                                    {{ $surat->disposisi->count() }} Disposisi
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('surat.show', $surat) }}" class="sikat-btn-secondary text-xs px-2.5 py-1">
                                                Detail
                                            </a>
                                            <a href="{{ route('surat.lembar-disposisi', $surat) }}" title="Unduh Lembar Disposisi Word" class="sikat-btn-secondary text-xs px-2 py-1 text-blue-700">
                                                <x-icon name="file-text" class="h-3.5 w-3.5" />
                                            </a>
                                            @if ($surat->file_surat_path)
                                                <a href="{{ route('surat.download-file', $surat) }}" title="Unduh Berkas Asli" class="sikat-btn-secondary text-xs px-2 py-1 text-emerald-700">
                                                    <x-icon name="arrow-down-tray" class="h-3.5 w-3.5" />
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $suratList->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
