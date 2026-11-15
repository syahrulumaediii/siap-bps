<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Detail Persetujuan {{ ucfirst($modul) }}"
            description="Periksa dokumen dan berikan tindakan sesuai tahap persetujuan."
            eyebrow="Pimpinan / Persetujuan"
        >
            <x-slot name="actions">
                <a href="{{ route('pimpinan.persetujuan.index') }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <div class="grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
            <div class="space-y-6">
                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Dokumen</h2>
                            <p class="mt-1 text-xs text-slate-500">Ringkasan dokumen yang diajukan.</p>
                        </div>
                        <x-status-badge :status="$status" />
                    </div>

                    <dl class="grid gap-x-8 gap-y-5 p-5 sm:grid-cols-2 sm:p-6">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Jenis</dt>
                            <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ strtoupper($modul) }} #{{ $dokumen->getKey() }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pegawai</dt>
                            <dd class="mt-1.5 text-sm font-semibold text-slate-800">{{ $dokumen->user?->name ?? $dokumen->createdBy?->name ?? '—' }}</dd>
                        </div>

                        @if ($modul === 'agenda')
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Kegiatan</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $dokumen->kegiatan?->nama ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Nomor Surat Tugas</dt>
                                <dd class="mt-1.5 font-mono text-sm font-medium text-slate-700">{{ $dokumen->no_surat_tugas ?: '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pelaksanaan</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">
                                    {{ $dokumen->tanggal_mulai?->translatedFormat('d F Y') }} s.d. {{ $dokumen->tanggal_selesai?->translatedFormat('d F Y') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tujuan</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $dokumen->tujuanLabel() }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Laporan</dt>
                                <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $dokumen->laporan ?: 'Belum diisi.' }}</dd>
                            </div>
                        @elseif ($modul === 'sppd')
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Nomor SPPD</dt>
                                <dd class="mt-1.5 font-mono text-sm font-medium text-slate-700">{{ $dokumen->nomor_sppd ?: 'Belum ditetapkan' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Nomor Surat Tugas</dt>
                                <dd class="mt-1.5 font-mono text-sm font-medium text-slate-700">{{ $dokumen->nomor_surat_tugas ?: ($dokumen->agenda?->no_surat_tugas ?: '—') }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Rute Perjalanan</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $dokumen->kota_asal }} &rarr; {{ $dokumen->kota_tujuan }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pelaksanaan</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">
                                    {{ $dokumen->tanggal_berangkat?->translatedFormat('d F Y') }} s.d. {{ $dokumen->tanggal_kembali?->translatedFormat('d F Y') }} ({{ $dokumen->durasiHari() }} hari)
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Total Biaya</dt>
                                <dd class="mt-1.5 text-sm font-bold text-emerald-700">{{ $dokumen->totalBiayaFormatted() }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Alat Angkut</dt>
                                <dd class="mt-1.5 text-sm font-medium text-slate-700">{{ $dokumen->alat_angkut ?: '—' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Maksud Perjalanan</dt>
                                <dd class="mt-1.5 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $dokumen->maksud_perjalanan }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Riwayat Persetujuan</h2>
                            <p class="mt-1 text-xs text-slate-500">Riwayat ini tidak dapat diubah oleh pengguna biasa.</p>
                        </div>
                    </div>
                    <div class="p-5 sm:p-6">
                        <x-approval-timeline :riwayat="$riwayat" />
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                <section class="siap-card overflow-hidden">
                    <div class="siap-card-header">
                        <div>
                            <h2 class="siap-section-title">Tindakan</h2>
                            <p class="mt-1 text-xs text-slate-500">
                                @if ($langkah)
                                    Tahap saat ini: {{ $langkah->nama_tahap }} ({{ $langkah->role_penyetuju->label() }})
                                @else
                                    Tidak ada tahap yang menunggu tindakan.
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="space-y-5 p-5 sm:p-6">
                        <x-form-errors />

                        @if (in_array($status, [\App\Enums\ApprovalStatus::Draft, \App\Enums\ApprovalStatus::Revisi, \App\Enums\ApprovalStatus::Ditolak], true) && auth()->user()->can('update', $dokumen))
                            <x-approval-confirm-modal
                                id="modal-ajukan"
                                :action="route('pimpinan.persetujuan.ajukan', [$modul, $dokumen->getKey()])"
                                title="Ajukan Persetujuan"
                                message="Dokumen akan diajukan ke tahap verifikasi selanjutnya."
                                trigger-label="Ajukan Persetujuan"
                                trigger-class="siap-btn-primary"
                                confirm-label="Ya, Ajukan"
                                confirm-class="siap-btn-primary"
                                icon="arrow-right"
                                :require-note="false"
                                note-label="Catatan Pengajuan"
                                note-placeholder="Catatan pengajuan (opsional)..."
                            />
                        @endif

                        @if ($dapatBertindak)
                            @if ($status === \App\Enums\ApprovalStatus::Diajukan && $langkah?->role_penyetuju === \App\Enums\Role::Admin)
                                <x-approval-confirm-modal
                                    id="modal-verifikasi"
                                    :action="route('pimpinan.persetujuan.verifikasi', [$modul, $dokumen->getKey()])"
                                    title="Verifikasi Dokumen"
                                    message="Pastikan kelengkapan dokumen sudah diperiksa dengan teliti."
                                    trigger-label="Verifikasi Dokumen"
                                    trigger-class="siap-btn-primary"
                                    confirm-label="Simpan Verifikasi"
                                    confirm-class="siap-btn-primary"
                                    icon="check"
                                    :require-note="false"
                                    note-label="Catatan Verifikasi"
                                    note-placeholder="Catatan hasil verifikasi..."
                                />
                            @endif

                            <x-approval-confirm-modal
                                id="modal-setujui"
                                :action="route('pimpinan.persetujuan.setujui', [$modul, $dokumen->getKey()])"
                                title="Setujui Dokumen"
                                message="Apakah Anda yakin ingin menyetujui dokumen ini?"
                                trigger-label="Setujui Dokumen"
                                trigger-class="siap-btn-primary"
                                confirm-label="Ya, Setujui"
                                confirm-class="siap-btn-primary"
                                icon="check"
                                :require-note="false"
                                note-label="Catatan Persetujuan"
                                note-placeholder="Catatan persetujuan (opsional)..."
                            />

                            <x-approval-confirm-modal
                                id="modal-revisi"
                                :action="route('pimpinan.persetujuan.revisi', [$modul, $dokumen->getKey()])"
                                title="Kembalikan untuk Revisi"
                                message="Dokumen akan dikembalikan kepada pegawai yang bersangkutan untuk diperbaiki."
                                trigger-label="Kembalikan untuk Revisi"
                                trigger-class="siap-btn-secondary"
                                confirm-label="Kembalikan Revisi"
                                confirm-class="siap-btn-secondary"
                                icon="refresh-cw"
                                :require-note="true"
                                note-label="Catatan Revisi"
                                note-placeholder="Wajib jelaskan bagian yang perlu direvisi..."
                            />

                            <x-approval-confirm-modal
                                id="modal-tolak"
                                :action="route('pimpinan.persetujuan.tolak', [$modul, $dokumen->getKey()])"
                                title="Tolak Dokumen"
                                message="Dokumen akan ditolak dan tidak dapat diproses lebih lanjut."
                                trigger-label="Tolak Dokumen"
                                trigger-class="siap-btn-danger"
                                confirm-label="Ya, Tolak Dokumen"
                                confirm-class="siap-btn siap-btn-danger"
                                icon="close"
                                :require-note="true"
                                note-label="Alasan Penolakan"
                                note-placeholder="Wajib jelaskan alasan penolakan dokumen..."
                            />
                        @endif

                        @if (! $dapatBertindak && $langkah !== null)
                            <p class="rounded-xl bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-800">
                                Anda tidak memiliki role pada tahap ini atau dokumen milik sendiri. Tindakan tidak dapat dilakukan.
                            </p>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
