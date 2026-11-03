<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Manajemen Disposisi Surat"
            description="Pemantauan alur distribusi surat, status penugasan pegawai, dan pelacakan batas waktu tindak lanjut."
            eyebrow="Persuratan & Disposisi / Manajemen Disposisi"
        />

        {{-- Kartu Ringkasan --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-purple-100 text-purple-700">
                    <x-icon name="share-2" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Total Disposisi</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($statistik['total']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-700">
                    <x-icon name="bell" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Belum Dibaca</div>
                    <div class="text-xl font-bold text-sky-900">{{ number_format($statistik['baru']) }}</div>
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

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-rose-100 text-rose-700">
                    <x-icon name="exclamation-circle" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Terlambat</div>
                    <div class="text-xl font-bold text-rose-900">{{ number_format($statistik['terlambat']) }}</div>
                </div>
            </div>
        </div>

        {{-- Filter Pemantauan --}}
        <div class="sikat-card p-4">
            <form action="{{ route('disposisi.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Cari Kata Kunci</label>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Perihal, nomor, instruksi..."
                        class="sikat-input w-full text-xs py-1.5"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select name="status" class="sikat-input w-full text-xs py-1.5">
                        <option value="">-- Semua Status --</option>
                        @foreach (['baru', 'dibaca', 'diproses', 'selesai', 'ditolak'] as $st)
                            <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Penerima Disposisi</label>
                    <select name="penerima_id" class="sikat-input w-full text-xs py-1.5">
                        <option value="">-- Semua Pegawai --</option>
                        @foreach ($daftarPegawai as $peg)
                            <option value="{{ $peg->id }}" @selected(($filters['penerima_id'] ?? '') == $peg->id)>{{ $peg->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center pt-5">
                    <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-medium text-slate-700">
                        <input type="checkbox" name="terlambat" value="1" @checked(!empty($filters['terlambat'])) class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>Hanya yang Terlambat</span>
                    </label>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="sikat-btn-secondary w-full text-xs py-1.5">
                        <x-icon name="search" class="h-3.5 w-3.5" />
                        Filter
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('disposisi.index') }}" class="sikat-btn-secondary text-xs py-1.5 text-rose-600">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Monitoring Disposisi --}}
        <div class="sikat-card overflow-hidden">
            @if ($disposisiList->isEmpty())
                <div class="p-12 text-center">
                    <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="share-2" class="h-6 w-6" />
                    </div>
                    <div class="text-sm font-semibold text-slate-800">Tidak ada disposisi</div>
                    <p class="text-xs text-slate-500 mt-1">Belum ada disposisi yang sesuai kriteria filter.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 uppercase font-semibold">
                            <tr>
                                <th class="px-4 py-3">Surat & Nomor</th>
                                <th class="px-4 py-3">Pemberi</th>
                                <th class="px-4 py-3">Penerima</th>
                                <th class="px-4 py-3">Instruksi & Batas Waktu</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($disposisiList as $disp)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="px-4 py-3 max-w-xs">
                                        <div class="font-bold text-slate-900 truncate" title="{{ $disp->surat?->perihal }}">
                                            <a href="{{ route('surat.show', $disp->surat_id) }}" class="hover:text-indigo-600">
                                                {{ $disp->surat?->perihal }}
                                            </a>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            {{ $disp->surat?->nomor_surat ?: 'Tanpa Nomor' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-medium text-slate-800">{{ $disp->pemberi?->name ?: '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $disp->created_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="font-semibold text-slate-900">{{ $disp->penerima?->name ?: '-' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $disp->penerima?->jabatan ?: $disp->penerima?->role?->label() }}</div>
                                    </td>
                                    <td class="px-4 py-3 max-w-xs">
                                        <div class="text-slate-800 line-clamp-2" title="{{ $disp->instruksi }}">
                                            {{ $disp->instruksi }}
                                        </div>
                                        @if ($disp->batas_waktu)
                                            <div class="text-[11px] mt-1 font-medium {{ $disp->isTerlambat() ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
                                                Batas: {{ $disp->formattedBatasWaktu() }}
                                                @if ($disp->isTerlambat())
                                                    <span class="text-rose-600 font-bold">(Terlambat)</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex flex-col gap-1 items-start">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $disp->statusBadgeColor() }}">
                                                {{ $disp->statusLabel() }}
                                            </span>
                                            @if ($disp->selesai_at)
                                                <span class="text-[10px] text-emerald-700 font-medium">Selesai: {{ $disp->selesai_at->format('d/m H:i') }}</span>
                                            @elseif ($disp->dibaca_at)
                                                <span class="text-[10px] text-blue-600">Dibaca: {{ $disp->dibaca_at->format('d/m H:i') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('surat.show', $disp->surat_id) }}" class="sikat-btn-secondary text-xs px-2.5 py-1">
                                                Buka Surat
                                            </a>
                                            @can('delete', $disp)
                                                <form action="{{ route('disposisi.destroy', $disp) }}" method="POST" onsubmit="return confirm('Hapus disposisi ini?');" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="sikat-btn-secondary text-xs px-2 py-1 text-rose-600 hover:bg-rose-50" title="Hapus Disposisi">
                                                        <x-icon name="trash" class="h-3.5 w-3.5" />
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4 border-t border-slate-100">
                    {{ $disposisiList->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
