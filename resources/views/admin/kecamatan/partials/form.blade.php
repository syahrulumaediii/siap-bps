@php
    $isEdit = $kecamatan !== null;
    $action = $isEdit ? route('admin.kecamatan.update', $kecamatan) : route('admin.kecamatan.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-form-errors />

    <section class="sikat-card overflow-hidden">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Informasi Kecamatan</h2>
                <p class="mt-1 text-xs text-slate-500">Kode tiga digit wajib unik dan disimpan sebagai teks.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="map-pin" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="kode" value="Kode Kecamatan *" />
                <x-text-input
                    id="kode"
                    name="kode"
                    type="text"
                    :value="old('kode', $kecamatan->kode ?? '')"
                    class="mt-2 font-mono tracking-[0.25em]"
                    inputmode="numeric"
                    pattern="[0-9]{3}"
                    maxlength="3"
                    placeholder="010"
                    required
                    autofocus
                />
                <p class="mt-1.5 text-[11px] text-slate-400">Tepat 3 digit angka. Contoh: 010, 081, 231.</p>
                <x-input-error :messages="$errors->get('kode')" />
            </div>

            <div>
                <x-input-label for="nama" value="Nama Kecamatan *" />
                <x-text-input id="nama" name="nama" type="text" :value="old('nama', $kecamatan->nama ?? '')" class="mt-2" maxlength="100" placeholder="Contoh: WALED" required />
                <p class="mt-1.5 text-[11px] text-slate-400">Maksimal 100 karakter dan harus unik.</p>
                <x-input-error :messages="$errors->get('nama')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="nilai_transport" value="Standar Biaya Transport PP (Rp) *" />
                <div class="relative mt-2">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-xs font-semibold text-slate-400">
                        Rp
                    </span>
                    <x-text-input
                        id="nilai_transport"
                        name="nilai_transport"
                        type="number"
                        min="0"
                        step="1000"
                        :value="old('nilai_transport', $kecamatan ? (int) $kecamatan->nilai_transport : 0)"
                        class="pl-11"
                        placeholder="170000"
                        required
                    />
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Standar rate transport Pergi-Pulang (PP) berdasarkan SK KPA BPS Kabupaten Cirebon.</p>
                <x-input-error :messages="$errors->get('nilai_transport')" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <a href="{{ route('admin.kecamatan.index') }}" class="sikat-btn-secondary">Batal</a>
            <button type="submit" class="sikat-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kecamatan' }}
            </button>
        </div>
    </section>
</form>
