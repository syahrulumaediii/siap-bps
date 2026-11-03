<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Cuti Saya"
            description="Lihat riwayat cuti yang telah dicatat oleh administrator untuk akun Anda."
            eyebrow="Cuti Saya"
        />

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
                    <div class="grid flex-1 gap-3 sm:grid-cols-2">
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
                        @if ($bulan > 0 || $tahun > 0)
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
                    title="{{ $bulan > 0 || $tahun > 0 ? 'Data cuti tidak ditemukan' : 'Belum ada data cuti' }}"
                    description="{{ $bulan > 0 || $tahun > 0 ? 'Tidak ada cuti pada periode yang dipilih.' : 'Data cuti yang dicatat administrator akan tampil di halaman ini.' }}"
                    icon="calendar-off"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[780px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">No.</th>
                                <th class="px-5 py-3.5">Jenis Cuti</th>
                                <th class="px-5 py-3.5">Tanggal Mulai</th>
                                <th class="px-5 py-3.5">Tanggal Selesai</th>
                                <th class="px-5 py-3.5">Durasi</th>
                                <th class="px-5 py-3.5">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($cuti as $item)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-400">{{ $cuti->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="sikat-badge bg-slate-100 text-slate-600">
                                            <x-icon name="calendar-off" class="h-3.5 w-3.5" />
                                            {{ $item->jenis_cuti }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs font-medium text-slate-700">{{ $item->tanggal_mulai->translatedFormat('d F Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs font-medium text-slate-700">{{ $item->tanggal_selesai->translatedFormat('d F Y') }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="sikat-badge bg-brand-50 text-brand-700">{{ $item->durasiHari() }} hari</span>
                                    </td>
                                    <td class="max-w-md px-5 py-4 text-xs leading-5 text-slate-500">{{ $item->keterangan ?: '—' }}</td>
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
