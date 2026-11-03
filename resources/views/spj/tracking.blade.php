<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Dashboard Pelacakan SPJ (Tracking)"
            description="Pemantauan transparan posisi berkas SPJ/SPG seperti pelacakan paket, mulai dari pengajuan hingga pencairan dana."
            eyebrow="Keuangan / SPJ / Dashboard Tracking"
        >
            <x-slot name="actions">
                <a href="{{ route('spj.index') }}" class="sikat-btn-secondary">
                    <x-icon name="clipboard-list" class="h-4 w-4" />
                    Daftar SPJ
                </a>
                @can('create', \App\Models\Spj::class)
                    <a href="{{ route('spj.create') }}" class="sikat-btn-primary">
                        <x-icon name="plus" class="h-4 w-4" />
                        Buat SPJ Baru
                    </a>
                @endcan
            </x-slot>
        </x-page-header>

        {{-- 6 KARTU STATISTIK TRACKING SPJ --}}
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
            {{-- 1. Draft --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'draft'])) }}"
               class="sikat-card p-4 transition hover:border-slate-400 {{ $statusAktif === 'draft' ? 'ring-2 ring-slate-600 bg-slate-50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">SPJ Draft</span>
                <p class="mt-2 text-2xl font-bold text-slate-700">{{ number_format($stats['draft']) }}</p>
                <span class="mt-1 block text-[10px] text-slate-400">Penyusunan berkas</span>
            </a>

            {{-- 2. Diajukan --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'diajukan'])) }}"
               class="sikat-card p-4 transition hover:border-blue-400 border-l-4 border-l-blue-500 {{ $statusAktif === 'diajukan' ? 'ring-2 ring-blue-500 bg-blue-50/50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">SPJ Diajukan</span>
                <p class="mt-2 text-2xl font-bold text-blue-700">{{ number_format($stats['diajukan']) }}</p>
                <span class="mt-1 block text-[10px] text-blue-500">Menunggu antrean</span>
            </a>

            {{-- 3. Perlu Revisi --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'perlu_revisi'])) }}"
               class="sikat-card p-4 transition hover:border-amber-400 border-l-4 border-l-amber-500 {{ $statusAktif === 'perlu_revisi' ? 'ring-2 ring-amber-500 bg-amber-50/50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Perlu Revisi</span>
                <p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['perlu_revisi']) }}</p>
                <span class="mt-1 block text-[10px] text-amber-500">Perbaikan pegawai</span>
            </a>

            {{-- 4. Diverifikasi --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'diverifikasi'])) }}"
               class="sikat-card p-4 transition hover:border-teal-400 border-l-4 border-l-teal-500 {{ $statusAktif === 'diverifikasi' ? 'ring-2 ring-teal-500 bg-teal-50/50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Diverifikasi</span>
                <p class="mt-2 text-2xl font-bold text-teal-700">{{ number_format($stats['diverifikasi']) }}</p>
                <span class="mt-1 block text-[10px] text-teal-500">Dokumen lengkap</span>
            </a>

            {{-- 5. Proses Pencairan --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'proses_pencairan'])) }}"
               class="sikat-card p-4 transition hover:border-purple-400 border-l-4 border-l-purple-500 {{ $statusAktif === 'proses_pencairan' ? 'ring-2 ring-purple-500 bg-purple-50/50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-600">Pencairan</span>
                <p class="mt-2 text-2xl font-bold text-purple-700">{{ number_format($stats['proses_pencairan']) }}</p>
                <span class="mt-1 block text-[10px] text-purple-500">Proses bendahara</span>
            </a>

            {{-- 6. Dicairkan --}}
            <a href="{{ route('spj.tracking', array_merge(request()->query(), ['status' => 'dicairkan'])) }}"
               class="sikat-card p-4 transition hover:border-emerald-400 border-l-4 border-l-emerald-500 {{ $statusAktif === 'dicairkan' ? 'ring-2 ring-emerald-500 bg-emerald-50/50' : '' }}">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">SPJ Dicairkan</span>
                <p class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($stats['dicairkan']) }}</p>
                <span class="mt-1 block text-[10px] text-emerald-500">Selesai terbayar</span>
            </a>
        </div>

        {{-- FILTER BAR PENCARIAN & FILTER KELOMPOK --}}
        <div class="sikat-card p-4">
            <form action="{{ route('spj.tracking') }}" method="GET" class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 items-end text-xs">
                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Status</label>
                    <select name="status" class="sikat-input w-full text-xs py-1.5">
                        <option value="">Semua Status</option>
                        @foreach ($semuaStatus as $s)
                            <option value="{{ $s }}" @selected($statusAktif === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Jenis SPJ</label>
                    <select name="jenis_spj" class="sikat-input w-full text-xs py-1.5">
                        <option value="">Semua Jenis</option>
                        @foreach ($semuaJenisSpj as $j)
                            <option value="{{ $j }}" @selected($jenisSpjAktif === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Pegawai</label>
                    <select name="pegawai_id" class="sikat-input w-full text-xs py-1.5">
                        <option value="">Semua Pegawai</option>
                        @foreach ($daftarPegawai as $p)
                            <option value="{{ $p->id }}" @selected($pegawaiAktif == $p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Tim</label>
                    <select name="tim_id" class="sikat-input w-full text-xs py-1.5">
                        <option value="">Semua Tim</option>
                        @foreach ($daftarTim as $t)
                            <option value="{{ $t->id }}" @selected($timAktif == $t->id)>{{ $t->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-slate-600 mb-1">Tahun / Bulan</label>
                    <div class="flex gap-1">
                        <select name="bulan" class="sikat-input w-1/2 text-xs py-1.5">
                            <option value="">Bulan</option>
                            @for ($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected($bulanAktif == $m)>{{ date('M', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endfor
                        </select>
                        <input type="number" name="tahun" value="{{ $tahunAktif }}" class="sikat-input w-1/2 text-xs py-1.5">
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="sikat-btn-primary w-full text-xs py-2 justify-center">Filter</button>
                    <a href="{{ route('spj.tracking') }}" class="sikat-btn-secondary text-xs py-2 justify-center">Reset</a>
                </div>
            </form>
        </div>

        {{-- 4 TABEL SECTIONS: TERBARU, MENUNGGU TINDAKAN, PERLU REVISI, LEWAT BATAS WAKTU --}}
        <div x-data="{ tabAktif: 'tindakan' }" class="space-y-4">
            <div class="flex flex-wrap items-center gap-2 border-b border-slate-200">
                <button type="button" @click="tabAktif = 'tindakan'"
                        :class="tabAktif === 'tindakan' ? 'border-indigo-600 text-indigo-600 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-800'"
                        class="px-4 py-2.5 text-xs">
                    Menunggu Tindakan Saya ({{ $spjMenungguTindakan->count() }})
                </button>
                <button type="button" @click="tabAktif = 'terbaru'"
                        :class="tabAktif === 'terbaru' ? 'border-indigo-600 text-indigo-600 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-800'"
                        class="px-4 py-2.5 text-xs">
                    SPJ Terbaru ({{ $spjTerbaru->count() }})
                </button>
                <button type="button" @click="tabAktif = 'revisi'"
                        :class="tabAktif === 'revisi' ? 'border-amber-600 text-amber-600 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-800'"
                        class="px-4 py-2.5 text-xs">
                    Perlu Revisi ({{ $spjPerluRevisi->count() }})
                </button>
                <button type="button" @click="tabAktif = 'terlewat'"
                        :class="tabAktif === 'terlewat' ? 'border-rose-600 text-rose-600 border-b-2 font-bold' : 'text-slate-500 hover:text-slate-800'"
                        class="px-4 py-2.5 text-xs">
                    Melewati Batas Waktu > 3 Hari ({{ $spjMelewatiBatas->count() }})
                </button>
            </div>

            {{-- 1. TABEL: MENUNGGU TINDAKAN SAYA --}}
            <div x-show="tabAktif === 'tindakan'" class="sikat-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3">Nomor SPJ</th>
                                <th class="px-3 py-3.5">Agenda & Jenis</th>
                                <th class="px-3 py-3.5">Pegawai</th>
                                <th class="px-3 py-3.5 text-right">Nominal Diajukan</th>
                                <th class="px-3 py-3.5 text-center">Status</th>
                                <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($spjMenungguTindakan as $spj)
                                <tr class="hover:bg-slate-50/75">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-bold text-slate-900">
                                        <a href="{{ route('spj.show', $spj) }}" class="text-indigo-600 hover:underline">
                                            {{ $spj->nomor_spj ?: 'SPJ #'.$spj->id }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5">
                                        <div class="font-medium text-slate-900">{{ $spj->agenda->nama_kegiatan }}</div>
                                        <span class="text-[10px] text-slate-400">{{ $spj->jenis_spj }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">{{ $spj->pembuat?->name }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">{{ $spj->nominalDiajukanFormatted() }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ $spj->labelStatus() }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-primary text-xs py-1 px-3">
                                            Tindak Lanjut
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-xs text-slate-400">
                                        Tidak ada berkas SPJ yang menunggu tindakan Anda saat ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 2. TABEL: SPJ TERBARU --}}
            <div x-show="tabAktif === 'terbaru'" style="display: none;" class="sikat-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3">Nomor SPJ</th>
                                <th class="px-3 py-3.5">Agenda</th>
                                <th class="px-3 py-3.5">Pegawai</th>
                                <th class="px-3 py-3.5 text-right">Nominal Diajukan</th>
                                <th class="px-3 py-3.5 text-center">Status</th>
                                <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($spjTerbaru as $spj)
                                <tr class="hover:bg-slate-50/75">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-bold text-slate-900">
                                        <a href="{{ route('spj.show', $spj) }}" class="text-indigo-600 hover:underline">
                                            {{ $spj->nomor_spj ?: 'SPJ #'.$spj->id }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-3.5 font-medium text-slate-900">{{ $spj->agenda->nama_kegiatan }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5">{{ $spj->pembuat?->name }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">{{ $spj->nominalDiajukanFormatted() }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $spj->labelStatus() }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-secondary text-xs py-1 px-3">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-xs text-slate-400">Belum ada SPJ terbaru.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 3. TABEL: SPJ PERLU REVISI --}}
            <div x-show="tabAktif === 'revisi'" style="display: none;" class="sikat-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-amber-50 text-[11px] font-bold uppercase tracking-wider text-amber-900">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3">Nomor SPJ</th>
                                <th class="px-3 py-3.5">Pegawai</th>
                                <th class="px-3 py-3.5">Catatan Revisi</th>
                                <th class="px-3 py-3.5 text-right">Nominal</th>
                                <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($spjPerluRevisi as $spj)
                                <tr class="hover:bg-slate-50/75">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-bold text-slate-900">
                                        <a href="{{ route('spj.show', $spj) }}" class="text-indigo-600 hover:underline">
                                            {{ $spj->nomor_spj ?: 'SPJ #'.$spj->id }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">{{ $spj->pembuat?->name }}</td>
                                    <td class="px-3 py-3.5 text-amber-800">
                                        {{ $spj->histories()->where('status', 'perlu_revisi')->latest('id')->value('catatan') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-right font-bold text-slate-900">{{ $spj->nominalDiajukanFormatted() }}</td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-secondary text-xs py-1 px-3">
                                            Perbaiki
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-xs text-slate-400">Tidak ada SPJ yang perlu revisi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- 4. TABEL: MELEWATI BATAS WAKTU (> 3 HARI) --}}
            <div x-show="tabAktif === 'terlewat'" style="display: none;" class="sikat-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                        <thead class="bg-rose-50 text-[11px] font-bold uppercase tracking-wider text-rose-900">
                            <tr>
                                <th class="py-3.5 pl-6 pr-3">Nomor SPJ</th>
                                <th class="px-3 py-3.5">Pegawai</th>
                                <th class="px-3 py-3.5">Status Saat Ini</th>
                                <th class="px-3 py-3.5">Penanggung Jawab</th>
                                <th class="px-3 py-3.5 text-center">Tertahan Sejak</th>
                                <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($spjMelewatiBatas as $spj)
                                <tr class="hover:bg-slate-50/75">
                                    <td class="whitespace-nowrap py-3.5 pl-6 pr-3 font-bold text-slate-900">
                                        <a href="{{ route('spj.show', $spj) }}" class="text-rose-600 hover:underline">
                                            {{ $spj->nomor_spj ?: 'SPJ #'.$spj->id }}
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5">{{ $spj->pembuat?->name }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold bg-rose-100 text-rose-800">
                                            {{ $spj->labelStatus() }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-3.5 font-medium text-slate-800">{{ $spj->currentHandler?->name ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-3 py-3.5 text-center text-slate-500 font-mono">
                                        {{ $spj->updated_at->diffForHumans() }}
                                    </td>
                                    <td class="whitespace-nowrap py-3.5 pl-3 pr-6 text-right">
                                        <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-danger text-xs py-1 px-3">
                                            Percepat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-xs text-slate-400">Seluruh SPJ diproses tepat waktu (&le; 3 hari).</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
