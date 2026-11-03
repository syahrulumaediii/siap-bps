<form method="POST" action="{{ route('password.update') }}" class="space-y-5 p-5 sm:p-6">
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
                class="pl-10"
                autocomplete="current-password"
                placeholder="Masukkan kata sandi saat ini"
                required
            />
        </div>
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>

    <div class="border-t border-slate-100 pt-5">
        <x-input-label for="password" value="Kata sandi baru" />
        <div class="relative mt-2">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <x-icon name="key" class="h-[18px] w-[18px]" />
            </span>
            <x-text-input
                id="password"
                name="password"
                type="password"
                class="pl-10"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                required
            />
        </div>
        <p class="mt-1.5 text-[11px] text-slate-400">Minimal 8 karakter. Gunakan kombinasi yang tidak mudah ditebak.</p>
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
                class="pl-10"
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
                required
            />
        </div>
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
    </div>

    <div class="flex items-center justify-end border-t border-slate-100 pt-5">
        <x-primary-button>
            <x-icon name="check" class="h-4 w-4" />
            Simpan Kata Sandi
        </x-primary-button>
    </div>
</form>
