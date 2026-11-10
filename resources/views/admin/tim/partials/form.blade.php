@php
    $isEdit = $tim !== null;
    $warnaAwal = old('warna', $tim->warna ?? '#2563EB');
    $action = $isEdit ? route('admin.tim.update', $tim) : route('admin.tim.store');
    $selectedKepalaTim = old('kepala_tim_id', $tim->kepala_tim_id ?? '');

    $pegawaiSelectOptions = collect($pegawaiOptions ?? [])
        ->map(fn ($p) => [
            'value' => (string) $p->id,
            'label' => $p->name,
            'nip' => $p->nip,
            'sublabel' => $p->nip . ($p->jabatan ? ' — ' . $p->jabatan : ''),
            'search' => $p->name . ' ' . $p->nip . ' ' . ($p->jabatan ?? ''),
        ])
        ->all();
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-form-errors />

    <section class="sikat-card">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Informasi Tim</h2>
                <p class="mt-1 text-xs text-slate-500">Isi identitas dasar tim dan tunjuk Kepala Tim. Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="layers" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="kode" value="Kode Tim *" />
                <x-text-input id="kode" name="kode" type="text" :value="old('kode', $tim->kode ?? '')" class="mt-2" maxlength="20" placeholder="Contoh: ipds" required autofocus />
                <p class="mt-1.5 text-[11px] text-slate-400">Maksimal 20 karakter dan harus unik.</p>
                <x-input-error :messages="$errors->get('kode')" />
            </div>

            <div>
                <x-input-label for="nama" value="Nama Tim *" />
                <x-text-input id="nama" name="nama" type="text" :value="old('nama', $tim->nama ?? '')" class="mt-2" maxlength="100" placeholder="Contoh: Tim IPDS" required />
                <p class="mt-1.5 text-[11px] text-slate-400">Nama resmi tim atau seksi.</p>
                <x-input-error :messages="$errors->get('nama')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="kepala_tim_id" value="Kepala Tim (Pegawai Penanggung Jawab / ACC Cuti)" />
                <x-searchable-select
                    id="kepala_tim_id"
                    name="kepala_tim_id"
                    :options="$pegawaiSelectOptions"
                    :selected="$selectedKepalaTim"
                    placeholder="Pilih pegawai yang ditunjuk sebagai Kepala Tim (opsional)..."
                    search-placeholder="Ketik nama atau NIP pegawai..."
                    :nullable="true"
                    class="mt-2"
                />
                <p class="mt-1.5 text-[11px] text-slate-400">Pegawai yang ditunjuk sebagai Kepala Tim akan memiliki dashboard &amp; sidebar khusus untuk meng-ACC pengajuan cuti anggota tim ini.</p>
                <x-input-error :messages="$errors->get('kepala_tim_id')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="warna" value="Warna Identitas *" />
                <div
                    class="mt-2 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-3 sm:flex-row sm:items-center"
                    x-data="{ warna: @js($warnaAwal) }"
                >
                    <input
                        id="warna"
                        name="warna"
                        type="color"
                        x-model="warna"
                        class="h-12 w-16 cursor-pointer rounded-xl border border-slate-200 bg-white p-1 shadow-sm focus:outline-none focus:ring-4 focus:ring-brand-500/10"
                        required
                    >
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-slate-700">Pratinjau warna</p>
                        <code class="mt-1 inline-flex rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600" x-text="warna.toUpperCase()">{{ strtoupper($warnaAwal) }}</code>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-white shadow-sm" :style="'background-color: ' + warna">
                        <span class="h-2 w-2 rounded-full bg-white/80"></span>
                        Warna tim
                    </span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Gunakan format heksadesimal #RRGGBB.</p>
                <x-input-error :messages="$errors->get('warna')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="keterangan" value="Keterangan" />
                <x-textarea-input id="keterangan" name="keterangan" class="mt-2" maxlength="500" rows="4" placeholder="Deskripsi singkat mengenai tim ini (opsional).">{{ old('keterangan', $tim->keterangan ?? '') }}</x-textarea-input>
                <div class="mt-1.5 flex items-center justify-between gap-3">
                    <p class="text-[11px] text-slate-400">Maksimal 500 karakter.</p>
                    <span class="text-[11px] text-slate-400">{{ strlen(old('keterangan', $tim->keterangan ?? '')) }}/500</span>
                </div>
                <x-input-error :messages="$errors->get('keterangan')" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <a href="{{ route('admin.tim.index') }}" class="sikat-btn-secondary">Batal</a>
            <button type="submit" class="sikat-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tim' }}
            </button>
        </div>
    </section>
</form>
