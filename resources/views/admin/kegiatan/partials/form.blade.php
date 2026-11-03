@php
    $isEdit = $kegiatan !== null;
    $action = $isEdit ? route('admin.kegiatan.update', $kegiatan) : route('admin.kegiatan.store');
    $warnaAwal = old('warna', $kegiatan->warna ?? '#2563EB');
    $statusAktif = old('is_active', $kegiatan?->is_active ?? true);
    $tahunForm = old('tahun', $kegiatan->tahun ?? $tahunSekarang);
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
                <h2 class="sikat-section-title">Identitas Kegiatan</h2>
                <p class="mt-1 text-xs text-slate-500">Informasi dasar kegiatan dan penanggung jawabnya.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600">
                <x-icon name="activity" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="nama" value="Nama Kegiatan *" />
                <x-text-input id="nama" name="nama" type="text" :value="old('nama', $kegiatan->nama ?? '')" class="mt-2" maxlength="255" placeholder="Nama lengkap kegiatan" required autofocus />
                <x-input-error :messages="$errors->get('nama')" />
            </div>

            <div>
                <x-input-label for="kode" value="Kode Kegiatan" />
                <x-text-input id="kode" name="kode" type="text" :value="old('kode', $kegiatan->kode ?? '')" class="mt-2 font-mono uppercase" maxlength="20" placeholder="Contoh: KSA-P" />
                <p class="mt-1.5 text-[11px] text-slate-400">Kode ini akan tampil pada kalender kegiatan.</p>
                <x-input-error :messages="$errors->get('kode')" />
            </div>

            <div>
                <x-input-label for="tim_id" value="Tim Pelaksana *" />
                <x-select-input id="tim_id" name="tim_id" class="mt-2" required>
                    <option value="">Pilih tim</option>
                    @foreach ($daftarTim as $timOption)
                        <option value="{{ $timOption->id }}" @selected((string) old('tim_id', $kegiatan->tim_id ?? '') === (string) $timOption->id)>{{ $timOption->nama }}</option>
                    @endforeach
                </x-select-input>
                <x-input-error :messages="$errors->get('tim_id')" />
            </div>

            <div>
                <x-input-label for="ketua_tim_id" value="Ketua Tim" />
                <x-select-input id="ketua_tim_id" name="ketua_tim_id" class="mt-2">
                    <option value="">Belum ditentukan</option>
                    @foreach ($daftarKetua as $ketuaOption)
                        <option value="{{ $ketuaOption->id }}" @selected((string) old('ketua_tim_id', $kegiatan->ketua_tim_id ?? '') === (string) $ketuaOption->id)>{{ $ketuaOption->name }} — {{ $ketuaOption->nip }}</option>
                    @endforeach
                </x-select-input>
                <p class="mt-1.5 text-[11px] text-slate-400">Hanya pegawai aktif yang ditampilkan.</p>
                <x-input-error :messages="$errors->get('ketua_tim_id')" />
            </div>

            <div>
                <x-input-label for="tahun" value="Tahun *" />
                <x-text-input id="tahun" name="tahun" type="number" :value="$tahunForm" class="mt-2" min="2020" max="2100" step="1" placeholder="2026" required />
                <x-input-error :messages="$errors->get('tahun')" />
            </div>

            <div>
                <x-input-label for="jadwal_teks" value="Jadwal (Teks)" />
                <x-text-input id="jadwal_teks" name="jadwal_teks" type="text" :value="old('jadwal_teks', $kegiatan->jadwal_teks ?? '')" class="mt-2" maxlength="255" placeholder="Contoh: 1 s.d. 31 Oktober 2026" />
                <p class="mt-1.5 text-[11px] text-slate-400">Informasi jadwal tambahan yang tampil pada tabel.</p>
                <x-input-error :messages="$errors->get('jadwal_teks')" />
            </div>
        </div>
    </section>

    <section class="sikat-card overflow-hidden">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Periode dan Tampilan</h2>
                <p class="mt-1 text-xs text-slate-500">Tanggal dan warna ini digunakan pada kalender kegiatan.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="calendar-days" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="periode_mulai" value="Tanggal Mulai" />
                <x-text-input id="periode_mulai" name="periode_mulai" type="date" :value="old('periode_mulai', $kegiatan?->periode_mulai?->format('Y-m-d') ?? '')" class="mt-2" />
                <x-input-error :messages="$errors->get('periode_mulai')" />
            </div>

            <div>
                <x-input-label for="periode_selesai" value="Tanggal Selesai" />
                <x-text-input id="periode_selesai" name="periode_selesai" type="date" :value="old('periode_selesai', $kegiatan?->periode_selesai?->format('Y-m-d') ?? '')" class="mt-2" />
                <p class="mt-1.5 text-[11px] text-slate-400">Tidak boleh lebih awal dari tanggal mulai.</p>
                <x-input-error :messages="$errors->get('periode_selesai')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="warna" value="Warna Kegiatan *" />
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
                        <p class="text-xs font-semibold text-slate-700">Pratinjau warna kalender</p>
                        <code class="mt-1 inline-flex rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-semibold text-slate-600" x-text="warna.toUpperCase()">{{ strtoupper($warnaAwal) }}</code>
                    </div>
                    <span class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-white shadow-sm" :style="'background-color: ' + warna">
                        <span class="h-2 w-2 rounded-full bg-white/80"></span>
                        Warna kegiatan
                    </span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Gunakan format heksadesimal #RRGGBB.</p>
                <x-input-error :messages="$errors->get('warna')" />
            </div>

            <div class="md:col-span-2">
                <input type="hidden" name="is_active" value="0">
                <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600 shadow-sm focus:ring-brand-500/30"
                        @checked($statusAktif)
                    >
                    <span>
                        <span class="block text-sm font-semibold text-slate-800">Aktifkan kegiatan</span>
                        <span class="mt-0.5 block text-xs leading-5 text-slate-500">Kegiatan nonaktif tidak akan tampil pada dropdown pemilihan kegiatan di tahap berikutnya.</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('is_active')" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <a href="{{ route('admin.kegiatan.index') }}" class="sikat-btn-secondary">Batal</a>
            <button type="submit" class="sikat-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kegiatan' }}
            </button>
        </div>
    </section>
</form>
