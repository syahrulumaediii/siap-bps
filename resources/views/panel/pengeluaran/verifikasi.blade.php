<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Verifikasi Pengeluaran Riil"
            description="Pemeriksaan bukti fisik nota, pengeluaran riil perjalanan dinas, dan catatan revisi pertanggungjawaban."
            eyebrow="Panel Verifikasi / Keuangan / Pengeluaran Riil"
        />

        {{-- Statistik Verifikasi --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sikat-card p-4">
                <span class="text-xs font-semibold text-slate-500">Total Pengeluaran Dicatat</span>
                <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($stats['total']) }}</p>
                <span class="mt-1 block text-xs text-slate-400">Seluruh item perjalanan</span>
            </div>

            <div class="sikat-card p-4 border-l-4 border-l-blue-500">
                <span class="text-xs font-semibold text-slate-500">Menunggu Verifikasi</span>
                <p class="mt-2 text-2xl font-bold text-blue-700">{{ number_format($stats['diajukan']) }}</p>
                <span class="mt-1 block text-xs text-blue-600 font-medium">Perlu diperiksa segera</span>
            </div>

            <div class="sikat-card p-4 border-l-4 border-l-amber-500">
                <span class="text-xs font-semibold text-slate-500">Perlu Revisi Pegawai</span>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['revisi']) }}</p>
                <span class="mt-1 block text-xs text-amber-600 font-medium">Menunggu perbaikan berkas</span>
            </div>

            <div class="sikat-card p-4 border-l-4 border-l-emerald-500">
                <span class="text-xs font-semibold text-slate-500">Total Nominal Disetujui</span>
                <p class="mt-2 text-2xl font-bold text-emerald-700">Rp {{ number_format($stats['total_nominal_diverifikasi'], 0, ',', '.') }}</p>
                <span class="mt-1 block text-xs text-emerald-600 font-medium">{{ number_format($stats['diverifikasi']) }} pengeluaran diverifikasi</span>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="sikat-card p-4">
            <form action="{{ route('panel.pengeluaran.verifikasi') }}" method="GET" class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('panel.pengeluaran.verifikasi') }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ empty($statusAktif) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua Status
                    </a>
                    <a href="{{ route('panel.pengeluaran.verifikasi', ['status' => 'diajukan']) }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusAktif === 'diajukan' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Diajukan
                    </a>
                    <a href="{{ route('panel.pengeluaran.verifikasi', ['status' => 'diverifikasi']) }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusAktif === 'diverifikasi' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Diverifikasi
                    </a>
                    <a href="{{ route('panel.pengeluaran.verifikasi', ['status' => 'revisi']) }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusAktif === 'revisi' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Revisi
                    </a>
                    <a href="{{ route('panel.pengeluaran.verifikasi', ['status' => 'draft']) }}"
                       class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusAktif === 'draft' ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Draft
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari uraian, nomor SPPD, pegawai..." class="sikat-input text-xs w-64">
                    <button type="submit" class="sikat-btn-secondary text-xs">Cari</button>
                    @if ($search || $statusAktif)
                        <a href="{{ route('panel.pengeluaran.verifikasi') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Antrean Verifikasi --}}
        <section class="sikat-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3 pl-6 pr-3">Tanggal</th>
                            <th class="px-3 py-3">SPPD & Pelaksana</th>
                            <th class="px-3 py-3">Jenis & Uraian</th>
                            <th class="px-3 py-3">Bukti Fisik</th>
                            <th class="px-3 py-3 text-right">Nominal</th>
                            <th class="px-3 py-3 text-center">Status</th>
                            <th class="py-3 pl-3 pr-6 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pengeluaranList as $item)
                            <tr class="hover:bg-slate-50/75">
                                <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-medium text-slate-800">
                                    {{ $item->tanggal_pengeluaran->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-3 py-3.5">
                                    <a href="{{ route('sppd.show', $item->sppd) }}" class="font-bold text-indigo-700 hover:underline">
                                        {{ $item->sppd->nomor_sppd ?: 'SPPD #'.$item->sppd->id }}
                                    </a>
                                    <div class="text-[11px] text-slate-800 font-medium">{{ $item->sppd->pegawai?->name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">Tujuan: {{ $item->sppd->kota_tujuan }}</div>
                                </td>
                                <td class="px-3 py-3.5">
                                    <span class="inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                        {{ $item->jenis_pengeluaran }}
                                    </span>
                                    <div class="mt-1 font-semibold text-slate-900">{{ $item->uraian }}</div>
                                    @if ($item->lokasi)
                                        <div class="text-[11px] text-slate-500">Lokasi: {{ $item->lokasi }}</div>
                                    @endif
                                    @if ($item->catatan_verifikator)
                                        <div class="mt-1 rounded border border-amber-200 bg-amber-50 p-1.5 text-[11px] text-amber-800">
                                            <strong>Catatan verifikator:</strong> {{ $item->catatan_verifikator }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3 py-3.5">
                                    @if ($item->bukti->isNotEmpty())
                                        <div class="flex flex-col gap-1">
                                            @foreach ($item->bukti as $b)
                                                <a href="{{ route('sppd.pengeluaran.bukti.download', [$item->sppd, $item, $b]) }}"
                                                   class="inline-flex items-center gap-1 text-[11px] font-medium text-indigo-600 hover:text-indigo-800 hover:underline">
                                                    <x-icon name="{{ $b->isPdf() ? 'document' : 'photograph' }}" class="h-3.5 w-3.5 shrink-0" />
                                                    <span class="max-w-[120px] truncate">{{ $b->nama_file }}</span>
                                                    <span class="text-slate-400">({{ $b->ukuranFormatted() }})</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Tanpa bukti</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">
                                    {{ $item->nominalFormatted() }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold
                                        @if ($item->status_verifikasi === 'diverifikasi') bg-emerald-100 text-emerald-800
                                        @elseif ($item->status_verifikasi === 'revisi') bg-amber-100 text-amber-800
                                        @elseif ($item->status_verifikasi === 'ditolak') bg-rose-100 text-rose-800
                                        @elseif ($item->status_verifikasi === 'diajukan') bg-blue-100 text-blue-800
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $item->labelStatus() }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        {{-- Modal Verifikasi Langsung --}}
                                        @can('verify', $item)
                                            <div x-data="{ openModal: false }" class="inline">
                                                <button type="button" @click="openModal = true" class="sikat-btn-primary text-xs py-1 px-2.5">
                                                    Verifikasi
                                                </button>

                                                <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                                    <div @click.away="openModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                                        <h3 class="text-base font-bold text-slate-900">Verifikasi Pengeluaran</h3>
                                                        <p class="mt-1 text-xs text-slate-500">
                                                            SPPD: {{ $item->sppd->nomor_sppd ?: '#'.$item->sppd->id }} &bull; {{ $item->uraian }} &bull; {{ $item->nominalFormatted() }}
                                                        </p>

                                                        <form action="{{ route('sppd.pengeluaran.verifikasi', [$item->sppd, $item]) }}" method="POST" class="mt-4 space-y-4">
                                                            @csrf
                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-700">Keputusan Verifikasi</label>
                                                                <select name="status_verifikasi" required class="sikat-input mt-1 w-full text-xs">
                                                                    <option value="diverifikasi" @selected($item->status_verifikasi === 'diverifikasi')>Setujui (Diverifikasi)</option>
                                                                    <option value="revisi" @selected($item->status_verifikasi === 'revisi')>Minta Revisi</option>
                                                                    <option value="ditolak" @selected($item->status_verifikasi === 'ditolak')>Tolak</option>
                                                                </select>
                                                            </div>

                                                            <div>
                                                                <label class="block text-xs font-semibold text-slate-700">Catatan Verifikator</label>
                                                                <textarea name="catatan_verifikator" rows="3" class="sikat-input mt-1 w-full text-xs" placeholder="Tuliskan catatan revisi atau alasan penolakan...">{{ $item->catatan_verifikator }}</textarea>
                                                            </div>

                                                            <div class="flex justify-end gap-2 pt-2">
                                                                <button type="button" @click="openModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                                <button type="submit" class="sikat-btn-primary text-xs">Simpan Keputusan</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @endcan
                                        <a href="{{ route('sppd.pengeluaran.index', $item->sppd) }}" class="sikat-btn-secondary text-xs py-1 px-2.5">
                                            Buka SPPD
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-xs text-slate-400">
                                    Tidak ada data pengeluaran riil yang sesuai kriteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pengeluaranList->hasPages())
                <div class="border-t border-slate-100 p-4">
                    {{ $pengeluaranList->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
