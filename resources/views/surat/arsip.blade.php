<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Arsip Dokumen Surat"
            description="Penyimpanan dan pencarian dokumen surat masuk serta surat keluar yang telah berstatus diarsipkan."
            eyebrow="Persuratan & Disposisi / Arsip Surat"
        >
            <x-slot name="actions">
                <a href="{{ route('surat.export.excel', array_merge(request()->query(), ['status' => 'diarsipkan'])) }}" class="sikat-btn-secondary text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Ekspor Excel
                </a>
            </x-slot>
        </x-page-header>

        {{-- Kartu Ringkasan Arsip --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-zinc-100 text-zinc-700">
                    <x-icon name="archive" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Total Berkas Arsip</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($statistik['total']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-blue-100 text-blue-700">
                    <x-icon name="inbox" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Surat Masuk Diarsipkan</div>
                    <div class="text-xl font-bold text-blue-900">{{ number_format($statistik['masuk']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-indigo-100 text-indigo-700">
                    <x-icon name="send" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Surat Keluar Diarsipkan</div>
                    <div class="text-xl font-bold text-indigo-900">{{ number_format($statistik['keluar']) }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Arsip --}}
        <div class="sikat-card p-4">
            <form action="{{ route('surat.arsip') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Cari Arsip</label>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Nomor surat, perihal, pihak terkait..."
                        class="sikat-input w-full text-xs py-1.5"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Surat</label>
                    <select name="jenis" class="sikat-input w-full text-xs py-1.5">
                        <option value="">-- Semua Jenis --</option>
                        <option value="masuk" @selected(($filters['jenis'] ?? '') === 'masuk')>Surat Masuk</option>
                        <option value="keluar" @selected(($filters['jenis'] ?? '') === 'keluar')>Surat Keluar</option>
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
                        <a href="{{ route('surat.arsip') }}" class="sikat-btn-secondary text-xs py-1.5 text-rose-600">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Arsip --}}
        <div class="sikat-card overflow-hidden">
            @if ($suratList->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="archive" class="h-6 w-6" />
                    </div>
                    <div class="text-sm font-semibold text-slate-800">Tidak ada arsip surat</div>
                    <p class="text-xs text-slate-500 mt-1">Belum ada dokumen surat yang dipindahkan ke arsip.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 uppercase font-semibold">
                            <tr>
                                <th class="px-4 py-3">Jenis & Nomor</th>
                                <th class="px-4 py-3">Tanggal Surat</th>
                                <th class="px-4 py-3">Pengirim / Penerima</th>
                                <th class="px-4 py-3">Perihal</th>
                                <th class="px-4 py-3">Sifat</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($suratList as $surat)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-1.5">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold {{ $surat->jenis === 'masuk' ? 'bg-blue-100 text-blue-800' : 'bg-indigo-100 text-indigo-800' }}">
                                                {{ strtoupper($surat->jenis) }}
                                            </span>
                                            <span class="font-bold text-slate-900">{{ $surat->nomor_surat ?: 'Tanpa Nomor' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-600 whitespace-nowrap">
                                        {{ $surat->formattedTanggalSurat() }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-slate-800">
                                            {{ $surat->jenis === 'masuk' ? $surat->pengirim : $surat->penerima }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <div class="font-medium text-slate-900 line-clamp-1" title="{{ $surat->perihal }}">
                                            {{ $surat->perihal }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $surat->sifatBadgeColor() }}">
                                            {{ $surat->sifatLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('surat.show', $surat) }}" class="sikat-btn-secondary text-xs px-2.5 py-1">
                                                Buka Arsip
                                            </a>
                                            @if ($surat->file_surat_path)
                                                <a href="{{ route('surat.download-file', $surat) }}" title="Unduh Berkas" class="sikat-btn-secondary text-xs px-2 py-1 text-emerald-700">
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
