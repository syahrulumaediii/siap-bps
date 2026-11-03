@props(['isAdmin' => false])

<div
    x-data="{
        terbuka: false,
        cuti: {},
        buka(data) {
            this.cuti = data ?? {};
            this.terbuka = true;
            this.$nextTick(() => this.$refs.tombolTutup?.focus());
        },
        tutup() {
            this.terbuka = false;
        },
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', terbuka)"
    x-on:open-cuti-modal.window="buka($event.detail)"
    x-on:keydown.escape.window="terbuka && tutup()"
>
    <template x-teleport="body">
        <div
            x-cloak
            x-show="terbuka"
            x-transition.opacity
            class="fixed inset-0 z-[85] flex items-end justify-center bg-slate-950/60 p-4 backdrop-blur-sm sm:items-center"
            x-on:click.self="tutup()"
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-modal-cuti"
        >
            <div
                x-show="terbuka"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-3 sm:scale-95"
                class="w-full max-w-lg overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-2xl shadow-slate-950/20"
            >
                <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-4 sm:px-6">
                    <div class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-slate-500">
                            <x-icon name="calendar-off" class="h-5 w-5" />
                        </span>
                        <div>
                            <h2 id="judul-modal-cuti" class="text-base font-bold text-slate-950">Informasi Cuti</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Ringkasan jadwal cuti pegawai.</p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15"
                        x-on:click="tutup()"
                        x-ref="tombolTutup"
                        aria-label="Tutup informasi cuti"
                    >
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <div class="space-y-5 p-5 sm:p-6">
                    @if ($isAdmin)
                        <div class="rounded-2xl border border-slate-200 bg-slate-50/70 px-4 py-3.5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pegawai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-900" x-text="cuti.pegawai || '—'"></p>
                            <p class="mt-0.5 font-mono text-xs text-slate-500" x-text="cuti.nip || '—'"></p>
                        </div>
                    @endif

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Jenis Cuti</p>
                            <p class="mt-1">
                                <span class="sikat-badge bg-slate-100 text-slate-700" x-text="cuti.jenis_cuti || '—'"></span>
                            </p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal Mulai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800" x-text="cuti.tanggal_mulai_label || cuti.tanggal_mulai || '—'"></p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tanggal Selesai</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800" x-text="cuti.tanggal_selesai_label || cuti.tanggal_selesai || '—'"></p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Durasi</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800" x-text="cuti.durasi_hari ? cuti.durasi_hari + ' hari' : '—'"></p>
                        </div>

                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Keterangan</p>
                            <p class="mt-1 whitespace-pre-line text-sm leading-6 text-slate-600" x-text="cuti.keterangan || 'Tidak ada keterangan'"></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-2.5 rounded-xl border border-brand-100 bg-brand-50/60 px-3.5 py-3 text-xs leading-5 text-brand-900/80">
                        <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                        <span>
                            @if ($isAdmin)
                                Gunakan tombol Ubah Cuti untuk memperbarui data cuti pegawai.
                            @else
                                Data cuti dikelola oleh administrator. Hubungi administrator jika terdapat data yang perlu diperbaiki.
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-6">
                    <button type="button" class="sikat-btn-secondary" x-on:click="tutup()">Tutup</button>

                    @if ($isAdmin)
                        <a
                            x-bind:href="cuti.edit_url"
                            x-show="cuti.edit_url"
                            class="sikat-btn-primary"
                        >
                            <x-icon name="pencil" class="h-4 w-4" />
                            Ubah Cuti
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </template>
</div>
