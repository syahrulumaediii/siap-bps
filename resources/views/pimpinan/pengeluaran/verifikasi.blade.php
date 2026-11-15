<x-app-layout>
    @php
        $currentUser = auth()->user();
        $roleLabel = $currentUser->role?->label() ?? 'Verifikator';
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Verifikasi Pengeluaran Riil"
            description="Pemeriksaan bukti fisik nota, realisasi biaya perjalanan dinas pegawai, serta keputusan persetujuan atau revisi."
            eyebrow="Pimpinan / Keuangan / Verifikasi Pengeluaran"
        >
            <x-slot name="actions">
                <span class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50/80 px-3.5 py-2 text-xs font-semibold text-brand-800">
                    <x-icon name="shield-check" class="h-4 w-4 text-brand-600" />
                    <span>Otoritas Aktif: <strong>{{ $roleLabel }}</strong></span>
                </span>
            </x-slot>
        </x-page-header>

        {{-- Info Alur Singkat Sesuai Role --}}
        <div class="flex flex-col gap-3 rounded-2xl border border-slate-200/80 bg-white px-5 py-3.5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3 text-xs text-slate-600">
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                    <x-icon name="info" class="h-4 w-4" />
                </span>
                <div>
                    <span class="font-bold text-slate-900">Alur Verifikasi Pengeluaran (3 Role):</span>
                    <span>
                        <strong>Pegawai</strong> menginput pengeluaran riil (otomatis berstatus <em>Diajukan</em>) &rarr;
                        <strong>Administrator / Pimpinan</strong> memeriksa bukti &amp; menyetujui atau meminta revisi &rarr;
                        Pengeluaran yang diinput langsung oleh <strong>Administrator</strong> otomatis berstatus <em>Diverifikasi</em>.
                    </span>
                </div>
            </div>
        </div>

        {{-- Statistik Verifikasi (KPI Cards) --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="siap-card p-4">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-600 ring-1 ring-slate-200">
                        <x-icon name="clipboard-list" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-slate-100 text-slate-600 text-[10px]">Total Item</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Pengeluaran Dicatat</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ number_format($stats['total']) }}</p>
                <span class="mt-1 block text-[11px] text-slate-400">Seluruh item perjalanan dinas</span>
            </div>

            <div class="siap-card border-l-4 border-l-blue-500 p-4">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-blue-50 text-blue-600 ring-1 ring-blue-100">
                        <x-icon name="clock" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-blue-50 text-blue-700 text-[10px] font-semibold">Antrean</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Menunggu Verifikasi</p>
                <p class="mt-1 text-2xl font-extrabold text-blue-700">{{ number_format($stats['diajukan']) }}</p>
                <span class="mt-1 block text-[11px] font-medium text-blue-600">Perlu diperiksa oleh {{ $roleLabel }}</span>
            </div>

            <div class="siap-card border-l-4 border-l-amber-500 p-4">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600 ring-1 ring-amber-100">
                        <x-icon name="refresh-cw" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-amber-50 text-amber-700 text-[10px] font-semibold">Perbaikan</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Perlu Revisi / Ditolak</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-700">{{ number_format($stats['revisi']) }} <span class="text-xs font-medium text-slate-400">/ {{ number_format($stats['ditolak'] ?? 0) }} ditolak</span></p>
                <span class="mt-1 block text-[11px] font-medium text-amber-600">Menunggu tindak lanjut pegawai</span>
            </div>

            <div class="siap-card border-l-4 border-l-emerald-500 p-4">
                <div class="flex items-start justify-between gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                        <x-icon name="shield-check" class="h-4 w-4" />
                    </span>
                    <span class="siap-badge bg-emerald-50 text-emerald-700 text-[10px] font-semibold">{{ number_format($stats['diverifikasi']) }} Disetujui</span>
                </div>
                <p class="mt-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Nominal Diverifikasi</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-700">Rp {{ number_format($stats['total_nominal_diverifikasi'], 0, ',', '.') }}</p>
                <span class="mt-1 block text-[11px] font-medium text-emerald-600">Realisasi pengeluaran sah</span>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="siap-card p-4 sm:p-5">
            <form action="{{ route('pimpinan.pengeluaran.verifikasi') }}" method="GET" class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-1.5">
                        @php
                            $tabs = [
                                '' => 'Semua Status',
                                'diajukan' => 'Diajukan',
                                'diverifikasi' => 'Diverifikasi',
                                'revisi' => 'Perlu Revisi',
                                'ditolak' => 'Ditolak',
                            ];
                        @endphp
                        @foreach ($tabs as $key => $label)
                            <a
                                href="{{ route('pimpinan.pengeluaran.verifikasi', array_filter(['status' => $key ?: null, 'pegawai_id' => $pegawaiId, 'jenis' => $jenisAktif, 'search' => $search])) }}"
                                class="rounded-xl px-3 py-1.5 text-xs font-semibold transition {{ (string) $statusAktif === (string) $key ? 'bg-brand-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                            >
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    @if ($search || $statusAktif || $pegawaiId || $jenisAktif)
                        <a href="{{ route('pimpinan.pengeluaran.verifikasi') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:underline">
                            <x-icon name="close" class="h-3.5 w-3.5" />
                            <span>Reset Filter</span>
                        </a>
                    @endif
                </div>

                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @if ($statusAktif)
                        <input type="hidden" name="status" value="{{ $statusAktif }}">
                    @endif

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Pegawai Pelaksana</label>
                        <select name="pegawai_id" class="siap-input w-full text-xs py-2" onchange="this.form.submit()">
                            <option value="">Semua Pegawai</option>
                            @foreach ($pegawaiList as $p)
                                <option value="{{ $p->id }}" @selected((string) $pegawaiId === (string) $p->id)>{{ $p->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Jenis Pengeluaran</label>
                        <select name="jenis" class="siap-input w-full text-xs py-2" onchange="this.form.submit()">
                            <option value="">Semua Jenis</option>
                            @foreach ($jenisOptions as $j)
                                <option value="{{ $j }}" @selected($jenisAktif === $j)>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-400">Pencarian Cepat</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="text"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Cari uraian, nomor surat tugas, tujuan, atau nama pegawai..."
                                class="siap-input w-full text-xs py-2"
                            >
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel Antrean Verifikasi --}}
        <section class="siap-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3.5 pl-6 pr-3">Tanggal</th>
                            <th class="px-3 py-3.5">Surat Tugas &amp; Pelaksana</th>
                            <th class="px-3 py-3.5">Jenis &amp; Uraian</th>
                            <th class="px-3 py-3.5">Bukti Nota</th>
                            <th class="px-3 py-3.5 text-right">Nominal</th>
                            <th class="px-3 py-3.5 text-center">Status Verifikasi</th>
                            <th class="py-3.5 pl-3 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($pengeluaranList as $item)
                            @php
                                $itemAgenda = $item->agenda;
                                $pelaksana = $itemAgenda?->user;
                                $nomorSurat = $itemAgenda?->no_surat_tugas ?: 'Agenda #'.$itemAgenda?->id;
                                $tujuan = $itemAgenda?->tujuanLabel() ?? '—';
                                $docUrl = $itemAgenda ? route('agenda.show', $itemAgenda) : '#';
                                $verifUrl = $itemAgenda ? route('agenda.pengeluaran.verifikasi', [$itemAgenda, $item]) : '#';
                                $indexUrl = $itemAgenda ? route('agenda.pengeluaran.index', $itemAgenda) : '#';
                                $buktiUrl = fn ($b) => $itemAgenda ? route('agenda.pengeluaran.bukti.download', [$itemAgenda, $item, $b]) : '#';
                            @endphp
                            <tr class="transition hover:bg-slate-50/75">
                                <td class="whitespace-nowrap py-4 pl-6 pr-3 font-semibold text-slate-800">
                                    {{ $item->tanggal_pengeluaran->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-3 py-4">
                                    <a href="{{ $docUrl }}" class="font-mono font-bold text-brand-700 hover:underline">
                                        {{ $nomorSurat }}
                                    </a>
                                    <div class="mt-0.5 text-xs font-semibold text-slate-900">{{ $pelaksana?->name ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">Tujuan: {{ $tujuan }}</div>
                                </td>
                                <td class="px-3 py-4">
                                    <span class="inline-flex rounded-lg bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-700">
                                        {{ $item->jenis_pengeluaran }}
                                    </span>
                                    <div class="mt-1 font-semibold text-slate-900">{{ $item->uraian }}</div>
                                    @if ($item->lokasi)
                                        <div class="text-[11px] text-slate-500">Lokasi: {{ $item->lokasi }}</div>
                                    @endif
                                    @if ($item->catatan_verifikator)
                                        <div class="mt-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-[11px] text-amber-800">
                                            <strong>Catatan:</strong> {{ $item->catatan_verifikator }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-3 py-4">
                                    @if ($item->bukti->isNotEmpty())
                                        <div class="flex flex-col gap-1">
                                            @foreach ($item->bukti as $b)
                                                <a href="{{ $buktiUrl($b) }}"
                                                   class="inline-flex items-center gap-1.5 text-[11px] font-medium text-brand-600 hover:text-brand-800 hover:underline">
                                                    <x-icon name="{{ $b->isPdf() ? 'file-text' : 'image' }}" class="h-3.5 w-3.5 shrink-0" />
                                                    <span class="max-w-[130px] truncate">{{ $b->nama_file }}</span>
                                                    <span class="text-slate-400">({{ $b->ukuranFormatted() }})</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-[11px] italic text-slate-400">Tanpa berkas bukti</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-right font-mono font-bold text-slate-900">
                                    {{ $item->nominalFormatted() }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold
                                        @if ($item->status_verifikasi === 'diverifikasi') bg-emerald-100 text-emerald-800
                                        @elseif ($item->status_verifikasi === 'revisi') bg-amber-100 text-amber-800
                                        @elseif ($item->status_verifikasi === 'ditolak') bg-rose-100 text-rose-800
                                        @elseif ($item->status_verifikasi === 'diajukan') bg-blue-100 text-blue-800
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $item->labelStatus() }}
                                    </span>
                                    @if ($item->verifikator)
                                        <div class="mt-1 text-[10px] text-slate-400">
                                            Oleh: <span class="font-medium text-slate-600">{{ $item->verifikator->name }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap py-4 pl-3 pr-6 text-right">
                                    <div class="flex items-center justify-end gap-1.5">
                                        @can('verify', $item)
                                            {{-- 1-Click Setujui Langsung jika belum diverifikasi --}}
                                            @if ($item->status_verifikasi !== 'diverifikasi')
                                                <form action="{{ $verifUrl }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="status_verifikasi" value="diverifikasi">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700"
                                                        title="Setujui Langsung Pengeluaran Ini"
                                                    >
                                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                                        <span>Setujui</span>
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Modal Keputusan Lengkap (Setujui / Revisi / Tolak dengan Catatan) --}}
                                            <div x-data="{ openModal: false }" class="inline">
                                                <button
                                                    type="button"
                                                    @click="openModal = true"
                                                    class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-700"
                                                >
                                                    <x-icon name="shield-check" class="h-3.5 w-3.5 text-brand-600" />
                                                    <span>{{ $item->status_verifikasi === 'diverifikasi' ? 'Ubah Status' : 'Keputusan' }}</span>
                                                </button>

                                                <template x-teleport="body">
                                                    <div
                                                        x-cloak
                                                        x-show="openModal"
                                                        x-transition.opacity
                                                        class="fixed inset-0 z-[80] flex items-center justify-center overflow-y-auto bg-slate-950/60 p-4 backdrop-blur-sm"
                                                        @keydown.escape.window="openModal = false"
                                                    >
                                                        <div @click.outside="openModal = false" class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl">
                                                            <div class="flex items-start gap-3">
                                                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                                                                    <x-icon name="shield-check" class="h-5 w-5" />
                                                                </span>
                                                                <div class="min-w-0 flex-1">
                                                                    <h3 class="text-base font-bold text-slate-950">Keputusan Verifikasi Pengeluaran</h3>
                                                                    <p class="mt-0.5 text-xs text-slate-500">
                                                                        {{ $pelaksana?->name ?? 'Pegawai' }} &bull; {{ $item->uraian }} ({{ $item->nominalFormatted() }})
                                                                    </p>
                                                                </div>
                                                            </div>

                                                            <form action="{{ $verifUrl }}" method="POST" class="mt-4 space-y-4">
                                                                @csrf
                                                                <div>
                                                                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">Keputusan Verifikasi</label>
                                                                    <select name="status_verifikasi" required class="siap-input mt-1.5 w-full text-xs">
                                                                        <option value="diverifikasi" @selected($item->status_verifikasi === 'diverifikasi')>✓ Setujui (Diverifikasi)</option>
                                                                        <option value="revisi" @selected($item->status_verifikasi === 'revisi')>↻ Minta Revisi Pegawai</option>
                                                                        <option value="ditolak" @selected($item->status_verifikasi === 'ditolak')>✕ Tolak Pengeluaran</option>
                                                                    </select>
                                                                </div>

                                                                <div>
                                                                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                                                                        Catatan Verifikator <span class="font-normal lowercase text-slate-400">(wajib jika revisi/tolak)</span>
                                                                    </label>
                                                                    <textarea
                                                                        name="catatan_verifikator"
                                                                        rows="3"
                                                                        class="siap-input mt-1.5 w-full text-xs"
                                                                        placeholder="Tuliskan catatan verifikasi, alasan revisi, atau penolakan..."
                                                                    >{{ $item->catatan_verifikator }}</textarea>
                                                                </div>

                                                                <div class="flex justify-end gap-2 pt-2">
                                                                    <button type="button" @click="openModal = false" class="siap-btn-secondary text-xs">Batal</button>
                                                                    <button type="submit" class="siap-btn-primary text-xs">
                                                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                                                        <span>Simpan Keputusan</span>
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        @endcan

                                        <a
                                            href="{{ $indexUrl }}"
                                            class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"
                                            title="Buka Daftar Pengeluaran"
                                        >
                                            <span>Detail</span>
                                            <x-icon name="arrow-right" class="h-3 w-3" />
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-xs text-slate-400">
                                    Belum ada data pengeluaran riil yang sesuai dengan filter pencarian.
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
