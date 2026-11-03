<x-app-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="sikat-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100">Pengaturan Akun</span>
                    <span class="text-[11px] font-medium text-slate-400">Data pribadi &amp; keamanan</span>
                </div>
                <h1 class="mt-3 text-2xl font-extrabold tracking-[-0.035em] text-slate-950 sm:text-3xl">Profil Saya</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                    Tinjau data kepegawaian dan perbarui kata sandi akun SiKAT Anda.
                </p>
            </div>

            <a href="{{ route('dashboard') }}" class="sikat-btn-secondary shrink-0 self-start sm:self-auto">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke Dashboard
            </a>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[0.9fr_1.1fr]">
            <section class="sikat-card overflow-hidden">
                <div class="relative h-24 overflow-hidden bg-[#0b1730]">
                    <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
                    <div class="absolute -right-8 -top-12 h-40 w-40 rounded-full bg-brand-500/30 blur-2xl" aria-hidden="true"></div>
                </div>

                <div class="px-5 pb-5 sm:px-6 sm:pb-6">
                    <div class="relative z-10 -mt-8 flex items-end justify-between gap-4">
                        <span class="grid h-16 w-16 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-xl font-extrabold text-white shadow-lg shadow-brand-600/25 ring-4 ring-white">
                            {{ $user->initials() }}
                        </span>
                        <span class="mb-1 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-emerald-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Akun aktif
                        </span>
                    </div>

                    <div class="mt-4">
                        <h2 class="text-lg font-extrabold tracking-[-0.02em] text-slate-950">{{ $user->name }}</h2>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $user->jabatan ?? 'Jabatan belum diisi' }}</p>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <span class="sikat-badge bg-slate-100 text-slate-600">{{ $user->role->label() }}</span>
                            <span class="sikat-badge bg-slate-100 text-slate-600">{{ $user->status_kepegawaian ?? 'Status belum diisi' }}</span>
                        </div>
                    </div>

                    <dl class="mt-6 space-y-4 border-t border-slate-100 pt-5">
                        <div class="flex items-start justify-between gap-5">
                            <dt class="text-xs font-medium text-slate-500">NIP</dt>
                            <dd class="text-right font-mono text-xs font-semibold text-slate-800">{{ $user->nip }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-5">
                            <dt class="text-xs font-medium text-slate-500">Golongan</dt>
                            <dd class="text-right text-xs font-semibold text-slate-800">{{ $user->golongan ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-5">
                            <dt class="text-xs font-medium text-slate-500">Unit kerja</dt>
                            <dd class="text-right text-xs font-semibold text-slate-800">{{ $user->unit_kerja ?? 'Belum diisi' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-5">
                            <dt class="text-xs font-medium text-slate-500">Terdaftar sejak</dt>
                            <dd class="text-right text-xs font-semibold text-slate-800">{{ $user->created_at->translatedFormat('d F Y') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="flex items-start gap-2.5 border-t border-slate-100 bg-slate-50/70 px-5 py-3.5 text-[11px] leading-5 text-slate-500 sm:px-6">
                    <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" />
                    Data kepegawaian hanya dapat diubah oleh Administrator SiKAT.
                </div>
            </section>

            <div class="space-y-6">
                <section id="preferensi-notifikasi" class="sikat-card overflow-hidden scroll-mt-24">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Kontak &amp; Preferensi Notifikasi</h2>
                            <p class="mt-1 text-xs text-slate-500">Atur nomor WhatsApp, email, serta preferensi saluran notifikasi aktivitas Anda.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-50 text-indigo-600">
                            <x-icon name="bell" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    @include('profile.partials.update-preferences-form')
                </section>

                <section id="kata-sandi" class="sikat-card overflow-hidden scroll-mt-24">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Ubah kata sandi</h2>
                            <p class="mt-1 text-xs text-slate-500">Gunakan kata sandi yang kuat dan mudah Anda ingat.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                            <x-icon name="key" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    @include('profile.partials.update-password-form')
                </section>

                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">Tips keamanan akun</h2>
                            <p class="mt-1 text-xs text-slate-500">Lindungi akses ke data kepegawaian Anda.</p>
                        </div>
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                            <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <ul class="space-y-3 p-5 text-xs leading-5 text-slate-600 sm:p-6">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            Gunakan minimal 8 karakter dan hindari kata sandi yang mudah ditebak.
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            Jangan bagikan kata sandi kepada pegawai lain, termasuk sesama administrator.
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-50 text-emerald-600">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            Selalu keluar dari akun setelah menggunakan komputer bersama.
                        </li>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
