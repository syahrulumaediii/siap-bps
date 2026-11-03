<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Tanda Tangan Digital - SiKAT BPS Kabupaten Cirebon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto space-y-6">
        {{-- Header Kartu Verifikasi --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 text-center space-y-3">
            <div class="inline-flex items-center justify-center h-14 w-14 rounded-2xl bg-indigo-50 text-indigo-700 border border-indigo-100 font-bold text-xl mx-auto">
                BPS
            </div>
            <div>
                <h1 class="text-sm font-bold tracking-widest text-slate-500 uppercase">Badan Pusat Statistik Kabupaten Cirebon</h1>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Sertifikat Verifikasi Tanda Tangan Digital</h2>
                <p class="text-xs text-slate-500 mt-1">Sistem Informasi Kalender Aktivitas Terpadu (SiKAT)</p>
            </div>
        </div>

        {{-- Status Keabsahan Tanda Tangan --}}
        @if ($isValid)
            <div class="rounded-2xl border {{ $signature->isProvider() ? 'border-purple-200 bg-purple-50/70 text-purple-900' : 'border-emerald-200 bg-emerald-50/70 text-emerald-900' }} p-6 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="h-10 w-10 shrink-0 rounded-xl {{ $signature->isProvider() ? 'bg-purple-600' : 'bg-emerald-600' }} text-white flex items-center justify-center font-bold text-lg">
                        ✓
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-base font-bold text-slate-900">Tanda Tangan Digital Terverifikasi Sah</h3>
                            @if ($signature->isProvider())
                                <span class="inline-flex items-center rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-semibold text-purple-800 border border-purple-200">
                                    Ditandatangani Provider Resmi
                                </span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 border border-emerald-200">
                                    Ditandatangani Internal
                                </span>
                            @endif
                        </div>
                        <p class="text-xs leading-relaxed {{ $signature->isProvider() ? 'text-purple-800' : 'text-emerald-800' }}">
                            @if ($signature->isProvider())
                                Dokumen ini telah ditandatangani dan diverifikasi secara sah melalui provider tanda tangan elektronik tersertifikasi.
                            @else
                                Dokumen ini telah ditandatangani dan diverifikasi secara sah melalui sistem internal SiKAT BPS Kabupaten Cirebon.
                            @endif
                        </p>
                        @if (! $signature->isProvider())
                            <p class="text-[11px] text-slate-500 pt-1 border-t border-emerald-200/60 mt-2">
                                <em>Catatan: Tanda tangan digital ini adalah tanda tangan internal sistem SiKAT BPS Kabupaten Cirebon dan belum merupakan tanda tangan tersertifikasi BSrE/Kominfo.</em>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-rose-300 bg-rose-50 p-6 text-rose-950 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="h-10 w-10 shrink-0 rounded-xl bg-rose-600 text-white flex items-center justify-center font-bold text-lg">
                        ✕
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-base font-bold text-rose-900">Integritas Dokumen Tidak Valid</h3>
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800 border border-rose-200">
                                Tidak Valid karena Dokumen Berubah
                            </span>
                        </div>
                        <p class="text-xs leading-relaxed text-rose-800">
                            PERINGATAN: Tanda tangan digital ini tidak lagi valid karena isi atau status dokumen telah berubah setelah waktu penandatanganan dilakukan. Dokumen wajib diajukan dan ditandatangani ulang sesuai alur persetujuan resmi.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Rincian Penandatanganan --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
            <h4 class="text-sm font-bold tracking-wide uppercase text-slate-800 border-b border-slate-100 pb-3">
                Informasi Penandatangan & Otorisasi
            </h4>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-4 gap-x-6 text-xs">
                <div>
                    <dt class="font-medium text-slate-500">Kode Verifikasi Resmi</dt>
                    <dd class="mt-1 font-mono font-bold text-indigo-700 text-sm break-all">
                        {{ $signature->verification_code }}
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-slate-500">Waktu Penandatanganan</dt>
                    <dd class="mt-1 font-semibold text-slate-900">
                        {{ $signature->signed_at->translatedFormat('d F Y, H:i:s [WIB]') }}
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-slate-500">Nama Penandatangan</dt>
                    <dd class="mt-1 font-semibold text-slate-900 text-sm">
                        {{ $signature->nama_penandatangan }}
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-slate-500">NIP Penandatangan</dt>
                    <dd class="mt-1 font-mono text-slate-700">
                        {{ $metadata['signer_nip'] ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-slate-500">Jabatan Penandatangan</dt>
                    <dd class="mt-1 text-slate-800">
                        {{ $signature->jabatan_penandatangan }}
                    </dd>
                </div>

                <div>
                    <dt class="font-medium text-slate-500">Peran Otorisasi</dt>
                    <dd class="mt-1 text-slate-800 font-medium">
                        {{ $signature->peran_penandatangan }}
                    </dd>
                </div>

                <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                    <dt class="font-medium text-slate-500">Jenis & Nomor Dokumen</dt>
                    <dd class="mt-1 font-semibold text-slate-900">
                        <span class="uppercase tracking-wider px-2 py-0.5 rounded bg-slate-100 text-[11px] font-bold text-slate-700 mr-1.5">
                            {{ $signature->reference_type }}
                        </span>
                        {{ $metadata['document_number'] ?? '-' }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="font-medium text-slate-500">Perihal / Deskripsi Dokumen</dt>
                    <dd class="mt-1 text-slate-800 font-medium leading-relaxed">
                        {{ $metadata['document_title'] ?? '-' }}
                    </dd>
                </div>

                <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                    <dt class="font-medium text-slate-500">Metode & Algoritma</dt>
                    <dd class="mt-1 text-slate-700">
                        {{ $signature->metode === 'provider' ? 'Provider Tersertifikasi Resmi' : 'Internal SiKAT Digital Signature' }}
                        • Algoritma: {{ $metadata['algorithm'] ?? 'SHA-256' }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="font-medium text-slate-500">Hash Integritas Dokumen (SHA-256)</dt>
                    <dd class="mt-1 font-mono text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-lg border border-slate-200 break-all select-all">
                        {{ $signature->signature_hash ?: '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Footer & Tautan Kembali --}}
        <div class="text-center space-y-3 pt-2 text-xs text-slate-500">
            <p>© {{ date('Y') }} Badan Pusat Statistik Kabupaten Cirebon. Dilindungi Hak Cipta.</p>
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-indigo-600 font-semibold hover:underline">
                    ← Kembali ke Aplikasi SiKAT
                </a>
            </div>
        </div>
    </div>
</body>
</html>
