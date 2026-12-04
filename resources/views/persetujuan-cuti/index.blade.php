<x-app-layout>
    <div class="space-y-6" x-data="{
        modalSetujuiOpen: false,
        namaPegawaiSetujui: '',
        tanggalSetujui: '',
        formActionSetujui: '',
        bukaModalSetujui(nama, tanggal, url) {
            this.namaPegawaiSetujui = nama;
            this.tanggalSetujui = tanggal;
            this.formActionSetujui = url;
            this.modalSetujuiOpen = true;
        },
        modalTolakOpen: false,
        cutiIdTolak: null,
        namaPegawaiTolak: '',
        formActionTolak: '',
        bukaModalTolak(id, nama, url) {
            this.cutiIdTolak = id;
            this.namaPegawaiTolak = nama;
            this.formActionTolak = url;
            this.modalTolakOpen = true;
        }
    }">
        <x-page-header
            title="Persetujuan Cuti Tim"
            description="Tinjau dan proses permohonan cuti dari anggota tim kerja yang Anda pimpin."
            eyebrow="Kepala Tim / Persetujuan Cuti"
        >
            <x-slot name="actions">
                @if ($pendingCount > 0)
                    <span class="inline-flex items-center gap-2 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800 shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ $pendingCount }} Pengajuan Menunggu ACC
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600">
                        <x-icon name="check-circle" class="h-4 w-4 text-emerald-600" />
                        Semua Pengajuan Telah Diproses
                    </span>
                @endif
            </x-slot>
        </x-page-header>

        {{-- Info Tim yang Dipimpin --}}
        @if ($isKepalaTim && $timDipimpin->isNotEmpty())
            <div class="flex flex-wrap items-center gap-3 rounded-2xl border border-indigo-100 bg-indigo-50/60 p-4">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-indigo-200">
                    <x-icon name="shield-check" class="h-5 w-5" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-900">Peran Anda sebagai Kepala Tim</p>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        @foreach ($timDipimpin as $tim)
                            <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-bold text-white shadow-sm" style="background-color: {{ $tim->warna }}">
                                <span class="h-2 w-2 rounded-full bg-white"></span>
                                {{ $tim->nama }} ({{ $tim->users->count() }} Anggota)
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <section class="siap-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('persetujuan-cuti.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="flex-1">
                        <x-input-label for="cari" value="Cari Pegawai" />
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="search" class="h-4 w-4" />
                            </span>
                            <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="Cari nama atau NIP anggota tim..." />
                        </div>
                    </div>

                    <div class="w-full sm:w-48">
                        <x-input-label for="status" value="Filter Status" />
                        <x-select-input id="status" name="status" class="mt-2">
                            <option value="">Semua status</option>
                            <option value="menunggu_persetujuan" @selected($status === 'menunggu_persetujuan')>Menunggu Persetujuan</option>
                            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                        </x-select-input>
                    </div>

                    <div class="flex gap-2">
                        @if ($search !== '' || $status !== '')
                            <a href="{{ route('persetujuan-cuti.index') }}" class="siap-btn-secondary" title="Atur ulang filter">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($cuti->isEmpty())
                <x-empty-state
                    title="{{ $search !== '' || $status !== '' ? 'Pengajuan cuti tidak ditemukan' : 'Belum ada pengajuan cuti anggota tim' }}"
                    description="{{ $search !== '' || $status !== '' ? 'Coba ganti filter atau kata kunci pencarian.' : 'Ketika anggota tim mengajukan cuti, permohonan akan tampil di halaman ini untuk Anda setujui (ACC).' }}"
                    icon="calendar-off"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[900px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">Pegawai Pemohon</th>
                                <th class="px-5 py-3.5">Jenis Cuti</th>
                                <th class="px-5 py-3.5">Rentang Tanggal</th>
                                <th class="px-5 py-3.5">Durasi</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Keterangan / Alasan</th>
                                <th class="px-5 py-3.5 text-right">Aksi Kepala Tim</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($cuti as $item)
                                <tr class="transition hover:bg-slate-50/60 {{ $item->isMenunggu() ? 'bg-amber-50/30' : '' }}">
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <div>
                                            <p class="text-xs font-bold text-slate-900">{{ $item->user?->name ?? 'Pegawai' }}</p>
                                            <p class="font-mono text-[10px] text-slate-400">NIP {{ $item->user?->nip ?? '-' }}</p>
                                            @if ($item->user?->tim)
                                                <span class="mt-0.5 inline-block text-[10px] font-semibold text-brand-600">
                                                    {{ $item->user->tim->nama }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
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
                                        <span class="siap-badge bg-brand-50 text-brand-700">{{ $item->durasiHari() }} hari</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($item->isMenunggu())
                                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-800 shadow-sm">
                                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Perlu ACC
                                            </span>
                                        @elseif ($item->isDisetujui())
                                            <div>
                                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-800">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                    Disetujui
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
                                    <td class="max-w-xs px-5 py-4 text-xs leading-5 text-slate-600">
                                        {{ $item->keterangan ?: '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        @if ($item->isMenunggu())
                                            <div class="flex items-center justify-end gap-2">
                                                {{-- Tombol ACC Cuti --}}
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white shadow-sm shadow-emerald-600/30 transition hover:bg-emerald-700"
                                                    x-on:click="bukaModalSetujui('{{ addslashes($item->user?->name ?? 'Pegawai') }}', '{{ addslashes($item->tanggalLabel()) }}', '{{ route('persetujuan-cuti.setujui', $item) }}')"
                                                >
                                                    <x-icon name="check" class="h-4 w-4" />
                                                    Setujui (ACC)
                                                </button>

                                                {{-- Tombol Tolak Cuti --}}
                                                <button
                                                    type="button"
                                                    class="inline-flex items-center gap-1.5 rounded-xl border border-rose-200 bg-white px-3 py-1.5 text-xs font-bold text-rose-600 shadow-sm transition hover:bg-rose-50"
                                                    x-on:click="bukaModalTolak({{ $item->id }}, '{{ addslashes($item->user?->name ?? 'Pegawai') }}', '{{ route('persetujuan-cuti.tolak', $item) }}')"
                                                >
                                                    <x-icon name="x" class="h-4 w-4" />
                                                    Tolak
                                                </button>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-400">Selesai diproses</span>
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
                        dari <span class="font-semibold text-slate-700">{{ $cuti->total() }}</span> pengajuan
                    </p>
                    {{ $cuti->links() }}
                </div>
            @endif
        </section>

        {{-- Modal Setujui (ACC) Pengajuan Cuti --}}
        <div
            x-cloak
            x-show="modalSetujuiOpen"
            x-transition.opacity
            x-on:keydown.escape.window="modalSetujuiOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" x-on:click="modalSetujuiOpen = false"></div>

            <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-900/10">
                <div class="flex items-start gap-4">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-100 text-emerald-600">
                        <x-icon name="check-circle" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Konfirmasi Persetujuan Cuti</h3>
                        <p class="mt-1 text-xs leading-5 text-slate-500">
                            Anda akan menyetujui (ACC) pengajuan cuti untuk <strong class="text-slate-800" x-text="namaPegawaiSetujui"></strong>
                            pada tanggal <strong class="text-slate-800" x-text="tanggalSetujui"></strong>.
                        </p>
                    </div>
                </div>

                <form method="POST" x-bind:action="formActionSetujui" class="mt-6 flex items-center justify-end gap-2">
                    @csrf
                    <button
                        type="button"
                        class="siap-btn-secondary"
                        x-on:click="modalSetujuiOpen = false"
                    >
                        Batal
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm shadow-emerald-600/30 transition hover:bg-emerald-700"
                    >
                        <x-icon name="check" class="h-4 w-4" />
                        Ya, Setujui (ACC)
                    </button>
                </form>
            </div>
        </div>

        {{-- Modal Tolak Pengajuan Cuti --}}
        <div
            x-cloak
            x-show="modalTolakOpen"
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
        >
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" x-on:click="modalTolakOpen = false"></div>

            <div class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-2xl ring-1 ring-slate-900/10">
                <div class="flex items-start gap-4">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-rose-100 text-rose-600">
                        <x-icon name="alert-triangle" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Tolak Permohonan Cuti</h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Berikan catatan atau alasan penolakan cuti untuk pegawai <strong x-text="namaPegawaiTolak"></strong>.
                        </p>
                    </div>
                </div>

                <form method="POST" x-bind:action="formActionTolak" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <x-input-label for="catatan_penolakan" value="Alasan Penolakan *" />
                        <x-textarea-input
                            id="catatan_penolakan"
                            name="catatan_penolakan"
                            rows="3"
                            class="mt-1.5"
                            placeholder="Contoh: Jadwal bertabrakan dengan survei prioritas lapangan..."
                            required
                        />
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button
                            type="button"
                            class="siap-btn-secondary"
                            x-on:click="modalTolakOpen = false"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-rose-700"
                        >
                            <x-icon name="x" class="h-4 w-4" />
                            Tolak Cuti
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

