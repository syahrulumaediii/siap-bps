@php
    $isAdmin = $user->isAdmin();
    $avatarUrl = $user->avatarUrl();
    $statusKepegawaian = old('status_kepegawaian', $user->status_kepegawaian ?? '');
    $timTerpilih = old('tim_id', $user->tim_id ?? '');
@endphp

<form
    method="POST"
    action="{{ route('profile.update') }}"
    enctype="multipart/form-data"
    class="space-y-6"
    x-data="{
        previewUrl: null,
        fileName: '',
        fileSize: '',
        handleFile(event) {
            const file = event.target.files?.[0];
            if (!file) {
                this.clearSelection();
                return;
            }
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
            }
            this.fileName = file.name;
            this.fileSize = (file.size / 1024).toFixed(0) + ' KB';
            if (file.type.startsWith('image/')) {
                this.previewUrl = URL.createObjectURL(file);
            } else {
                this.previewUrl = null;
            }
        },
        clearSelection() {
            if (this.previewUrl) {
                URL.revokeObjectURL(this.previewUrl);
            }
            this.previewUrl = null;
            this.fileName = '';
            this.fileSize = '';
            if (this.$refs.fotoInput) {
                this.$refs.fotoInput.value = '';
            }
        }
    }"
>
    @csrf
    @method('PATCH')

    {{-- 1. Profile Image --}}
    <section id="foto-profil" class="siap-card overflow-hidden scroll-mt-24">
        <div class="siap-card-header">
            <div>
                <h2 class="siap-section-title">Foto Profil</h2>
                <p class="mt-1 text-xs text-slate-500">Unggah foto formal atau potret wajah yang jelas untuk identitas akun Anda.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-50 text-sky-600">
                <x-icon name="photograph" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:p-6">
            <div class="relative shrink-0">
                <template x-if="previewUrl">
                    <img
                        :src="previewUrl"
                        alt="Pratinjau foto profil"
                        class="h-24 w-24 rounded-2xl object-cover shadow-md ring-4 ring-brand-50"
                    >
                </template>

                <template x-if="!previewUrl">
                    @if ($avatarUrl)
                        <img
                            src="{{ $avatarUrl }}"
                            alt="Foto profil {{ $user->name }}"
                            class="h-24 w-24 rounded-2xl object-cover shadow-md ring-4 ring-slate-100"
                        >
                    @else
                        <span class="grid h-24 w-24 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-2xl font-extrabold text-white shadow-md shadow-brand-600/20 ring-4 ring-slate-100">
                            {{ $user->initials() }}
                        </span>
                    @endif
                </template>

                <span
                    x-show="previewUrl"
                    x-cloak
                    class="absolute -bottom-1.5 -right-1.5 inline-flex items-center rounded-full bg-brand-600 px-2 py-0.5 text-[10px] font-bold text-white shadow ring-2 ring-white"
                >
                    Baru
                </span>
            </div>

            <div class="min-w-0 flex-1 space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <label
                        for="foto_profil"
                        class="siap-btn-secondary cursor-pointer py-2 text-xs"
                    >
                        <x-icon name="upload" class="h-4 w-4 text-slate-500" />
                        <span>{{ $avatarUrl ? 'Ganti Foto' : 'Pilih Foto' }}</span>
                    </label>

                    <input
                        id="foto_profil"
                        name="foto_profil"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        x-ref="fotoInput"
                        x-on:change="handleFile($event)"
                    >

                    <button
                        type="button"
                        x-show="fileName"
                        x-cloak
                        x-on:click="clearSelection()"
                        class="siap-btn-secondary py-2 text-xs text-slate-600"
                    >
                        <x-icon name="close" class="h-3.5 w-3.5" />
                        Batal Pilih
                    </button>

                    @if ($avatarUrl)
                        <button
                            type="submit"
                            form="delete-photo-form"
                            x-show="!fileName"
                            class="siap-btn-danger py-2 text-xs"
                        >
                            <x-icon name="trash" class="h-3.5 w-3.5" />
                            Hapus Foto
                        </button>
                    @endif
                </div>

                <div x-show="fileName" x-cloak class="inline-flex max-w-full items-center gap-2 rounded-lg border border-brand-100 bg-brand-50/70 px-3 py-1.5 text-[11px] font-medium text-brand-800">
                    <x-icon name="photograph" class="h-3.5 w-3.5 shrink-0 text-brand-600" />
                    <span class="truncate" x-text="fileName"></span>
                    <span class="shrink-0 text-brand-600" x-text="'(' + fileSize + ')'"></span>
                </div>

                <p class="text-[11px] leading-5 text-slate-500">
                    Format yang didukung: JPG, JPEG, PNG, atau WEBP dengan ukuran maksimal 2 MB. Disarankan rasio foto 1:1 (persegi).
                </p>

                <x-input-error :messages="$errors->get('foto_profil')" />
            </div>
        </div>
    </section>

    {{-- 2. Personal Information --}}
    <section id="informasi-pribadi" class="siap-card overflow-hidden scroll-mt-24">
        <div class="siap-card-header">
            <div>
                <h2 class="siap-section-title">Informasi Pribadi</h2>
                <p class="mt-1 text-xs text-slate-500">Perbarui nama lengkap serta informasi kontak yang digunakan untuk komunikasi dan notifikasi.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="user" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div class="sm:col-span-2">
                <x-input-label for="name" value="Nama Lengkap *" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="user" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="name"
                        name="name"
                        type="text"
                        class="pl-10"
                        :value="old('name', $user->name)"
                        maxlength="150"
                        autocomplete="name"
                        placeholder="Nama lengkap beserta gelar"
                        required
                    />
                </div>
                <x-input-error :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" value="Alamat Email" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="mail" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="email"
                        name="email"
                        type="email"
                        class="pl-10"
                        :value="old('email', $user->email)"
                        maxlength="255"
                        autocomplete="email"
                        placeholder="nama.pegawai@bps.go.id"
                    />
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Opsional. Digunakan untuk notifikasi berkas, agenda, dan status persetujuan.</p>
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div>
                <x-input-label for="no_whatsapp" value="Nomor WhatsApp" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="send" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="no_whatsapp"
                        name="no_whatsapp"
                        type="text"
                        class="pl-10"
                        :value="old('no_whatsapp', $user->no_whatsapp)"
                        maxlength="20"
                        inputmode="tel"
                        placeholder="081234567890"
                    />
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Format Indonesia (contoh: 081234567890 atau 6281234567890).</p>
                <x-input-error :messages="$errors->get('no_whatsapp')" />
            </div>
        </div>
    </section>

    {{-- 3. Work Information --}}
    <section id="informasi-pekerjaan" class="siap-card overflow-hidden scroll-mt-24">
        <div class="siap-card-header">
            <div>
                <h2 class="siap-section-title">Informasi Pekerjaan</h2>
                <p class="mt-1 text-xs text-slate-500">Detail jabatan, golongan, unit kerja, dan identitas kepegawaian Anda di BPS.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-violet-50 text-violet-600">
                <x-icon name="briefcase" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div>
                <x-input-label for="nip_readonly" value="NIP" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="identification" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="nip_readonly"
                        type="text"
                        class="bg-slate-50 pl-10 font-mono text-slate-600"
                        :value="$user->nip"
                        disabled
                    />
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">NIP dikunci dan hanya dapat diubah oleh Administrator.</p>
            </div>

            <div>
                <x-input-label for="role_readonly" value="Role Akun" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="role_readonly"
                        type="text"
                        class="bg-slate-50 pl-10 text-slate-600"
                        :value="$user->role?->label() ?? '-'"
                        disabled
                    />
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Hak akses dikelola melalui menu Role &amp; Permission.</p>
            </div>

            <div>
                <x-input-label for="jabatan" value="Jabatan" />
                <x-text-input
                    id="jabatan"
                    name="jabatan"
                    type="text"
                    class="mt-2"
                    :value="old('jabatan', $user->jabatan)"
                    maxlength="150"
                    placeholder="Contoh: Statistisi Ahli Muda"
                />
                <x-input-error :messages="$errors->get('jabatan')" />
            </div>

            <div>
                <x-input-label for="golongan" value="Golongan" />
                <x-text-input
                    id="golongan"
                    name="golongan"
                    type="text"
                    class="mt-2"
                    :value="old('golongan', $user->golongan)"
                    maxlength="10"
                    placeholder="Contoh: III/c"
                />
                <x-input-error :messages="$errors->get('golongan')" />
            </div>

            <div>
                <x-input-label for="status_kepegawaian" value="Status Kepegawaian" />
                <x-select-input id="status_kepegawaian" name="status_kepegawaian" class="mt-2">
                    <option value="">Belum diisi</option>
                    <option value="PNS" @selected($statusKepegawaian === 'PNS')>PNS</option>
                    <option value="PPPK" @selected($statusKepegawaian === 'PPPK')>PPPK</option>
                </x-select-input>
                <x-input-error :messages="$errors->get('status_kepegawaian')" />
            </div>

            <div>
                <x-input-label for="unit_kerja" value="Unit Kerja" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="building" class="h-[18px] w-[18px]" />
                    </span>
                    <x-text-input
                        id="unit_kerja"
                        name="unit_kerja"
                        type="text"
                        class="pl-10"
                        :value="old('unit_kerja', $user->unit_kerja)"
                        maxlength="150"
                        placeholder="Contoh: BPS Kabupaten Cirebon"
                    />
                </div>
                <x-input-error :messages="$errors->get('unit_kerja')" />
            </div>

            <div class="sm:col-span-2">
                @if ($isAdmin)
                    <x-input-label for="tim_id" value="Tim Kerja" />
                    <x-select-input id="tim_id" name="tim_id" class="mt-2">
                        <option value="">Belum ditentukan</option>
                        @foreach ($daftarTim as $timOption)
                            <option value="{{ $timOption->id }}" @selected((string) $timTerpilih === (string) $timOption->id)>
                                {{ $timOption->nama }}
                            </option>
                        @endforeach
                    </x-select-input>
                    <p class="mt-1.5 text-[11px] text-slate-400">Opsional. Menentukan penempatan tim kerja pegawai.</p>
                    <x-input-error :messages="$errors->get('tim_id')" />
                @else
                    <x-input-label for="tim_readonly" value="Tim Kerja" />
                    <div class="relative mt-2">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <x-icon name="users" class="h-[18px] w-[18px]" />
                        </span>
                        <x-text-input
                            id="tim_readonly"
                            type="text"
                            class="bg-slate-50 pl-10 text-slate-600"
                            :value="$user->tim?->nama ?? 'Belum ditentukan'"
                            disabled
                        />
                    </div>
                    <p class="mt-1.5 text-[11px] text-slate-400">Penempatan tim kerja dikelola oleh Administrator SIAP-BPS.</p>
                @endif
            </div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p class="text-[11px] text-slate-500">
                Pastikan data yang Anda masukkan sesuai dengan dokumen kepegawaian.
            </p>
            <x-primary-button>
                <x-icon name="check" class="h-4 w-4" />
                Simpan Perubahan Profil
            </x-primary-button>
        </div>
    </section>
</form>

@if ($avatarUrl)
    <form id="delete-photo-form" method="POST" action="{{ route('profile.photo.destroy') }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
