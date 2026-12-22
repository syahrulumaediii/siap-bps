@props(['isAdmin' => false])

<div
    x-data="{
        terbuka: false,
        mode: 'list', // 'list', 'detail_agenda', 'detail_cuti'
        dateStr: '',
        dateLabel: '',
        kegiatanList: [],
        cutiList: [],
        totalEvents: 0,
        agendaCreateUrl: '',
        cutiCreateUrl: '',
        selectedItem: null,
        isAdmin: @js($isAdmin),

        buka(detail) {
            this.dateStr = detail.dateStr || '';
            this.dateLabel = detail.dateLabel || '';
            this.kegiatanList = detail.kegiatanList || [];
            this.cutiList = detail.cutiList || [];
            this.totalEvents = (detail.kegiatanList?.length || 0) + (detail.cutiList?.length || 0);
            this.agendaCreateUrl = detail.agendaCreateUrl || '';
            this.cutiCreateUrl = detail.cutiCreateUrl || '';
            this.selectedItem = null;
            this.mode = 'list';
            this.terbuka = true;
            this.$nextTick(() => this.$refs.tombolTutup?.focus());
        },

        bukaCutiLangsung(cutiData) {
            this.selectedItem = cutiData || {};
            this.mode = 'detail_cuti';
            this.terbuka = true;
            this.$nextTick(() => this.$refs.tombolTutup?.focus());
        },

        tutup() {
            this.terbuka = false;
        },

        lihatDetailAgenda(agenda) {
            this.selectedItem = agenda;
            this.mode = 'detail_agenda';
        },

        lihatDetailCuti(cuti) {
            this.selectedItem = cuti;
            this.mode = 'detail_cuti';
        },

        kembaliKeDaftar() {
            this.mode = 'list';
            this.selectedItem = null;
        }
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', terbuka)"
    x-on:open-kalender-modal.window="buka($event.detail)"
    x-on:open-cuti-modal.window="bukaCutiLangsung($event.detail)"
    x-on:keydown.escape.window="terbuka && (mode !== 'list' ? kembaliKeDaftar() : tutup())"
