@php
    $agenda = $agenda ?? null;
    $isEdit = $agenda !== null;
    $isAdmin = $isAdmin ?? false;
    $action = $isEdit
        ? route($isAdmin ? 'admin.agenda.update' : 'agenda.update', $agenda)
        : route($isAdmin ? 'admin.agenda.store' : 'agenda.store');

    $kegiatanOptions = $daftarKegiatan->groupBy(
        fn ($kegiatan) => $kegiatan->tim?->nama ?? 'Tanpa Tim'
    );

    $kecamatanOptions = $daftarKecamatan
        ->map(fn ($kecamatan): array => [
            'value' => (string) $kecamatan->id,
            'label' => $kecamatan->kode.' - '.$kecamatan->nama,
            'search' => $kecamatan->kode.' '.$kecamatan->nama,
        ])
        ->all();

    $selectedKegiatan = old('kegiatan_id', $agenda?->kegiatan_id ?? '');
    $selectedJenis = old('jenis_kepentingan_id', $agenda?->jenis_kepentingan_id ?? '');
    $selectedKecamatan = old('kecamatan_id', $agenda?->kecamatan_id ?? '');
    $prefillUserId = $prefillUserId ?? null;
    $prefillTanggalMulai = $prefillTanggalMulai ?? null;
    $prefillTanggalSelesai = $prefillTanggalSelesai ?? null;
    $selectedPegawai = (string) old('user_id', $agenda?->user_id ?? $prefillUserId ?? '');
    $nilaiTanggalMulai = old('tanggal_mulai', $agenda?->tanggal_mulai?->format('Y-m-d') ?? $prefillTanggalMulai ?? '');
    $nilaiTanggalSelesai = old('tanggal_selesai', $agenda?->tanggal_selesai?->format('Y-m-d') ?? $prefillTanggalSelesai ?? '');
    $nipAwal = collect($pegawaiOptions ?? [])->firstWhere('value', $selectedPegawai)['nip'] ?? '';
    $pengguna = auth()->user();
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6" x-data="{
    periode: '',
    jadwal: '',
    init() {
        this.muatInfoKegiatan();
    },
    muatInfoKegiatan() {
        const pilihan = this.$refs.kegiatan?.selectedOptions[0];
        this.periode = pilihan?.dataset?.periode ?? '';
        this.jadwal = pilihan?.dataset?.jadwal ?? '';
    },
}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-form-errors />

    <section class="sikat-card relative z-30">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Pegawai</h2>
                <p class="mt-1 text-xs text-slate-500">Agenda selalu tercatat atas nama pegawai pelaksana.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="user" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="p-5 sm:p-6">
            @if ($isAdmin)
                <div
                    class="grid gap-5 md:grid-cols-2"
                    x-data="{ nip: @js($nipAwal) }"
                    x-on:selection-changed="nip = $event.detail.nip ?? ''"
                >
                    <div>
                        <x-input-label for="user_id" value="Pegawai *" />
                        <x-searchable-select
                            id="user_id"
                            name="user_id"
                            :options="$pegawaiOptions"
                            :selected="$selectedPegawai"
                            placeholder="Pilih pegawai..."
                            search-placeholder="Cari nama atau NIP..."
                            class="mt-2"
                        />
                        <p class="mt-1.5 text-[11px] text-slate-400">Pilih pegawai aktif pemilik agenda.</p>
                        <x-input-error :messages="$errors->get('user_id')" />
                    </div>

                    <div>
                        <x-input-label value="NIP Pegawai" />
                        <div class="mt-2 flex h-[46px] items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5">
                            <span class="font-mono text-sm font-semibold text-slate-700" x-text="nip || 'Belum dipilih'">Belum dipilih</span>
                        </div>
                        <p class="mt-1.5 text-[11px] text-slate-400">NIP terisi otomatis berdasarkan pegawai yang dipilih.</p>
                    </div>
                </div>
            @else
                <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:flex-row sm:items-center">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-sm font-bold text-white">
                        {{ $pengguna->initials() }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-slate-900">{{ $pengguna->name }}</p>
                        <p class="mt-0.5 font-mono text-xs text-slate-500">{{ $pengguna->nip }}</p>
                    </div>
                    <span class="sikat-badge bg-white text-slate-600 ring-1 ring-slate-200">Pemilik agenda</span>
                </div>
                <p class="mt-3 flex items-start gap-2 text-[11px] leading-5 text-slate-400">
                    <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    Agenda akan tersimpan untuk akun Anda sendiri.
                </p>
            @endif
        </div>
    </section>

    <section class="sikat-card relative z-20">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Kegiatan dan Pelaksanaan</h2>
                <p class="mt-1 text-xs text-slate-500">Pilih kegiatan aktif dan tentukan rentang tanggal pelaksanaan.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-orange-50 text-orange-600">
                <x-icon name="activity" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div class="md:col-span-2">
                <x-input-label for="kegiatan_id" value="Kegiatan *" />
                <x-select-input
                    id="kegiatan_id"
                    name="kegiatan_id"
                    class="mt-2"
                    x-ref="kegiatan"
                    x-on:change="muatInfoKegiatan()"
                    required
                >
                    <option value="">Pilih kegiatan aktif</option>
                    @foreach ($kegiatanOptions as $namaTim => $kegiatanTim)
                        <optgroup label="{{ $namaTim }}">
                            @foreach ($kegiatanTim as $kegiatan)
                                <option
                                    value="{{ $kegiatan->id }}"
                                    data-periode="{{ $kegiatan->periodeLabel() }}"
                                    data-jadwal="{{ $kegiatan->jadwal_teks ?? '' }}"
                                    @selected((string) $selectedKegiatan === (string) $kegiatan->id)
                                >
                                    {{ $kegiatan->nama }} ({{ $kegiatan->tahun }})@if (filled($kegiatan->kode)) — {{ $kegiatan->kode }}@endif
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </x-select-input>
                @if ($daftarKegiatan->isEmpty())
                    <p class="mt-1.5 text-[11px] font-medium text-amber-600">Belum ada kegiatan aktif. Tambahkan kegiatan terlebih dahulu.</p>
                @endif
                <x-input-error :messages="$errors->get('kegiatan_id')" />
            </div>

            <div class="md:col-span-2" x-cloak x-show="periode !== '' || jadwal !== ''">
                <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-3.5">
                    <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-white text-brand-600 ring-1 ring-brand-100">
                        <x-icon name="calendar" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0 text-xs leading-5 text-brand-900/80">
                        <p class="font-semibold text-brand-950" x-text="periode ? 'Periode kegiatan: ' + periode : ''"></p>
                        <p class="mt-0.5" x-show="jadwal" x-text="jadwal ? 'Jadwal: ' + jadwal : ''"></p>
                    </div>
                </div>
            </div>

            <div>
                <x-input-label for="tanggal_mulai" value="Tanggal Mulai *" />
                <x-text-input
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    type="date"
                    :value="$nilaiTanggalMulai"
                    class="mt-2"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_mulai')" />
            </div>

            <div>
                <x-input-label for="tanggal_selesai" value="Tanggal Selesai *" />
                <x-text-input
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    type="date"
                    :value="$nilaiTanggalSelesai"
                    class="mt-2"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_selesai')" />
            </div>

            <div>
                <x-input-label for="jenis_kepentingan_id" value="Jenis Kepentingan *" />
                <x-select-input id="jenis_kepentingan_id" name="jenis_kepentingan_id" class="mt-2" required>
                    <option value="">Pilih jenis kepentingan</option>
                    @foreach ($daftarJenisKepentingan as $jenis)
                        <option value="{{ $jenis->id }}" @selected((string) $selectedJenis === (string) $jenis->id)>{{ $jenis->nama }}</option>
                    @endforeach
                </x-select-input>
                @if ($daftarJenisKepentingan->isEmpty())
                    <p class="mt-1.5 text-[11px] font-medium text-amber-600">Belum ada jenis kepentingan aktif.</p>
                @endif
                <x-input-error :messages="$errors->get('jenis_kepentingan_id')" />
            </div>

            <div>
                <x-input-label for="no_surat_tugas" value="Nomor Surat Tugas" />
                <x-text-input id="no_surat_tugas" name="no_surat_tugas" type="text" :value="old('no_surat_tugas', $agenda->no_surat_tugas ?? '')" class="mt-2" maxlength="100" placeholder="Contoh: ST-123/456/BPS0601" />
                <x-input-error :messages="$errors->get('no_surat_tugas')" />
            </div>
        </div>
    </section>

    <section class="sikat-card relative z-10">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Tujuan dan Administrasi</h2>
                <p class="mt-1 text-xs text-slate-500">Pilih kecamatan untuk tujuan di Kabupaten Cirebon, atau isi tujuan lain untuk luar kabupaten.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                <x-icon name="map-pin" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
            <div>
                <x-input-label for="kecamatan_id" value="Kecamatan Tujuan" />
                <x-searchable-select
                    id="kecamatan_id"
                    name="kecamatan_id"
                    :options="$kecamatanOptions"
                    :selected="$selectedKecamatan"
                    placeholder="Pilih kecamatan..."
                    search-placeholder="Cari kode atau nama kecamatan..."
                    nullable
                    class="mt-2"
                />
                <p class="mt-1.5 text-[11px] text-slate-400">Pilih kecamatan untuk tujuan di Kabupaten Cirebon.</p>
                <x-input-error :messages="$errors->get('kecamatan_id')" />
            </div>

            <div>
                <x-input-label for="tujuan_lain" value="Tujuan Lain" />
                <x-text-input id="tujuan_lain" name="tujuan_lain" type="text" :value="old('tujuan_lain', $agenda->tujuan_lain ?? '')" class="mt-2" maxlength="150" placeholder="Contoh: Jakarta" />
                <p class="mt-1.5 text-[11px] text-slate-400">Isi apabila perjalanan dilakukan ke luar Kabupaten Cirebon.</p>
                <x-input-error :messages="$errors->get('tujuan_lain')" />
            </div>

            <div class="md:col-span-2">
                <div class="mb-1.5 flex items-center justify-between gap-3">
                    <x-input-label for="laporan" value="Laporan Kegiatan" />
                    <span class="text-[11px] text-slate-400">Maksimal 10.000 karakter</span>
                </div>
                <x-textarea-input id="laporan" name="laporan" class="mt-1" rows="5" maxlength="10000" placeholder="Laporan dapat diisi setelah kegiatan selesai.">{{ old('laporan', $agenda->laporan ?? '') }}</x-textarea-input>
                <p class="mt-1.5 flex items-center gap-1.5 text-[11px] text-slate-400">
                    <x-icon name="info" class="h-3.5 w-3.5" />
                    Laporan dapat diisi setelah kegiatan selesai.
                </p>
                <x-input-error :messages="$errors->get('laporan')" />
            </div>
        </div>
    </section>

    @if (! $isEdit)
        <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                <x-icon name="file-text" class="h-4 w-4" />
            </span>
            <div>
                <p class="text-sm font-semibold text-brand-950">Dokumentasi dapat ditambahkan setelah agenda tersimpan</p>
                <p class="mt-1 text-xs leading-5 text-brand-900/70">
                    Setelah menyimpan agenda, Anda dapat mengunggah maksimal 5 file JPG, JPEG, PNG, atau PDF melalui halaman detail.
                </p>
            </div>
        </div>
    @endif

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <a href="{{ route($isAdmin ? 'admin.agenda.index' : 'agenda.index') }}" class="sikat-btn-secondary">Batal</a>
        <button type="submit" class="sikat-btn-primary">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}
        </button>
    </div>
</form>
