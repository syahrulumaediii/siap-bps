<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Pengelolaan & Pelacakan SPJ"
            description="Pertanggungjawaban keuangan, pelacakan proses verifikasi, dan pemantauan status pencairan dana."
            eyebrow="Keuangan / Pertanggungjawaban / SPJ"
        >
            <x-slot name="actions">
                <a href="{{ route('spj.export.excel', request()->query()) }}" class="sikat-btn-secondary text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Ekspor Excel
                </a>
                <a href="{{ route('spj.tracking') }}" class="sikat-btn-secondary">
                    <x-icon name="chart-bar" class="h-4 w-4" />
                    Dashboard Tracking
                </a>
                @can('create', \App\Models\Spj::class)
                    <a href="{{ route('spj.create') }}" class="sikat-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        Buat SPJ Baru
                    </a>
                @endcan
            </x-slot>
        </x-page-header>

        {{-- Filter & Tab Status --}}
        <div class="sikat-card p-4 space-y-3">
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-100 pb-3">
                <a href="{{ route('spj.index') }}"
                   class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ empty($statusAktif) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua
                </a>
                @foreach (['diajukan', 'dokumen_diperiksa', 'perlu_revisi', 'diverifikasi', 'disetujui', 'proses_pencairan', 'dicairkan'] as $st)
                    <a href="{{ route('spj.index', ['status' => $st, 'jenis_spj' => $jenisSpjAktif, 'search' => $search]) }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusAktif === $st ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('spj.index') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3 pt-1">
                @if ($statusAktif)
                    <input type="hidden" name="status" value="{{ $statusAktif }}">
                @endif

                <div class="flex flex-wrap items-center gap-2">
                    <select name="jenis_spj" onchange="this.form.submit()" class="sikat-input text-xs py-1.5">
                        <option value="">-- Semua Jenis SPJ --</option>
                        @foreach ($semuaJenisSpj as $j)
                            <option value="{{ $j }}" @selected($jenisSpjAktif === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nomor SPJ, kegiatan, pegawai..." class="sikat-input text-xs py-1.5 w-64">
                    <button type="submit" class="sikat-btn-secondary text-xs py-1.5">Cari</button>
                    @if ($search || $statusAktif || $jenisSpjAktif)
                        <a href="{{ route('spj.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Daftar SPJ --}}
        <section class="sikat-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3.5 pl-6 pr-3">Nomor SPJ</th>
                            <th class="px-3 py-3.5">Jenis & Agenda</th>
                            <th class="px-3 py-3.5">Pegawai</th>
                            <th class="px-3 py-3.5 text-right">Total Diajukan</th>
                            <th class="px-3 py-3.5 text-right">Total Disetujui</th>
                            <th class="px-3 py-3.5 text-center">Status</th>
                            <th class="px-3 py-3.5">Penanggung Jawab</th>
                            <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($spjList as $spj)
                            <tr class="hover:bg-slate-50/75">
                                <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-bold text-slate-900">
                                    <a href="{{ route('spj.show', $spj) }}" class="text-indigo-600 hover:text-indigo-900 hover:underline">
                                        {{ $spj->nomor_spj ?: 'Draft #'.$spj->id }}
                                    </a>
                                    @if ($spj->sppd)
                                        <div class="text-[11px] font-normal text-slate-400">
                                            SPPD: {{ $spj->sppd->nomor_sppd ?: '#'.$spj->sppd_id }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                        {{ $spj->jenis_spj }}
                                    </span>
                                    <div class="mt-0.5 font-medium text-slate-800 line-clamp-1">
                                        {{ $spj->agenda->nama_kegiatan }}
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5">
                                    <div class="font-medium text-slate-900">{{ $spj->pembuat?->name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $spj->pembuat?->nip }}</div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-right font-semibold text-slate-800">
                                    {{ $spj->nominalDiajukanFormatted() }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-emerald-700">
                                    {{ $spj->nominalDisetujuiFormatted() }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        @if ($spj->status === 'dicairkan') bg-emerald-100 text-emerald-800
                                        @elseif ($spj->status === 'disetujui') bg-teal-100 text-teal-800
                                        @elseif ($spj->status === 'diverifikasi') bg-cyan-100 text-cyan-800
                                        @elseif ($spj->status === 'proses_pencairan') bg-purple-100 text-purple-800
                                        @elseif ($spj->status === 'perlu_revisi') bg-amber-100 text-amber-800
                                        @elseif ($spj->status === 'ditolak') bg-rose-100 text-rose-800
                                        @elseif ($spj->status === 'diajukan' || $spj->status === 'dokumen_diperiksa') bg-blue-100 text-blue-800
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $spj->labelStatus() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-slate-600">
                                    {{ $spj->currentHandler?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-secondary text-xs py-1 px-2.5" title="Detail & Tracking">
                                            Lacak
                                        </a>
                                        @can('update', $spj)
                                            <a href="{{ route('spj.edit', $spj) }}" class="text-slate-600 hover:text-slate-900" title="Ubah SPJ">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </a>
                                        @endcan
                                        @can('delete', $spj)
                                            <form action="{{ route('spj.destroy', $spj) }}" method="POST" onsubmit="return confirm('Hapus SPJ ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800" title="Hapus SPJ">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-xs text-slate-400">
                                    Belum ada data pertanggungjawaban SPJ.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($spjList->hasPages())
                <div class="border-t border-slate-100 p-4">
                    {{ $spjList->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
