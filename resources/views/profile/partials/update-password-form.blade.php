<form
    method="POST"
    action="{{ route('password.update') }}"
    class="space-y-5 p-5 sm:p-6"
    x-data="{
        showCurrent: false,
        showNew: false,
        showConfirm: false,
        newPassword: '',
        get hasMinLength() { return this.newPassword.length >= 8; },
        get hasLetter() { return /[A-Za-z]/.test(this.newPassword); },
        get hasNumber() { return /[0-9]/.test(this.newPassword); },
        get hasSymbol() { return /[^A-Za-z0-9\s]/.test(this.newPassword); },
    }"
>
    @csrf
    @method('PUT')

    <div>
        <x-input-label for="current_password" value="Kata sandi saat ini" />
        <div class="relative mt-2">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="lock" class="h-[18px] w-[18px]" />
            </span>
            <x-text-input
                id="current_password"
                name="current_password"
                type="password"
                x-bind:type="showCurrent ? 'text' : 'password'"
                class="pl-10 pr-11"
                autocomplete="current-password"
                placeholder="Masukkan kata sandi saat ini"
                required
            />
            <button
                type="button"
                x-on:click="showCurrent = !showCurrent"
                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none"
                aria-label="Tampilkan kata sandi saat ini"
            >
                <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showCurrent" />
                <x-icon name="eye-off" class="h-[18px] w-[18px]" x-show="showCurrent" x-cloak />
            </button>
        </div>
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>

    <div class="grid gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2">
        <div>
            <x-input-label for="password" value="Kata sandi baru" />
            <div class="relative mt-2">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="key" class="h-[18px] w-[18px]" />
                </span>
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    x-model="newPassword"
                    x-bind:type="showNew ? 'text' : 'password'"
                    class="pl-10 pr-11"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter (huruf, angka, simbol)"
                    required
                />
                <button
                    type="button"
                    x-on:click="showNew = !showNew"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none"
                    aria-label="Tampilkan kata sandi baru"
                >
                    <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showNew" />
                    <x-icon name="eye-off" class="h-[18px] w-[18px]" x-show="showNew" x-cloak />
                </button>
            </div>
            <ul class="mt-2 space-y-1 text-[11px]">
                <li class="flex items-center gap-1.5" :class="hasMinLength ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                    <x-icon name="check" class="h-3 w-3 shrink-0" />
                    Minimal 8 karakter
                </li>
                <li class="flex items-center gap-1.5" :class="hasLetter ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                    <x-icon name="check" class="h-3 w-3 shrink-0" />
                    Mengandung huruf (a–z / A–Z)
                </li>
                <li class="flex items-center gap-1.5" :class="hasNumber ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                    <x-icon name="check" class="h-3 w-3 shrink-0" />
                    Mengandung angka (0–9)
                </li>
                <li class="flex items-center gap-1.5" :class="hasSymbol ? 'text-emerald-600 font-medium' : 'text-slate-400'">
                    <x-icon name="check" class="h-3 w-3 shrink-0" />
                    Mengandung karakter khusus/simbol (contoh: !@#$%^&amp;*)
                </li>
            </ul>
            <x-input-error :messages="$errors->updatePassword->get('password')" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi baru" />
            <div class="relative mt-2">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                </span>
                <x-text-input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    x-bind:type="showConfirm ? 'text' : 'password'"
                    class="pl-10 pr-11"
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
                    required
                />
                <button
                    type="button"
                    x-on:click="showConfirm = !showConfirm"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600 focus:outline-none"
                    aria-label="Tampilkan konfirmasi kata sandi baru"
                >
                    <x-icon name="eye" class="h-[18px] w-[18px]" x-show="!showConfirm" />
                    <x-icon name="eye-off" class="h-[18px] w-[18px]" x-show="showConfirm" x-cloak />
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
        </div>
    </div>

    <div class="flex items-center justify-end border-t border-slate-100 pt-5">
        <x-primary-button>
            <x-icon name="check" class="h-4 w-4" />
            Simpan Kata Sandi
        </x-primary-button>
    </div>
</form>