>
    <template x-teleport="body">
        <div
            x-cloak
            x-show="terbuka"
            x-transition.opacity.duration.200ms
            class="fixed inset-0 z-[85] flex items-end justify-center bg-slate-950/60 p-3 backdrop-blur-sm sm:items-center sm:p-5"
            x-on:click.self="tutup()"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="terbuka"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                class="flex max-h-[88vh] w-full max-w-xl flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-950/20"
            >
                {{-- ==================== MODE 1: DAFTAR AGENDA & CUTI ==================== --}}
                <div x-show="mode === 'list'" class="flex flex-1 flex-col overflow-hidden">
                    {{-- Header Modal List --}}
                    <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <div class="flex items-start gap-3 min-w-0">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                                <x-icon name="calendar-days" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-base font-bold text-slate-900 truncate" x-text="dateLabel || 'Agenda & Cuti'"></h2>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    <span x-text="totalEvents > 0 ? (totalEvents + ' aktivitas tercatat pada tanggal ini') : 'Tidak ada aktivitas pada tanggal ini'"></span>
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none"
                            x-on:click="tutup()"
                            x-ref="tombolTutup"
                            aria-label="Tutup popup"
                        >
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    {{-- Body Modal List --}}
                    <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6">
                        {{-- Seksi Agenda Kegiatan (DL) --}}
                        <template x-if="kegiatanList.length > 0">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="grid h-5 min-w-5 place-items-center rounded bg-brand-600 px-1 text-[9px] font-bold text-white">DL</span>
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Kegiatan &amp; Perjalanan Dinas</h3>
                                    </div>
                                    <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-bold text-brand-700 ring-1 ring-brand-100" x-text="kegiatanList.length"></span>
                                </div>

                                <div class="space-y-2">
                                    <template x-for="agenda in kegiatanList" :key="agenda.id">
                                        <div
                                            x-on:click="lihatDetailAgenda(agenda)"
                                            class="group relative flex cursor-pointer items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-brand-300 hover:bg-brand-50/40 hover:shadow"
                                        >
                                            <div class="flex items-start gap-3 min-w-0">
                                                <span
                                                    class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-lg text-[10px] font-extrabold text-white shadow-sm"
                                                    :style="'background-color: ' + (agenda.color || '#2563EB')"
                                                >DL</span>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-bold text-slate-900 group-hover:text-brand-700 truncate" x-text="agenda.kegiatan || 'Agenda Kegiatan'"></p>
                                                    <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                                                        <span class="font-medium text-slate-700" x-text="agenda.pegawai"></span>
                                                        <span class="text-slate-300">•</span>
                                                        <span x-text="agenda.tujuan ? 'Tujuan: ' + agenda.tujuan : agenda.jenis_kepentingan"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="flex shrink-0 items-center gap-1 text-xs font-semibold text-brand-600 group-hover:translate-x-0.5 transition">
                                                <span>Detail</span>
                                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Seksi Cuti (CT) --}}
                        <template x-if="cutiList.length > 0">
                            <div class="space-y-2.5 pt-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="grid h-5 min-w-5 place-items-center rounded bg-slate-500 px-1 text-[9px] font-bold text-white">CT</span>
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Cuti Pegawai</h3>
                                    </div>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-bold text-slate-700 ring-1 ring-slate-200" x-text="cutiList.length"></span>
                                </div>

                                <div class="space-y-2">
                                    <template x-for="cuti in cutiList" :key="cuti.id">
                                        <div
                                            x-on:click="lihatDetailCuti(cuti)"
                                            class="group relative flex cursor-pointer items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-slate-400 hover:bg-slate-50/70 hover:shadow"
                                        >
                                            <div class="flex items-start gap-3 min-w-0">
                                                <span
                                                    class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-lg text-[10px] font-extrabold text-white shadow-sm"
                                                    :class="cuti.status === 'menunggu_persetujuan' ? 'bg-red-600' : 'bg-green-600'"
                                                >CT</span>
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <p class="text-sm font-bold text-slate-900 group-hover:text-slate-950 truncate" x-text="cuti.jenis_cuti || 'Cuti Pegawai'"></p>
                                                        <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600" x-text="cuti.durasi_hari ? cuti.durasi_hari + ' hari' : ''"></span>
                                                        <span
                                                            class="rounded px-1.5 py-0.5 text-[10px] font-bold"
                                                            :class="cuti.status === 'menunggu_persetujuan' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-green-50 text-green-700 ring-1 ring-green-200'"
                                                            x-text="cuti.status_label || (cuti.status === 'menunggu_persetujuan' ? 'Menunggu Persetujuan' : 'Disetujui')"
                                                        ></span>
                                                    </div>
                                                    <p class="mt-1 text-xs text-slate-500" x-text="cuti.pegawai + (cuti.nip ? ' (' + cuti.nip + ')' : '')"></p>
                                                </div>
                                            </div>

                                            <div class="flex shrink-0 items-center gap-1 text-xs font-semibold text-slate-600 group-hover:translate-x-0.5 transition">
                                                <span>Detail</span>
                                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- Kosong / Belum Ada Kegiatan --}}
                        <template x-if="totalEvents === 0">
                            <div class="py-8 text-center">
                                <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                    <x-icon name="calendar-check" class="h-6 w-6" />
                                </div>
                                <h3 class="mt-3 text-sm font-bold text-slate-800">Tidak ada jadwal pada tanggal ini</h3>
                                <p class="mt-1 text-xs text-slate-500">Anda dapat menjadwalkan agenda atau cuti baru untuk tanggal ini.</p>
                            </div>
                        </template>
                    </div>

                    {{-- Footer Modal List --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 sm:px-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                :href="agendaCreateUrl"
                                class="siap-btn-primary py-2 px-3 text-xs"
                            >
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Tambah Agenda</span>
                            </a>

                            <template x-if="isAdmin && cutiCreateUrl">
                                <a
                                    :href="cutiCreateUrl"
                                    class="siap-btn-secondary py-2 px-3 text-xs"
                                >
                                    <x-icon name="calendar-off" class="h-3.5 w-3.5" />
                                    <span>Tambah Cuti</span>
                                </a>
                            </template>
                        </div>

                        <button
                            type="button"
                            class="siap-btn-secondary py-2 px-3 text-xs"
                            x-on:click="tutup()"
                        >
                            Tutup
                        </button>
                    </div>
                </div>

                {{-- ==================== MODE 2: DETAIL AGENDA ==================== --}}
                <div x-show="mode === 'detail_agenda'" class="flex flex-1 flex-col overflow-hidden">
                    {{-- Header Modal Detail Agenda --}}
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 transition hover:text-brand-600 focus:outline-none"
                            x-on:click="kembaliKeDaftar()"
                        >
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span>Kembali ke Daftar</span>
                        </button>

                        <h2 class="text-sm font-bold text-slate-900">Detail Kegiatan (DL)</h2>

                        <button
                            type="button"
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none"
                            x-on:click="tutup()"
                            aria-label="Tutup popup"
                        >
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    {{-- Body Modal Detail Agenda --}}
                    <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6" x-if="selectedItem">
                        {{-- Banner Judul Kegiatan --}}
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                            <div class="flex items-center gap-2">
                                <span
                                    class="grid h-5 min-w-5 place-items-center rounded px-1.5 text-[9px] font-extrabold text-white"
                                    :style="'background-color: ' + (selectedItem?.color || '#2563EB')"
                                >DL</span>
                                <span class="rounded bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700 ring-1 ring-brand-100" x-text="selectedItem?.tim || 'Tim'"></span>
                                <span class="rounded bg-slate-200 px-2 py-0.5 text-[10px] font-semibold text-slate-700" x-text="selectedItem?.jenis_kepentingan || 'Dinas Luar'"></span>
                            </div>
                            <h3 class="mt-2 text-base font-bold text-slate-950" x-text="selectedItem?.kegiatan || '—'"></h3>
                            <p class="mt-0.5 text-xs text-slate-500" x-text="selectedItem?.kode_kegiatan ? 'Kode: ' + selectedItem.kode_kegiatan : ''"></p>
                        </div>

                        {{-- Grid Data Agenda --}}
                        <div class="grid gap-3.5 sm:grid-cols-2 text-xs">
                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pegawai Pelaksana</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedItem?.pegawai || '—'"></p>
                                <p class="mt-0.5 font-mono text-[11px] text-slate-500" x-text="selectedItem?.nip ? 'NIP. ' + selectedItem.nip : ''"></p>
                            </div>

                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tujuan / Lokasi</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedItem?.tujuan || '—'"></p>
                            </div>

                            <div class="rounded-xl border border-slate-100 bg-white p-3 sm:col-span-2">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu &amp; Durasi Pelaksanaan</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedItem?.tanggal_label || '—'"></p>
                                <p class="mt-0.5 text-[11px] text-slate-500" x-text="selectedItem?.durasi_hari ? 'Durasi: ' + selectedItem.durasi_hari + ' hari' : ''"></p>
                            </div>

                            <template x-if="selectedItem?.keterangan">
                                <div class="rounded-xl border border-slate-100 bg-white p-3 sm:col-span-2">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Keterangan Tambahan</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-700 whitespace-pre-line" x-text="selectedItem.keterangan"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Footer Modal Detail Agenda --}}
                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 sm:px-6">
                        <button
                            type="button"
                            class="siap-btn-secondary py-2 px-3 text-xs"
                            x-on:click="kembaliKeDaftar()"
                        >
                            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                            <span>Kembali ke Daftar</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <template x-if="selectedItem?.detail_url">
                                <a
                                    :href="selectedItem.detail_url"
                                    class="siap-btn-primary py-2 px-3.5 text-xs"
                                >
                                    <span>Buka Halaman Agenda</span>
                                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                                </a>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- ==================== MODE 3: DETAIL CUTI ==================== --}}
                <div x-show="mode === 'detail_cuti'" class="flex flex-1 flex-col overflow-hidden">
                    {{-- Header Modal Detail Cuti --}}
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 transition hover:text-brand-600 focus:outline-none"
                            x-on:click="totalEvents > 0 ? kembaliKeDaftar() : tutup()"
                        >
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span x-text="totalEvents > 0 ? 'Kembali ke Daftar' : 'Tutup'"></span>
                        </button>

                        <h2 class="text-sm font-bold text-slate-900">Informasi Cuti (CT)</h2>

                        <button
                            type="button"
                            class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none"
                            x-on:click="tutup()"
                            aria-label="Tutup popup"
                        >
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    {{-- Body Modal Detail Cuti --}}
                    <div class="flex-1 space-y-4 overflow-y-auto p-5 sm:p-6" x-if="selectedItem">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    class="grid h-5 min-w-5 place-items-center rounded px-1.5 text-[9px] font-extrabold text-white"
                                    :class="selectedItem?.status === 'menunggu_persetujuan' ? 'bg-red-600' : 'bg-green-600'"
                                >CT</span>
                                <span class="rounded bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-slate-700" x-text="selectedItem?.jenis_cuti || 'Cuti'"></span>
                                <span
                                    class="rounded px-2 py-0.5 text-[10px] font-bold"
                                    :class="selectedItem?.status === 'menunggu_persetujuan' ? 'bg-red-50 text-red-700 ring-1 ring-red-200' : 'bg-green-50 text-green-700 ring-1 ring-green-200'"
                                    x-text="selectedItem?.status_label || (selectedItem?.status === 'menunggu_persetujuan' ? 'Menunggu Persetujuan' : 'Disetujui')"
                                ></span>
                            </div>
                            <h3 class="mt-2 text-base font-bold text-slate-950" x-text="selectedItem?.pegawai || '—'"></h3>
                            <p class="mt-0.5 font-mono text-xs text-slate-500" x-text="selectedItem?.nip ? 'NIP. ' + selectedItem.nip : ''"></p>
                        </div>

                        <div class="grid gap-3.5 sm:grid-cols-2 text-xs">
                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal Mulai</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedItem?.tanggal_mulai_label || selectedItem?.tanggal_mulai || '—'"></p>
                            </div>

                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal Selesai</p>
                                <p class="mt-1 text-sm font-semibold text-slate-900" x-text="selectedItem?.tanggal_selesai_label || selectedItem?.tanggal_selesai || '—'"></p>
                            </div>

                            <div class="rounded-xl border border-slate-100 bg-white p-3 sm:col-span-2">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi Cuti</p>
                                <p class="mt-1 text-sm font-semibold text-slate-800" x-text="selectedItem?.durasi_hari ? selectedItem.durasi_hari + ' hari kerja' : '—'"></p>
                            </div>

                            <template x-if="selectedItem?.keterangan">
                                <div class="rounded-xl border border-slate-100 bg-white p-3 sm:col-span-2">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Keterangan Cuti</p>
                                    <p class="mt-1 text-xs leading-relaxed text-slate-700 whitespace-pre-line" x-text="selectedItem.keterangan"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Footer Modal Detail Cuti --}}
                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 sm:px-6">
                        <button
                            type="button"
                            class="siap-btn-secondary py-2 px-3 text-xs"
                            x-on:click="totalEvents > 0 ? kembaliKeDaftar() : tutup()"
                        >
                            <x-icon name="arrow-left" class="h-3.5 w-3.5" />
                            <span x-text="totalEvents > 0 ? 'Kembali ke Daftar' : 'Tutup'"></span>
                        </button>

                        @if ($isAdmin)
                            <template x-if="selectedItem?.edit_url">
                                <a
                                    :href="selectedItem.edit_url"
                                    class="siap-btn-primary py-2 px-3.5 text-xs"
                                >
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />
                                    <span>Ubah Cuti</span>
                                </a>
                            </template>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

