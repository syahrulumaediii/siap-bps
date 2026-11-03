<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Pelacakan & Detail SPJ"
            description="Status riwayat pengajuan, checklist kelengkapan dokumen, verifikasi, dan pencairan dana."
            eyebrow="Keuangan / SPJ / Pelacakan"
        >
            <x-slot name="actions">
                <a href="{{ route('spj.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Daftar SPJ
                </a>
                <a href="{{ route('spj.unduh-pdf', $spj) }}" class="sikat-btn-secondary text-rose-700 bg-rose-50 border-rose-200 hover:bg-rose-100">
                    <x-icon name="download" class="h-4 w-4 text-rose-600" />
                    Unduh PDF SPJ
                </a>
                <a href="{{ route('spj.tracking') }}" class="sikat-btn-secondary">
                    <x-icon name="chart-bar" class="h-4 w-4" />
                    Dashboard Tracking
                </a>
                @can('update', $spj)
                    <a href="{{ route('spj.edit', $spj) }}" class="sikat-btn-secondary">
                        <x-icon name="pencil" class="h-4 w-4" />
                        Ubah SPJ
                    </a>
                @endcan
                @can('delete', $spj)
                    <form action="{{ route('spj.destroy', $spj) }}" method="POST" onsubmit="return confirm('Hapus dokumen SPJ ini?');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="sikat-btn-danger">
                            <x-icon name="trash" class="h-4 w-4" />
                            Hapus
                        </button>
                    </form>
                @endcan
            </x-slot>
        </x-page-header>

        {{-- Banner Catatan Revisi / Penolakan jika ada --}}
        @if ($spj->status === 'perlu_revisi')
            @php($latestRevisi = $spj->histories()->where('status', 'perlu_revisi')->latest('id')->first())
            <div class="flex items-start gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-4 text-amber-900 shadow-sm">
                <x-icon name="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
                <div>
                    <h3 class="text-sm font-bold text-amber-950">SPJ Dikembalikan untuk Revisi / Perbaikan</h3>
                    <p class="mt-1 text-xs leading-5 text-amber-800">
                        <strong>Catatan Pemeriksa:</strong> {{ $latestRevisi?->catatan ?: 'Periksa kembali berkas dan kelengkapan bukti.' }}
                    </p>
                    <p class="mt-1 text-[11px] text-amber-700">
                        Oleh: {{ $latestRevisi?->prosesor?->name ?? 'Verifikator' }} pada {{ $latestRevisi?->processed_at?->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>
            </div>
        @elseif ($spj->status === 'ditolak')
            @php($latestTolak = $spj->histories()->where('status', 'ditolak')->latest('id')->first())
            <div class="flex items-start gap-3 rounded-2xl border border-rose-300 bg-rose-50 p-4 text-rose-900 shadow-sm">
                <x-icon name="close" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                <div>
                    <h3 class="text-sm font-bold text-rose-950">SPJ Ditolak</h3>
                    <p class="mt-1 text-xs leading-5 text-rose-800">
                        <strong>Alasan Penolakan:</strong> {{ $latestTolak?->catatan ?: 'Pengajuan tidak memenuhi syarat.' }}
                    </p>
                </div>
            </div>
        @elseif ($spj->status === 'dicairkan')
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                <div>
                    <h3 class="text-sm font-bold text-emerald-950">Dana Berhasil Dicairkan!</h3>
                    <p class="mt-1 text-xs leading-5 text-emerald-800">
                        SPJ telah selesai dicairkan pada tanggal <strong>{{ $spj->tanggal_pencairan?->translatedFormat('d F Y') }}</strong> dengan total nominal disetujui <strong>{{ $spj->nominalDisetujuiFormatted() }}</strong>.
                    </p>
                </div>
            </div>
        @endif

        {{-- VISUAL STEPPER TRACKING SPJ (Pelacakan Paket) --}}
        @php($stepIndex = $spj->trackingStepIndex())
        <div class="sikat-card p-6 overflow-hidden">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-6">Pelacakan Proses Berkas SPJ</h2>

            <div class="relative flex flex-col md:flex-row items-center justify-between gap-4">
                {{-- Garis Penghubung --}}
                <div class="hidden md:block absolute top-1/2 left-8 right-8 -translate-y-1/2 h-1 bg-slate-200 z-0"></div>
                <div class="hidden md:block absolute top-1/2 left-8 -translate-y-1/2 h-1 bg-indigo-600 z-0 transition-all duration-500"
                     style="width: {{ $stepIndex > 1 ? min(100, (($stepIndex - 1) / 5) * 100) : 0 }}%;"></div>

                {{-- Step 1: Draft --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 1 ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-600' }}">
                        1
                    </div>
                    <span class="mt-2 text-xs font-bold text-slate-800">Draft</span>
                    <span class="text-[10px] text-slate-400">Penyusunan</span>
                </div>

                {{-- Step 2: Diajukan --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 2 ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-600' }}">
                        2
                    </div>
                    <span class="mt-2 text-xs font-bold text-slate-800">Diajukan</span>
                    <span class="text-[10px] text-slate-400">{{ $spj->tanggal_pengajuan ? $spj->tanggal_pengajuan->format('d/m/Y') : 'Pegawai' }}</span>
                </div>

                {{-- Step 3: Pemeriksaan Dokumen --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 3 ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-600' }}">
                        3
                    </div>
                    <span class="mt-2 text-xs font-bold text-slate-800">Pemeriksaan</span>
                    <span class="text-[10px] text-slate-400">Verifikator</span>
                </div>

                {{-- Step 4: Diverifikasi --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 4 ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-600' }}">
                        4
                    </div>
                    <span class="mt-2 text-xs font-bold text-slate-800">Diverifikasi</span>
                    <span class="text-[10px] text-slate-400">Dokumen Lengkap</span>
                </div>

                {{-- Step 5: Disetujui / Pencairan --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 5 ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-200 text-slate-600' }}">
                        5
                    </div>
                    <span class="mt-2 text-xs font-bold text-slate-800">Persetujuan</span>
                    <span class="text-[10px] text-slate-400">Pimpinan / Keuangan</span>
                </div>

                {{-- Step 6: Dicairkan --}}
                <div class="relative z-10 flex flex-col items-center text-center">
                    <div class="grid h-10 w-10 place-items-center rounded-full text-xs font-bold {{ $stepIndex >= 6 ? 'bg-emerald-600 text-white ring-4 ring-emerald-100' : 'bg-slate-200 text-slate-600' }}">
                        6
                    </div>
                    <span class="mt-2 text-xs font-bold {{ $stepIndex >= 6 ? 'text-emerald-700' : 'text-slate-800' }}">Dicairkan</span>
                    <span class="text-[10px] text-slate-400">{{ $spj->tanggal_pencairan ? $spj->tanggal_pencairan->format('d/m/Y') : 'Bendahara' }}</span>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-[1.3fr_0.7fr]">
            <div class="space-y-6">
                {{-- Kartu Data Utama SPJ --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Informasi Surat Pertanggungjawaban (SPJ)</h2>
                            <p class="mt-1 text-xs text-slate-500">Dasar kegiatan dan rekapitulasi nilai pertanggungjawaban.</p>
                        </div>
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold
                            @if ($spj->status === 'dicairkan') bg-emerald-100 text-emerald-800
                            @elseif ($spj->status === 'disetujui') bg-teal-100 text-teal-800
                            @elseif ($spj->status === 'diverifikasi') bg-cyan-100 text-cyan-800
                            @elseif ($spj->status === 'proses_pencairan') bg-purple-100 text-purple-800
                            @elseif ($spj->status === 'perlu_revisi') bg-amber-100 text-amber-800
                            @elseif ($spj->status === 'ditolak') bg-rose-100 text-rose-800
                            @elseif ($spj->status === 'diajukan' || $spj->status === 'dokumen_diperiksa') bg-blue-100 text-blue-800
                            @else bg-slate-100 text-slate-700 @endif">
                            {{ $spj->labelStatus() }}
                        </span>
                    </div>

                    <dl class="grid gap-x-8 gap-y-5 p-5 sm:grid-cols-2 sm:p-6 text-xs">
                        <div>
                            <dt class="font-medium text-slate-400">Nomor SPJ</dt>
                            <dd class="mt-1 text-sm font-bold text-slate-900">{{ $spj->nomor_spj ?: 'Belum bernomor resmi (Draft)' }}</dd>
                        </div>

                        <div>
                            <dt class="font-medium text-slate-400">Jenis SPJ</dt>
                            <dd class="mt-1 font-semibold text-slate-800">{{ $spj->jenis_spj }}</dd>
                        </div>

                        <div>
                            <dt class="font-medium text-slate-400">Pegawai Pelaksana / Pengaju</dt>
                            <dd class="mt-1 font-semibold text-slate-800">
                                {{ $spj->pembuat?->name ?? '—' }}
                                <span class="block text-[11px] font-normal text-slate-500">NIP: {{ $spj->pembuat?->nip }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="font-medium text-slate-400">Agenda Kegiatan</dt>
                            <dd class="mt-1 font-medium text-slate-800">
                                <a href="{{ route('agenda.show', $spj->agenda) }}" class="text-indigo-600 hover:underline">
                                    {{ $spj->agenda->nama_kegiatan }}
                                </a>
                                <span class="block text-[11px] text-slate-500">
                                    {{ $spj->agenda->tanggal_mulai->translatedFormat('d M Y') }} s.d. {{ $spj->agenda->tanggal_selesai->translatedFormat('d M Y') }}
                                </span>
                            </dd>
                        </div>

                        @if ($spj->sppd)
                            <div>
                                <dt class="font-medium text-slate-400">Dokumen SPPD Terkait</dt>
                                <dd class="mt-1 font-medium text-slate-800">
                                    <a href="{{ route('sppd.show', $spj->sppd) }}" class="text-indigo-600 hover:underline">
                                        {{ $spj->sppd->nomor_sppd ?: 'SPPD #'.$spj->sppd->id }}
                                    </a>
                                    <span class="block text-[11px] text-slate-500">Tujuan: {{ $spj->sppd->kota_tujuan }}</span>
                                </dd>
                            </div>
                        @endif

                        <div>
                            <dt class="font-medium text-slate-400">Penanggung Jawab Saat Ini</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-700">
                                    <x-icon name="user" class="h-3.5 w-3.5 text-slate-500" />
                                    {{ $spj->currentHandler?->name ?? '—' }}
                                </span>
                            </dd>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 sm:col-span-2 grid grid-cols-2 gap-4">
                            <div>
                                <span class="text-slate-500">Total Anggaran Diajukan</span>
                                <p class="mt-1 text-base font-bold text-slate-900">{{ $spj->nominalDiajukanFormatted() }}</p>
                            </div>
                            <div>
                                <span class="text-slate-500">Total Anggaran Disetujui</span>
                                <p class="mt-1 text-base font-bold text-emerald-700">{{ $spj->nominalDisetujuiFormatted() }}</p>
                            </div>
                        </div>
                    </dl>
                </section>

                {{-- TANDA TANGAN DIGITAL SPJ --}}
                <x-digital-signature-card :document="$spj" type="spj" />

                {{-- CHECKLIST KELENGKAPAN DOKUMEN SPJ --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Checklist Berkas Kelengkapan SPJ</h2>
                            <p class="mt-1 text-xs text-slate-500">Daftar dokumen fisik yang wajib diverifikasi sebelum pencairan dana.</p>
                        </div>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @forelse ($dokumenList as $dok)
                            <div class="flex items-center justify-between p-4 text-xs hover:bg-slate-50/75">
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-900">{{ $dok->jenis_dokumen }}</span>
                                        @if ($dok->is_required)
                                            <span class="rounded bg-rose-50 px-1.5 py-0.5 text-[10px] font-bold text-rose-600">Wajib</span>
                                        @else
                                            <span class="rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-500">Opsional</span>
                                        @endif
                                    </div>

                                    @if ($dok->isUploaded())
                                        <div class="flex items-center gap-2 text-slate-500">
                                            <x-icon name="{{ $dok->isPdf() ? 'document' : 'photograph' }}" class="h-3.5 w-3.5 text-indigo-600" />
                                            <span class="font-medium text-slate-700">{{ $dok->nama_file }}</span>
                                            <span class="text-slate-400">({{ $dok->ukuranFormatted() }})</span>
                                        </div>
                                    @else
                                        <div class="text-[11px] text-amber-600 font-medium">Belum diunggah</div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2">
                                    @if ($dok->isUploaded())
                                        <a href="{{ route('spj.dokumen.download', [$spj, $dok]) }}"
                                           class="sikat-btn-secondary text-xs py-1 px-2.5">
                                            <x-icon name="download" class="h-3.5 w-3.5" />
                                            Unduh
                                        </a>
                                    @endif

                                    @can('update', $spj)
                                        <div x-data="{ openUploadModal: false }" class="inline">
                                            <button type="button" @click="openUploadModal = true" class="sikat-btn-secondary text-xs py-1 px-2.5">
                                                <x-icon name="upload" class="h-3.5 w-3.5" />
                                                {{ $dok->isUploaded() ? 'Ganti' : 'Unggah' }}
                                            </button>

                                            {{-- Modal Upload Dokumen --}}
                                            <div x-show="openUploadModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                                <div @click.away="openUploadModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                                    <h3 class="text-base font-bold text-slate-900">Unggah Berkas</h3>
                                                    <p class="mt-1 text-xs text-slate-500">{{ $dok->jenis_dokumen }}</p>

                                                    <form action="{{ route('spj.dokumen.upload', [$spj, $dok]) }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                                                        @csrf
                                                        <div>
                                                            <input type="file" name="berkas" required accept=".pdf,.jpg,.jpeg,.png"
                                                                   class="sikat-input w-full text-xs">
                                                            <p class="mt-1 text-[11px] text-slate-500">Format: PDF, JPG, JPEG, atau PNG. Maks 10 MB.</p>
                                                        </div>

                                                        <div class="flex justify-end gap-2 pt-2">
                                                            <button type="button" @click="openUploadModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                            <button type="submit" class="sikat-btn-primary text-xs">Simpan Berkas</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        @if ($dok->isUploaded())
                                            <form action="{{ route('spj.dokumen.destroy', [$spj, $dok]) }}" method="POST" onsubmit="return confirm('Hapus berkas ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 p-1" title="Hapus Berkas">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">
                                Tidak ada checklist dokumen terdaftar.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- RIWAYAT STATUS PENELUSURAN SPJ --}}
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Riwayat Status Pelacakan SPJ</h2>
                            <p class="mt-1 text-xs text-slate-500">Jejak proses audit trail dari awal hingga pencairan.</p>
                        </div>
                    </div>

                    <div class="p-5 sm:p-6">
                        <div class="relative space-y-6 pl-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                            @foreach ($histories as $h)
                                <div class="relative text-xs">
                                    <div class="absolute -left-6 mt-1 h-2.5 w-2.5 rounded-full ring-4 ring-white
                                        @if ($h->status === 'dicairkan') bg-emerald-600
                                        @elseif ($h->status === 'perlu_revisi') bg-amber-500
                                        @elseif ($h->status === 'ditolak') bg-rose-600
                                        @else bg-indigo-600 @endif">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-slate-800">{{ $h->labelStatus() }}</span>
                                        <span class="text-[11px] text-slate-400">{{ $h->processed_at->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                    <p class="mt-0.5 text-slate-500">
                                        Oleh: <strong>{{ $h->prosesor?->name ?? 'Sistem' }}</strong>
                                    </p>
                                    @if ($h->catatan)
                                        <div class="mt-2 rounded-lg bg-slate-50 p-2.5 text-slate-700 italic border border-slate-100">
                                            "{{ $h->catatan }}"
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Aksi Workflow & Otorisasi --}}
            <aside class="space-y-6">
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Tindakan Workflow SPJ</h2>
                            <p class="mt-1 text-xs text-slate-500">Perbarui status sesuai kewenangan peran Anda.</p>
                        </div>
                    </div>

                    <div class="p-5 sm:p-6 space-y-3">
                        {{-- 1. Aksi Pegawai: Ajukan SPJ --}}
                        @can('submit', $spj)
                            <form action="{{ route('spj.ajukan', $spj) }}" method="POST">
                                @csrf
                                <button type="submit" class="sikat-btn-primary w-full justify-center">
                                    <x-icon name="check" class="h-4 w-4" />
                                    Ajukan SPJ Sekarang
                                </button>
                            </form>
                        @endcan

                        {{-- 2. Aksi Verifikator: Mulai Pemeriksaan Dokumen --}}
                        @can('verify', $spj)
                            @if ($spj->status === 'diajukan')
                                <form action="{{ route('spj.update-status', $spj) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="dokumen_diperiksa">
                                    <button type="submit" class="sikat-btn-secondary w-full justify-center text-xs">
                                        <x-icon name="clipboard-list" class="h-4 w-4" />
                                        Mulai Periksa Kelengkapan Dokumen
                                    </button>
                                </form>
                            @endif

                            {{-- Verifikasi Dokumen Lengkap --}}
                            @if (in_array($spj->status, ['diajukan', 'dokumen_diperiksa']))
                                <form action="{{ route('spj.update-status', $spj) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="diverifikasi">
                                    <button type="submit" class="sikat-btn-primary w-full justify-center bg-teal-600 hover:bg-teal-700 text-xs">
                                        <x-icon name="check-circle" class="h-4 w-4" />
                                        Verifikasi Dokumen Lengkap
                                    </button>
                                </form>
                            @endif

                            {{-- Minta Revisi --}}
                            @if (in_array($spj->status, ['diajukan', 'dokumen_diperiksa']))
                                <div x-data="{ openRevisiModal: false }">
                                    <button type="button" @click="openRevisiModal = true" class="sikat-btn-secondary w-full justify-center border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                        Kembalikan untuk Revisi
                                    </button>

                                    <div x-show="openRevisiModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                        <div @click.away="openRevisiModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                            <h3 class="text-base font-bold text-slate-900">Kembalikan SPJ untuk Revisi</h3>
                                            <p class="mt-1 text-xs text-slate-500">Tuliskan instruksi atau dokumen yang perlu diperbaiki pegawai.</p>

                                            <form action="{{ route('spj.update-status', $spj) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf
                                                <input type="hidden" name="status" value="perlu_revisi">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700">Catatan Revisi <span class="text-rose-500">*</span></label>
                                                    <textarea name="catatan" rows="3" required class="sikat-input mt-1 w-full text-xs" placeholder="Contoh: Lampirkan bukti asli kuitansi penginapan..."></textarea>
                                                </div>

                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="openRevisiModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                    <button type="submit" class="sikat-btn-primary bg-amber-600 hover:bg-amber-700 text-xs">Kirim Revisi</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endcan

                        {{-- 3. Aksi Persetujuan Pimpinan / Admin Keuangan --}}
                        @can('approve', $spj)
                            @if ($spj->status === 'diverifikasi')
                                <div x-data="{ openApproveModal: false }">
                                    <button type="button" @click="openApproveModal = true" class="sikat-btn-primary w-full justify-center bg-emerald-600 hover:bg-emerald-700 text-xs">
                                        <x-icon name="check-circle" class="h-4 w-4" />
                                        Setujui SPJ & Nominal
                                    </button>

                                    <div x-show="openApproveModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                        <div @click.away="openApproveModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                            <h3 class="text-base font-bold text-slate-900">Persetujuan SPJ</h3>
                                            <p class="mt-1 text-xs text-slate-500">Konfirmasi persetujuan total anggaran pertanggungjawaban.</p>

                                            <form action="{{ route('spj.update-status', $spj) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf
                                                <input type="hidden" name="status" value="disetujui">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700">Total Anggaran Disetujui (Rp)</label>
                                                    <input type="number" name="total_disetujui" step="0.01" value="{{ $spj->total_diajukan }}" class="sikat-input mt-1 w-full text-xs font-bold text-emerald-700">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700">Catatan Persetujuan (Opsional)</label>
                                                    <textarea name="catatan" rows="2" class="sikat-input mt-1 w-full text-xs" placeholder="Disetujui untuk diproses pencairannya..."></textarea>
                                                </div>

                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="openApproveModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                    <button type="submit" class="sikat-btn-primary bg-emerald-600 hover:bg-emerald-700 text-xs">Setujui</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endcan

                        {{-- 4. Aksi Admin Keuangan: Proses Pencairan & Tandai Dicairkan --}}
                        @can('disburse', $spj)
                            @if ($spj->status === 'disetujui')
                                <form action="{{ route('spj.update-status', $spj) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="status" value="proses_pencairan">
                                    <button type="submit" class="sikat-btn-secondary w-full justify-center bg-purple-50 text-purple-800 border-purple-200 hover:bg-purple-100 text-xs">
                                        <x-icon name="currency-dollar" class="h-4 w-4" />
                                        Mulai Proses Pencairan Dana
                                    </button>
                                </form>
                            @endif

                            @if (in_array($spj->status, ['disetujui', 'proses_pencairan']))
                                <div x-data="{ openCairModal: false }">
                                    <button type="button" @click="openCairModal = true" class="sikat-btn-primary w-full justify-center bg-emerald-700 hover:bg-emerald-800 text-xs">
                                        <x-icon name="check" class="h-4 w-4" />
                                        Tandai SPJ Telah Dicairkan
                                    </button>

                                    <div x-show="openCairModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                        <div @click.away="openCairModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                            <h3 class="text-base font-bold text-slate-900">Pencairan Dana SPJ</h3>
                                            <p class="mt-1 text-xs text-slate-500">Masukkan tanggal pencairan resmi dan konfirmasi pembayaran kas/bank.</p>

                                            <form action="{{ route('spj.update-status', $spj) }}" method="POST" class="mt-4 space-y-4">
                                                @csrf
                                                <input type="hidden" name="status" value="dicairkan">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700">Tanggal Pencairan <span class="text-rose-500">*</span></label>
                                                    <input type="date" name="tanggal_pencairan" required value="{{ now()->format('Y-m-d') }}" class="sikat-input mt-1 w-full text-xs">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700">Catatan Pencairan</label>
                                                    <textarea name="catatan" rows="2" class="sikat-input mt-1 w-full text-xs" placeholder="Dibayarkan via transfer BJB / kas bendahara..."></textarea>
                                                </div>

                                                <div class="flex justify-end gap-2 pt-2">
                                                    <button type="button" @click="openCairModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                    <button type="submit" class="sikat-btn-primary bg-emerald-700 hover:bg-emerald-800 text-xs">Konfirmasi Pencairan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endcan

                        {{-- 5. Aksi Tolak SPJ --}}
                        @if (in_array($spj->status, ['diajukan', 'dokumen_diperiksa', 'diverifikasi']) && (auth()->user()->can('verify', $spj) || auth()->user()->can('approve', $spj)))
                            <div x-data="{ openTolakModal: false }">
                                <button type="button" @click="openTolakModal = true" class="sikat-btn-danger w-full justify-center text-xs">
                                    <x-icon name="close" class="h-4 w-4" />
                                    Tolak SPJ
                                </button>

                                <div x-show="openTolakModal" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-slate-900/60 p-4 text-left" style="display: none;" x-cloak>
                                    <div @click.away="openTolakModal = false" class="sikat-card w-full max-w-md p-6 shadow-xl">
                                        <h3 class="text-base font-bold text-slate-900">Tolak SPJ</h3>
                                        <p class="mt-1 text-xs text-slate-500">Tuliskan alasan penolakan secara jelas.</p>

                                        <form action="{{ route('spj.update-status', $spj) }}" method="POST" class="mt-4 space-y-4">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-700">Alasan Penolakan <span class="text-rose-500">*</span></label>
                                                <textarea name="catatan" rows="3" required class="sikat-input mt-1 w-full text-xs" placeholder="Tuliskan alasan penolakan berkas..."></textarea>
                                            </div>

                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" @click="openTolakModal = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                <button type="submit" class="sikat-btn-danger text-xs">Tolak Permanen</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
