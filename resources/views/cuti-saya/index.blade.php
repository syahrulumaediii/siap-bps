<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Cuti Saya"
            description="Lihat riwayat cuti Anda dan ajukan permohonan cuti baru kepada Kepala Tim."
            eyebrow="Cuti Saya"
        >
            <x-slot name="actions">
                <a href="{{ route('cuti-saya.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Ajukan Cuti
                </a>
            </x-slot>
        </x-page-header>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4 sm:px-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                <x-icon name="info" class="h-4 w-4" />
            </span>
            <p class="text-xs leading-5 text-brand-900/80">
                Data cuti dikelola oleh administrator. Hubungi administrator jika terdapat data yang perlu diperbaiki.
            </p>
        </div>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('cuti-saya.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="grid flex-1 gap-3 sm:grid-cols-3">
                        <div>
                            <x-input-label for="filter-status" value="Status Pengajuan" />
                            <x-select-input id="filter-status" name="status" class="mt-2">
                                <option value="">Semua status</option>
                                <option value="menunggu_persetujuan" @selected($status === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
                                <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                                <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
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

                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="filter" class="h-4 w-4" />
                            Terapkan
                        </button>
                        @if ($bulan > 0 || $tahun > 0 || $status !== '')
                            <a href="{{ route('cuti-saya.index') }}" class="sikat-btn-secondary" title="Atur ulang filter">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($cuti->isEmpty())
                <x-empty-state
                    title="{{ $bulan > 0 || $tahun > 0 || $status !== '' ? 'Data cuti tidak ditemukan' : 'Belum ada data cuti' }}"
                    description="{{ $bulan > 0 || $tahun > 0 || $status !== '' ? 'Tidak ada permohonan cuti yang cocok dengan filter yang dipilih.' : 'Klik tombol Ajukan Cuti untuk mengirim permohonan cuti baru.' }}"
                    icon="calendar-off"
                >
                    <a href="{{ route('cuti-saya.create') }}" class="sikat-btn-primary mt-2">
                        <x-icon name="plus" class="h-4 w-4" />
                        Ajukan Cuti Sekarang
                    </a>
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[850px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">No.</th>
                                <th class="px-5 py-3.5">Jenis Cuti</th>
                                <th class="px-5 py-3.5">Rentang Tanggal</th>
                                <th class="px-5 py-3.5">Durasi</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Keterangan / Catatan</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($cuti as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-400">{{ $cuti->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                            <x-icon name="calendar-off" class="h-3.5 w-3.5 text-slate-500" />
                                            {{ $item->jenis_cuti }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs font-medium text-slate-800">
                                        {{ $item->tanggalLabel() }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="sikat-badge bg-brand-50 text-brand-700">{{ $item->durasiHari() }} hari</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($item->isMenunggu())
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-800">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Menunggu ACC
                                            </span>
                                        @elseif ($item->isDisetujui())
                                            <div>
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Disetujui (ACC)
                                                </span>
                                                @if ($item->disetujuiOleh)
                                                    <p class="mt-0.5 text-[10px] text-slate-400">Oleh: {{ $item->disetujuiOleh->name }}</p>
                                                @endif
                                            </div>
                                        @elseif ($item->isDitolak())
                                            <div>
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-1 text-[11px] font-semibold text-rose-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                    Ditolak
                                                </span>
                                                @if ($item->catatan_penolakan)
                                                    <p class="mt-0.5 text-[10px] text-rose-600 italic">"{{ $item->catatan_penolakan }}"</p>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="max-w-xs px-5 py-4 text-xs leading-5 text-slate-500">
                                        {{ $item->keterangan ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        @if ($item->isMenunggu())
                                            <form method="POST" action="{{ route('cuti-saya.destroy', $item) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan cuti ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                                    Batalkan
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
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
