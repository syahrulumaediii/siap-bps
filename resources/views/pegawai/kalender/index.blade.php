<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Kalender Saya"
            description="Lihat agenda kegiatan, perjalanan dinas, dan cuti Anda dalam satu tampilan kalender."
            eyebrow="Kalender / Saya"
        >
            <x-slot name="actions">
                <a href="{{ route('cuti-saya.index') }}" class="siap-btn-secondary">
                    <x-icon name="calendar-off" class="h-4 w-4" />
                    Cuti Saya
                </a>
                <a href="{{ route('agenda.create') }}" class="siap-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Agenda
                </a>
            </x-slot>
        </x-page-header>

        <div
            id="kalender-app"
            data-events-url="{{ $eventsUrl }}"
            data-agenda-create-url="{{ $agendaCreateUrl }}"
            data-is-admin="false"
        >
            <div
                id="kalender-error"
                class="mb-5 hidden items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-red-900"
                role="alert"
                aria-live="assertive"
            >
                <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-red-100 text-red-700">
                    <x-icon name="alert-triangle" class="h-4 w-4" />
                </span>
                <div>
                    <p class="text-sm font-semibold">Kalender tidak dapat dimuat</p>
                    <p class="mt-0.5 text-sm leading-6">Data kalender gagal dimuat. Silakan muat ulang halaman.</p>
                </div>
            </div>

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
                <section class="siap-card min-w-0 overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Kalender Bulanan</h2>
                            <p class="mt-1 text-xs text-slate-500">Agenda dan cuti ditampilkan berdasarkan tanggal pelaksanaan.</p>
                        </div>
                        <span class="siap-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100">
                            <x-icon name="calendar-days" class="h-3.5 w-3.5" />
                            Asia/Jakarta
                        </span>
                    </div>

                    <div class="min-w-0 p-2 sm:p-4">
                        <div class="kalender-shell">
                            <div id="kalender" aria-label="Kalender agenda dan cuti saya"></div>
                        </div>
                        <noscript>
                            <p class="px-3 py-6 text-center text-sm text-slate-500">
                                Aktifkan JavaScript untuk menampilkan kalender interaktif.
                            </p>
                        </noscript>
                    </div>
                </section>

                <aside class="space-y-4">
                    <section class="siap-card overflow-hidden">
                        <div class="siap-card-header">
                            <div>
                                <h2 class="siap-section-title">Legenda</h2>
                                <p class="mt-1 text-xs text-slate-500">Makna warna pada kalender.</p>
                            </div>
                        </div>

                        <div class="space-y-3 p-5">
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 min-w-5 shrink-0 place-items-center rounded bg-brand-600 px-1 text-[9px] font-extrabold text-white shadow-sm">DL</span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">DL (Dinas Luar / Kegiatan)</p>
                                    <p class="mt-0.5 text-[11px] leading-5 text-slate-500">Agenda kegiatan dan perjalanan dinas.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 min-w-5 shrink-0 place-items-center rounded bg-red-600 px-1 text-[9px] font-extrabold text-white shadow-sm">CT</span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">CT Merah (Menunggu ACC)</p>
                                    <p class="mt-0.5 text-[11px] leading-5 text-slate-500">Pengajuan cuti belum disetujui.</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 min-w-5 shrink-0 place-items-center rounded bg-green-600 px-1 text-[9px] font-extrabold text-white shadow-sm">CT</span>
                                <div>
                                    <p class="text-xs font-semibold text-slate-800">CT Hijau (Disetujui)</p>
                                    <p class="mt-0.5 text-[11px] leading-5 text-slate-500">Cuti pegawai sudah disetujui.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="siap-card overflow-hidden">
                        <div class="siap-card-header">
                            <div>
                                <h2 class="siap-section-title">Petunjuk</h2>
                                <p class="mt-1 text-xs text-slate-500">Cara menggunakan kalender.</p>
                            </div>
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                                <x-icon name="info" class="h-[18px] w-[18px]" />
                            </span>
                        </div>

                        <div class="space-y-3 p-5">
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="plus" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-500" />
                                <span>Klik tanggal atau icon DL/CT untuk membuka popup daftar kegiatan &amp; cuti pada tanggal tersebut.</span>
                            </div>
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="eye" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                                <span>Di dalam popup, klik salah satu kegiatan atau cuti untuk membuka popup rincian detailnya.</span>
                            </div>
                            <div class="flex items-start gap-2.5 text-xs leading-5 text-slate-600">
                                <x-icon name="alert-triangle" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" />
                                <span>Tanggal yang memiliki agenda/cuti tetap dijaga agar tidak terjadi bentrok jadwal.</span>
                            </div>
                        </div>
                    </section>

                    <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                            <x-icon name="calendar-check" class="h-4 w-4" />
                        </span>
                        <p class="text-[11px] leading-5 text-brand-900/80">
                            Agenda baru tetap diperiksa oleh sistem agar tidak bentrok dengan agenda atau cuti yang sudah ada.
                        </p>
                    </div>
                </aside>
            </div>
        </div>

        <x-kalender-modal :is-admin="false" />
    </div>

    @vite('resources/js/kalender.js')
</x-app-layout>
