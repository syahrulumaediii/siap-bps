@php
    $isEdit = $pegawai !== null;
    $isSelf = $isSelf ?? false;
    $action = $isEdit ? route('admin.pegawai.update', $pegawai) : route('admin.pegawai.store');
    $roleAwal = old('role', $pegawai?->role?->value ?? 'pegawai');
    $statusAktif = old('is_active', $pegawai?->is_active ?? true);
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-form-errors />

    @if ($isSelf)
        <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5">
            <x-icon name="shield-check" class="mt-0.5 h-4 w-4 shrink-0 text-amber-700" />
            <p class="text-xs leading-5 text-amber-900">
                Ini adalah akun Anda sendiri. Role dan status aktif dikunci agar Anda tidak kehilangan akses administrator.
            </p>
        </div>
    @endif

    <section class="siap-card overflow-hidden">
        <div class="siap-card-header">
            <div>
                <h2 class="siap-section-title">Identitas Pegawai</h2>
                <p class="mt-1 text-xs text-slate-500">Data kepegawaian sesuai master BPS Kabupaten Cirebon.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="identification" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="nip" value="NIP *" />
                <x-text-input
                    id="nip"
                    name="nip"
                    type="text"
                    :value="old('nip', $pegawai->nip ?? '')"
                    class="mt-2 font-mono"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="18"
                    placeholder="Masukkan NIP"
                    required
                    autofocus
                />
                <p class="mt-1.5 text-[11px] text-slate-400">Hanya angka, maksimal 18 karakter. NIP disimpan sebagai teks.</p>
                <x-input-error :messages="$errors->get('nip')" />
            </div>

            <div>
                <x-input-label for="username" value="Username *" />
                <x-text-input
                    id="username"
                    name="username"
                    type="text"
                    :value="old('username', $pegawai->username ?? '')"
                    class="mt-2 font-mono"
                    maxlength="50"
                    placeholder="Contoh: e_aprianto"
                    required
                />
                <p class="mt-1.5 text-[11px] text-slate-400">Digunakan untuk login. Huruf, angka, titik, underscore, atau strip.</p>
                <x-input-error :messages="$errors->get('username')" />
            </div>

            <div>
                <x-input-label for="name" value="Nama Lengkap *" />
                <x-text-input id="name" name="name" type="text" :value="old('name', $pegawai->name ?? '')" class="mt-2" maxlength="150" placeholder="Nama lengkap dan gelar" required />
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="jabatan" value="Jabatan" />
                <x-text-input id="jabatan" name="jabatan" type="text" :value="old('jabatan', $pegawai->jabatan ?? '')" class="mt-2" maxlength="150" placeholder="Contoh: Statistisi Ahli Muda" />
                <x-input-error :messages="$errors->get('jabatan')" />
            </div>

            <div>
                <x-input-label for="golongan" value="Golongan" />
                <x-text-input id="golongan" name="golongan" type="text" :value="old('golongan', $pegawai->golongan ?? '')" class="mt-2" maxlength="10" placeholder="Contoh: III/c" />
                <x-input-error :messages="$errors->get('golongan')" />
            </div>

            <div>
                <x-input-label for="status_kepegawaian" value="Status Kepegawaian" />
                <x-select-input id="status_kepegawaian" name="status_kepegawaian" class="mt-2">
                    <option value="">Belum diisi</option>
                    <option value="PNS" @selected(old('status_kepegawaian', $pegawai->status_kepegawaian ?? '') === 'PNS')>PNS</option>
                    <option value="PPPK" @selected(old('status_kepegawaian', $pegawai->status_kepegawaian ?? '') === 'PPPK')>PPPK</option>
                </x-select-input>
                <x-input-error :messages="$errors->get('status_kepegawaian')" />
            </div>

            <div>
                <x-input-label for="unit_kerja" value="Unit Kerja" />
                <x-text-input id="unit_kerja" name="unit_kerja" type="text" :value="old('unit_kerja', $pegawai->unit_kerja ?? '')" class="mt-2" maxlength="150" placeholder="Contoh: BPS Kabupaten/Kota" />
                <x-input-error :messages="$errors->get('unit_kerja')" />
            </div>
        </div>
    </section>

    <section class="siap-card overflow-hidden">
        <div class="siap-card-header">
            <div>
                <h2 class="siap-section-title">Akses dan Penempatan</h2>
                <p class="mt-1 text-xs text-slate-500">Atur tim, role, dan status akun pengguna.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600">
                <x-icon name="shield-check" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="tim_id" value="Tim" />
                <x-select-input id="tim_id" name="tim_id" class="mt-2">
                    <option value="">Belum ditentukan</option>
                    @foreach ($daftarTim as $timOption)
                        <option value="{{ $timOption->id }}" @selected((string) old('tim_id', $pegawai->tim_id ?? '') === (string) $timOption->id)>{{ $timOption->nama }}</option>
                    @endforeach
                </x-select-input>
                <p class="mt-1.5 text-[11px] text-slate-400">Penempatan tim bersifat opsional.</p>
                <x-input-error :messages="$errors->get('tim_id')" />
            </div>

            <div>
                <x-input-label for="role" value="Role *" />
                @if ($isSelf)
                    <input type="hidden" name="role" value="{{ $roleAwal }}">
                    <x-select-input id="role" class="mt-2" disabled>
                        <option value="{{ $roleAwal }}" selected>{{ \App\Enums\Role::from($roleAwal)->label() }}</option>
                    </x-select-input>
                @else
                    <x-select-input id="role" name="role" class="mt-2" required>
                        @foreach (\App\Enums\Role::cases() as $roleOption)
                            <option value="{{ $roleOption->value }}" @selected($roleAwal === $roleOption->value)>{{ $roleOption->label() }}</option>
                        @endforeach
                    </x-select-input>
                @endif
                <p class="mt-1.5 text-[11px] text-slate-400">Administrator memiliki akses ke seluruh master data. Role lain mengikuti permission yang diatur pada menu Role &amp; Permission.</p>
                <x-input-error :messages="$errors->get('role')" />
            </div>

            <div class="md:col-span-2">
                <input type="hidden" name="is_active" value="{{ $isSelf ? '1' : '0' }}">
                <label @class([
                    'flex items-start gap-3 rounded-2xl border p-4',
                    'border-slate-200 bg-slate-50/60' => ! $isSelf,
                    'border-emerald-200 bg-emerald-50/50' => $isSelf,
                ])>
                    <input
                        type="checkbox"
                        name="{{ $isSelf ? 'is_active_locked' : 'is_active' }}"
                        value="1"
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600 shadow-sm focus:ring-brand-500/30"
                        @checked($statusAktif)
                        @disabled($isSelf)
                    >
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Akun aktif</span>
                        <span class="mt-0.5 block text-xs leading-5 text-slate-500">
                            {{ $isSelf ? 'Akun Anda sendiri selalu aktif dan tidak dapat dinonaktifkan dari halaman ini.' : 'Akun nonaktif tidak dapat login, tetapi seluruh riwayat datanya tetap tersimpan.' }}
                        </span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('is_active')" />
            </div>
        </div>
    </section>

    @if (! $isEdit)
        <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                <x-icon name="key" class="h-4 w-4" />
            </span>
            <div>
                <p class="text-sm font-semibold text-brand-950">Kata sandi awal otomatis</p>
                <p class="mt-1 text-xs leading-5 text-brand-900/70">
                    Kata sandi akun baru menggunakan <strong>password</strong> dan langsung disimpan dalam bentuk hash. Sampaikan kata sandi tersebut kepada pegawai.
                </p>
            </div>
        </div>
    @else
        <section class="siap-card overflow-hidden">
            <div class="siap-card-header">
                <div>
                    <h2 class="siap-section-title">Kata Sandi Baru <span class="font-normal text-slate-400">(Opsional)</span></h2>
                    <p class="mt-1 text-xs text-slate-500">Kosongkan kedua kolom jika kata sandi tidak ingin diubah.</p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="key" class="h-[18px] w-[18px]" />
                </span>
            </div>

            <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
                <div>
                    <x-input-label for="password" value="Kata Sandi Baru" />
                    <x-text-input id="password" name="password" type="password" class="mt-2" autocomplete="new-password" placeholder="Minimal 8 karakter" />
                    <x-input-error :messages="$errors->get('password')" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi Baru" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-2" autocomplete="new-password" placeholder="Ulangi kata sandi baru" />
                </div>
            </div>
        </section>
    @endif

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.pegawai.index') }}" class="siap-btn-secondary">Batal</a>
        <button type="submit" class="siap-btn-primary">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pegawai' }}
        </button>
    </div>
</form>
