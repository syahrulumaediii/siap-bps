<x-guest-layout>
    <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <aside class="relative hidden min-h-screen overflow-hidden bg-[#07152f] lg:block">
            <img
                src="{{ asset('images/kantor-bps-cirebon.jpg') }}"
                alt="Kantor BPS Kabupaten Cirebon"
                class="absolute inset-0 h-full w-full scale-105 object-cover opacity-30"
                loading="eager"
                decoding="async"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-[#07152f]/95 via-brand-950/90 to-[#07152f]/95"></div>
            <div class="hero-pattern absolute inset-0 opacity-30" aria-hidden="true"></div>
            <div class="absolute -left-24 top-1/3 h-80 w-80 rounded-full bg-brand-500/20 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex min-h-screen flex-col justify-between p-10 xl:p-14">
                <x-brand-logo light />

                <div class="max-w-xl py-12">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.06] px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-blue-100 backdrop-blur">
                        <x-icon name="sparkles" class="h-3.5 w-3.5 text-emerald-300" />
                        Portal internal BPS Kabupaten Cirebon
                    </span>

                    <h1 class="mt-7 text-5xl font-extrabold leading-[1.08] tracking-[-0.045em] text-white xl:text-[3.6rem]">
                        Jadwal tertata,<br>
                        <span class="bg-gradient-to-r from-brand-300 to-emerald-300 bg-clip-text text-transparent">kegiatan terpadu.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-sm leading-7 text-slate-300/90">
                        Satu ruang kerja untuk mengelola jadwal kegiatan, perjalanan dinas, cuti, dan dokumentasi pegawai BPS Kabupaten Cirebon — tanpa bentrok jadwal.
                    </p>

                    <div class="mt-9 grid max-w-lg gap-3">
                        <div class="flex items-start gap-3 rounded-2xl border border-white/[0.08] bg-white/[0.04] p-3.5 backdrop-blur-sm">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-brand-400/15 text-brand-200">
                                <x-icon name="calendar-days" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Kalender kegiatan &amp; cuti</p>
                                <p class="mt-0.5 text-xs leading-5 text-slate-400">Agenda pegawai dan cuti terlihat dalam satu tampilan.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl border border-white/[0.08] bg-white/[0.04] p-3.5 backdrop-blur-sm">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-emerald-400/15 text-emerald-200">
                                <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Pencegahan bentrok jadwal</p>
                                <p class="mt-0.5 text-xs leading-5 text-slate-400">Validasi agenda dan cuti membantu menjaga jadwal tetap akurat.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3 rounded-2xl border border-white/[0.08] bg-white/[0.04] p-3.5 backdrop-blur-sm">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-orange-400/15 text-orange-200">
                                <x-icon name="briefcase" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-white">Perjalanan dinas terdokumentasi</p>
                                <p class="mt-0.5 text-xs leading-5 text-slate-400">Catat tujuan, surat tugas, laporan, dan dokumentasi kegiatan.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/[0.08] pt-5 text-[11px] text-slate-500">
                    <span>BPS Kabupaten Cirebon</span>
                    <span>Jadwal Tertata, Kegiatan Terpadu</span>
                </div>
            </div>
        </aside>

        <main class="relative flex min-h-screen flex-col overflow-hidden bg-slate-50">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-brand-100/70 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-emerald-100/40 blur-3xl" aria-hidden="true"></div>

            <div class="relative flex flex-col px-5 py-7 sm:px-10 lg:px-12">
                <div class="lg:hidden">
                    <x-brand-logo />
                </div>

                <div class="mx-auto flex w-full max-w-[430px] flex-1 flex-col justify-center py-8">
                    <div class="mb-7">
                        <span class="inline-flex items-center gap-2 rounded-full border border-brand-100 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-brand-700 shadow-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Portal pegawai
                        </span>

                        <h2 class="mt-5 text-[1.8rem] font-extrabold leading-tight tracking-[-0.035em] text-slate-950 sm:text-[2rem]">
                            Selamat datang kembali
                        </h2>
                        <p class="mt-2 text-sm leading-6 text-slate-500">
                            Masuk menggunakan NIP (atau username akun uji) dan kata sandi akun SIAP-BPS Anda.
                        </p>
                    </div>

                    @if (session('success'))
                        <x-auth-session-status :status="session('success')" class="mb-5" />
                    @endif

                    @if (session('status'))
                        <x-auth-session-status :status="session('status')" class="mb-5" />
                    @endif

                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_24px_70px_-28px_rgba(15,23,42,0.28)] sm:p-8">
                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <div>
                                <x-input-label for="nip" value="NIP atau Username" />
                                <div class="relative mt-2">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <x-icon name="identification" class="h-[18px] w-[18px]" />
                                    </span>
                                    <x-text-input
                                        id="nip"
                                        name="nip"
                                        type="text"
                                        :value="old('nip')"
                                        class="pl-10"
                                        maxlength="18"
                                        autocomplete="username"
                                        placeholder="Masukkan NIP atau username"
                                        required
                                        autofocus
                                    />
                                </div>
                                <p class="mt-1.5 text-[11px] text-slate-400">Gunakan NIP atau username akun uji, tanpa spasi.</p>
                                <x-input-error :messages="$errors->get('nip')" />
                            </div>

                            <div x-data="{ showPassword: false }">
                                <div class="flex items-center justify-between gap-3">
                                    <x-input-label for="password" value="Kata Sandi" />
                                    <span class="text-[11px] font-medium text-slate-400">Wajib diisi</span>
                                </div>

                                <div class="relative mt-2">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                        <x-icon name="lock" class="h-[18px] w-[18px]" />
                                    </span>
                                    <x-text-input
                                        id="password"
                                        name="password"
                                        type="password"
                                        x-bind:type="showPassword ? 'text' : 'password'"
                                        class="px-10"
                                        autocomplete="current-password"
                                        placeholder="Masukkan kata sandi"
                                        required
                                    />
                                    <button
                                        type="button"
                                        class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-slate-400 transition hover:text-brand-600 focus:outline-none focus-visible:text-brand-600"
                                        x-on:click="showPassword = ! showPassword"
                                        x-bind:aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        aria-label="Tampilkan kata sandi"
                                        aria-controls="password"
                                        tabindex="0"
                                    >
                                        <x-icon name="eye" class="h-[18px] w-[18px]" x-show="! showPassword" />
                                        <x-icon name="eye-off" class="h-[18px] w-[18px]" x-show="showPassword" x-cloak />
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('password')" />
                            </div>

                            <div class="flex items-center justify-between gap-3 pt-0.5">
                                <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5 text-xs font-medium text-slate-600">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        name="remember"
                                        class="h-4 w-4 rounded border-slate-300 text-brand-600 shadow-sm transition focus:ring-brand-500/30"
                                    >
                                    <span>Ingat saya</span>
                                </label>
                            </div>

                            <x-primary-button class="w-full py-3">
                                Masuk ke SIAP-BPS
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </x-primary-button>
                        </form>

                        <div class="mt-6 border-t border-slate-100 pt-5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                Shortcut Login Cepat (Database)
                            </p>
                            <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-4">
                                <form method="POST" action="{{ route('login.quick') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="admin">
                                    <button
                                        type="submit"
                                        class="flex w-full flex-col items-center justify-center rounded-xl border border-brand-200 bg-brand-50/70 px-2 py-2.5 text-center transition hover:border-brand-400 hover:bg-brand-100/70"
                                        title="{{ $shortcutUsers['admin']?->name ?? 'Admin' }} ({{ $shortcutUsers['admin']?->nip ?? '-' }})"
                                    >
                                        <span class="text-xs font-bold text-brand-800">Admin</span>
                                        <span class="mt-0.5 max-w-full truncate text-[10px] text-brand-600">
                                            {{ $shortcutUsers['admin']?->name ?? 'Tidak ada' }}
                                        </span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('login.quick') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="pegawai">
                                    <button
                                        type="submit"
                                        class="flex w-full flex-col items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50/70 px-2 py-2.5 text-center transition hover:border-emerald-400 hover:bg-emerald-100/70"
                                        title="{{ $shortcutUsers['pegawai']?->name ?? 'Pegawai' }} ({{ $shortcutUsers['pegawai']?->nip ?? '-' }})"
                                    >
                                        <span class="text-xs font-bold text-emerald-800">Pegawai</span>
                                        <span class="mt-0.5 max-w-full truncate text-[10px] text-emerald-600">
                                            {{ $shortcutUsers['pegawai']?->name ?? 'Tidak ada' }}
                                        </span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('login.quick') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="kepala_tim">
                                    <button
                                        type="submit"
                                        class="flex w-full flex-col items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50/70 px-2 py-2.5 text-center transition hover:border-indigo-400 hover:bg-indigo-100/70"
                                        title="{{ $shortcutUsers['kepala_tim']?->name ?? 'Kepala Tim' }} ({{ $shortcutUsers['kepala_tim']?->nip ?? '-' }})"
                                    >
                                        <span class="text-xs font-bold text-indigo-800">Kepala Tim</span>
                                        <span class="mt-0.5 max-w-full truncate text-[10px] text-indigo-600">
                                            {{ $shortcutUsers['kepala_tim']?->name ?? 'Belum ada' }}
                                        </span>
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('login.quick') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="pimpinan">
                                    <button
                                        type="submit"
                                        class="flex w-full flex-col items-center justify-center rounded-xl border border-amber-200 bg-amber-50/70 px-2 py-2.5 text-center transition hover:border-amber-400 hover:bg-amber-100/70"
                                        title="{{ $shortcutUsers['pimpinan']?->name ?? 'Pimpinan' }} ({{ $shortcutUsers['pimpinan']?->nip ?? '-' }})"
                                    >
                                        <span class="text-xs font-bold text-amber-800">Pimpinan</span>
                                        <span class="mt-0.5 max-w-full truncate text-[10px] text-amber-700">
                                            {{ $shortcutUsers['pimpinan']?->name ?? 'Tidak ada' }}
                                        </span>
                                    </button>
                                </form>
                            </div>

                            @if (! empty($daftarPegawai) && $daftarPegawai->count() > 1)
                                <form method="POST" action="{{ route('login.quick') }}" class="mt-2.5 flex gap-2">
                                    @csrf
                                    <select
                                        name="user_id"
                                        class="block w-full rounded-xl border-slate-200 py-1.5 text-xs text-slate-700 focus:border-brand-500 focus:ring-brand-500"
                                    >
                                        @foreach ($daftarPegawai as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->nip }})</option>
                                        @endforeach
                                    </select>
                                    <button
                                        type="submit"
                                        class="shrink-0 rounded-xl border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200"
                                    >
                                        Masuk Pegawai
                                    </button>
                                </form>
                            @endif
                        </div>

                        <div class="mt-5 flex items-start gap-2.5 rounded-xl border border-slate-100 bg-slate-50/80 px-3.5 py-3">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <p class="text-[11px] leading-5 text-slate-500">
                                Lupa kata sandi? Hubungi Administrator SIAP-BPS untuk melakukan reset kata sandi.
                            </p>
                        </div>
                    </div>

                    <p class="mt-7 text-center text-[11px] leading-5 text-slate-400">
                        &copy; {{ now()->year }} BPS Kabupaten Cirebon. Akses hanya untuk pegawai yang berwenang.
                    </p>
                </div>
            </div>
        </main>
    </div>
</x-guest-layout>
