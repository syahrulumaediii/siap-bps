<x-guest-layout>
    <div class="relative flex h-screen w-full items-center justify-center overflow-hidden bg-[#07152f] px-5">
        {{-- Background Fullscreen Kantor BPS Kabupaten Cirebon --}}
        <img
            src="{{ asset('images/kantor-bps-cirebon.jpg') }}"
            alt="Kantor BPS Kabupaten Cirebon"
            class="absolute inset-0 h-full w-full scale-105 object-cover"
            loading="eager"
            decoding="async"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#07152f]/70 via-[#0b234d]/45 to-[#07152f]/70"></div>

        {{-- Kartu Login Glassmorphism di Tengah --}}
        <div class="relative z-10 w-full max-w-[380px]">
            <div class="rounded-2xl border border-white/40 bg-white/75 p-7 shadow-[0_28px_80px_-20px_rgba(7,21,47,0.65)] backdrop-blur-xl sm:p-8">
                <div class="mb-6 flex flex-col items-center text-center">
                    <x-brand-logo />
                    <p class="mt-2.5 text-xs font-medium text-slate-700">
                        BPS Kabupaten Cirebon
                    </p>
                </div>

                @if (session('success'))
                    <x-auth-session-status :status="session('success')" class="mb-4" />
                @endif

                @if (session('status'))
                    <x-auth-session-status :status="session('status')" class="mb-4" />
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="username" value="Username" class="!text-slate-800" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="identification" class="h-[18px] w-[18px]" />
                            </span>
                            <x-text-input
                                id="username"
                                name="username"
                                type="text"
                                :value="old('username')"
                                class="!border-white/70 !bg-white/95 pl-10 shadow-sm focus:!border-brand-500 focus:!bg-white"
                                maxlength="50"
                                autocomplete="username"
                                placeholder="Masukkan username"
                                required
                                autofocus
                            />
                        </div>
                        <x-input-error :messages="$errors->get('username')" />
                    </div>

                    <div x-data="{ showPassword: false }">
                        <x-input-label for="password" value="Kata Sandi" class="!text-slate-800" />
                        <div class="relative mt-1.5">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="lock" class="h-[18px] w-[18px]" />
                            </span>
                            <x-text-input
                                id="password"
                                name="password"
                                type="password"
                                x-bind:type="showPassword ? 'text' : 'password'"
                                class="!border-white/70 !bg-white/95 px-10 shadow-sm focus:!border-brand-500 focus:!bg-white"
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

                    <div class="flex items-center pt-0.5">
                        <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2 text-xs font-medium text-slate-700">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="h-4 w-4 rounded border-slate-300 bg-white/90 text-brand-600 shadow-sm transition focus:ring-brand-500/30"
                            >
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <x-primary-button class="w-full py-2.5 shadow-md shadow-brand-900/20">
                        Masuk
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </x-primary-button>
                </form>

                <p class="mt-5 text-center text-[11px] font-medium text-slate-600">
                    Lupa kata sandi? Hubungi Administrator SIAP-BPS.
                </p>
            </div>

            <p class="mt-4 text-center text-[11px] text-white/75 drop-shadow">
                &copy; {{ now()->year }} BPS Kabupaten Cirebon
            </p>
        </div>
    </div>
</x-guest-layout>
