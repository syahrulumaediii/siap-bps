@props([
    'document',
    'type',
])

@php
    $signatureService = app(\App\Services\DigitalSignatureService::class);
    $user = auth()->user();
    $latestSignature = $document->latestTandaTangan();
    $canSign = $user ? $signatureService->canSign($document, $user) : false;
    $isSignable = $signatureService->isSignable($document);
    $isValid = $latestSignature ? $latestSignature->isValid() : false;
@endphp

<section class="sikat-card overflow-hidden" x-data="{ openSignModal: false }">
    <div class="sikat-card-header flex items-center justify-between flex-wrap gap-3">
        <div>
            <div class="flex items-center gap-2">
                <x-icon name="check-circle" class="h-5 w-5 text-indigo-600" />
                <h2 class="sikat-section-title">Tanda Tangan Digital Dokumen</h2>
            </div>
            <p class="mt-1 text-xs text-slate-500">Status otorisasi, penandatanganan elektronik, dan verifikasi keabsahan dokumen.</p>
        </div>

        {{-- Badge Status --}}
        <div>
            @if (! $latestSignature)
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 border border-slate-200">
                    Belum Ditandatangani
                </span>
            @elseif (! $isValid)
                <span class="inline-flex items-center rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 border border-rose-200">
                    Tidak Valid karena Dokumen Berubah
                </span>
            @elseif ($latestSignature->isProvider())
                <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700 border border-purple-200">
                    Ditandatangani Provider Resmi
                </span>
            @else
                <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 border border-emerald-200">
                    Ditandatangani Internal
                </span>
            @endif
        </div>
    </div>

    <div class="p-5 sm:p-6 space-y-5">
        @if ($latestSignature)
            {{-- Kartu Info Tanda Tangan Terakhir --}}
            <div class="rounded-xl border {{ $isValid ? 'border-slate-200 bg-slate-50/50' : 'border-rose-200 bg-rose-50/40' }} p-4 sm:p-5 space-y-4">
                <div class="flex items-start justify-between flex-wrap gap-3">
                    <div class="space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Penandatangan Resmi</span>
                        <h4 class="text-sm font-bold text-slate-900">{{ $latestSignature->nama_penandatangan }}</h4>
                        <p class="text-xs text-slate-600">
                            {{ $latestSignature->jabatan_penandatangan }} • {{ $latestSignature->peran_penandatangan }}
                        </p>
                    </div>

                    <div class="text-right space-y-1">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Waktu Penandatanganan</span>
                        <p class="text-xs font-medium text-slate-800">
                            {{ $latestSignature->signed_at->translatedFormat('d F Y, H:i') }} WIB
                        </p>
                        <p class="text-[11px] text-slate-500 font-mono">
                            Metode: {{ $latestSignature->metode === 'provider' ? 'Provider Resmi' : 'Internal SiKAT' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-between flex-wrap gap-2 pt-3 border-t border-slate-200/80 text-xs">
                    <div>
                        <span class="text-slate-500">Kode Verifikasi:</span>
                        <a href="{{ $latestSignature->verificationUrl() }}" target="_blank" class="font-mono font-bold text-indigo-600 hover:text-indigo-800 underline ml-1">
                            {{ $latestSignature->verification_code }}
                        </a>
                    </div>
                    <div>
                        <a href="{{ $latestSignature->verificationUrl() }}" target="_blank" class="inline-flex items-center gap-1.5 font-semibold text-indigo-700 hover:underline">
                            <x-icon name="arrow-top-right-on-square" class="h-3.5 w-3.5" />
                            Cek Sertifikat Verifikasi
                        </a>
                    </div>
                </div>

                @if (! $isValid)
                    <div class="rounded-lg bg-rose-100/70 p-3 text-xs text-rose-800 flex items-start gap-2">
                        <x-icon name="alert-triangle" class="h-4 w-4 shrink-0 text-rose-600 mt-0.5" />
                        <div>
                            <strong>Peringatan Integritas:</strong> Tanda tangan ini tidak valid lagi karena isi atau status dokumen mengalami perubahan setelah penandatanganan. Silakan tandatangani ulang.
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="text-center py-4 text-xs text-slate-500">
                Dokumen ini belum memiliki catatan tanda tangan digital.
            </div>
        @endif

        {{-- Tombol Aksi Tanda Tangan jika memenuhi syarat --}}
        @if ($canSign && $isSignable && (! $latestSignature || ! $isValid))
            <div class="flex items-center justify-end pt-2">
                <button
                    type="button"
                    @click="openSignModal = true"
                    class="sikat-btn-primary bg-indigo-600 hover:bg-indigo-700"
                >
                    <x-icon name="pencil" class="h-4 w-4" />
                    Tandatangani Dokumen
                </button>
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Tanda Tangan Digital --}}
    @if ($canSign && $isSignable)
        <div
            x-show="openSignModal"
            x-cloak
            class="fixed inset-0 z-50 overflow-y-auto"
            style="display: none;"
        >
            <div class="flex min-h-screen items-center justify-center p-4 text-center">
                {{-- Backdrop --}}
                <div
                    x-show="openSignModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                    @click="openSignModal = false"
                ></div>

                {{-- Dialog Panel --}}
                <div
                    x-show="openSignModal"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative w-full max-w-lg transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-2xl transition-all border border-slate-200"
                >
                    <form action="{{ route('tanda-tangan.sign', [$type, $document->id]) }}" method="POST" class="space-y-4">
                        @csrf
                        
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <div class="flex items-center gap-2">
                                <div class="h-8 w-8 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center font-bold">
                                    ✍
                                </div>
                                <h3 class="text-base font-bold text-slate-900">Tandatangani Dokumen Secara Digital</h3>
                            </div>
                            <button type="button" @click="openSignModal = false" class="text-slate-400 hover:text-slate-600">
                                ✕
                            </button>
                        </div>

                        {{-- Disclaimer Penting --}}
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs text-amber-900 flex items-start gap-2.5">
                            <x-icon name="alert-triangle" class="h-4 w-4 shrink-0 text-amber-700 mt-0.5" />
                            <div class="leading-relaxed">
                                <strong>Pemberitahuan:</strong> Tanda tangan ini merupakan tanda tangan digital internal sistem aplikasi SiKAT BPS Kabupaten Cirebon dan belum merupakan tanda tangan tersertifikasi BSrE/Kominfo.
                            </div>
                        </div>

                        <div class="space-y-3 text-xs">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Nama Penandatangan</label>
                                <input
                                    type="text"
                                    value="{{ $user->name }} (NIP: {{ $user->nip ?: '-' }})"
                                    readonly
                                    class="sikat-input bg-slate-100 text-slate-600 cursor-not-allowed"
                                />
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Jabatan Penandatangan <span class="text-rose-500">*</span></label>
                                <input
                                    type="text"
                                    name="jabatan"
                                    value="{{ $user->jabatan ?: 'Pejabat Penandatangan BPS Kabupaten Cirebon' }}"
                                    required
                                    class="sikat-input"
                                />
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Peran Penandatangan</label>
                                <input
                                    type="text"
                                    name="peran"
                                    value="{{ $user->role->label() }}"
                                    class="sikat-input"
                                />
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                                <textarea
                                    name="catatan"
                                    rows="2"
                                    class="sikat-input"
                                    placeholder="Catatan pengesahan (opsional)..."
                                ></textarea>
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">
                                    Konfirmasi Password Akun Anda <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="Masukkan password akun untuk otorisasi tanda tangan..."
                                    class="sikat-input"
                                    autocomplete="current-password"
                                />
                                <span class="text-[11px] text-slate-500 mt-1 block">
                                    Wajib memasukkan password untuk memverifikasi otorisasi penandatanganan secara aman.
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                            <button
                                type="button"
                                @click="openSignModal = false"
                                class="sikat-btn-secondary"
                            >
                                Batal
                            </button>
                            <button
                                type="submit"
                                class="sikat-btn-primary bg-indigo-600 hover:bg-indigo-700"
                            >
                                <x-icon name="check" class="h-4 w-4" />
                                Konfirmasi & Tandatangani
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</section>
