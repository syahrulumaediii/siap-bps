@php
    $agenda = $agenda ?? null;
    $isEdit = $agenda !== null;
    $isAdmin = $isAdmin ?? false;
    $action = $isEdit
        ? route($isAdmin ? 'admin.agenda.update' : 'agenda.update', $agenda)
        : route($isAdmin ? 'admin.agenda.store' : 'agenda.store');

    $kegiatanSelectOptions = $daftarKegiatan
        ->map(function ($kegiatan): array {
            $timNama = $kegiatan->tim?->nama ?? 'Tanpa Tim';
            $label = $kegiatan->nama . ' (' . $kegiatan->tahun . ')' . (filled($kegiatan->kode) ? ' — ' . $kegiatan->kode : '');
            $search = $kegiatan->nama . ' ' . $kegiatan->tahun . ' ' . ($kegiatan->kode ?? '') . ' ' . $timNama;

            return [
                'value' => (string) $kegiatan->id,
                'label' => $label,
                'search' => $search,
                'group' => $timNama,
                'badge' => $kegiatan->kode ? (string) $kegiatan->kode : '',
                'sublabel' => $kegiatan->jadwal_teks ? 'Jadwal: ' . $kegiatan->jadwal_teks : '',
                'periode' => (string) $kegiatan->periodeLabel(),
                'jadwal' => (string) ($kegiatan->jadwal_teks ?? ''),
            ];
        })
        ->values()
        ->all();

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
    $daftarCuti = $daftarCuti ?? [];
    $daftarAgendaEksisting = $daftarAgendaEksisting ?? [];
    $currentAgendaId = $agenda?->id;
@endphp

<form
    method="POST"
    action="{{ $action }}"
    class="space-y-6"
    x-data="agendaFormState({
        isAdmin: @js($isAdmin),
        userId: @js($isAdmin ? $selectedPegawai : (string) ($agenda?->user_id ?? $pengguna?->id ?? '')),
        nip: @js($nipAwal),
        kegiatanId: @js((string) $selectedKegiatan),
        kegiatanOptions: @js($kegiatanSelectOptions),
        daftarCuti: @js($daftarCuti),
        daftarAgendaEksisting: @js($daftarAgendaEksisting),
        currentAgendaId: @js($currentAgendaId),
        today: @js(now()->toDateString()),
        tanggalMulai: @js($nilaiTanggalMulai),
        tanggalSelesai: @js($nilaiTanggalSelesai),
    })"
    x-on:pegawai-changed="ubahPegawai($event.detail)"
    x-on:kegiatan-changed="ubahKegiatan($event.detail)"
>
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
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <x-input-label for="user_id" value="Pegawai *" />
                        <x-searchable-select
                            id="user_id"
                            name="user_id"
                            event-name="pegawai-changed"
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
                <x-searchable-select
                    id="kegiatan_id"
                    name="kegiatan_id"
                    event-name="kegiatan-changed"
                    :options="$kegiatanSelectOptions"
                    :selected="$selectedKegiatan"
                    placeholder="Pilih kegiatan aktif..."
                    search-placeholder="Ketik untuk mencari nama kegiatan, kode, atau tim..."
                    class="mt-2"
                />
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

            {{-- Tanggal Mulai --}}
            <div>
                <x-input-label for="tanggal_mulai" value="Tanggal Mulai *" />
                <x-text-input
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    type="date"
                    :value="$nilaiTanggalMulai"
                    x-model="tanggalMulai"
                    x-on:change="tanganiUbahTanggal('mulai', $event.target.value)"
                    class="mt-2"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_mulai')" />
            </div>


            {{-- Tanggal Selesai --}}
            <div>
                <x-input-label for="tanggal_selesai" value="Tanggal Selesai *" />
                <x-text-input
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    type="date"
                    :value="$nilaiTanggalSelesai"
                    x-model="tanggalSelesai"
                    x-on:change="tanganiUbahTanggal('selesai', $event.target.value)"
                    class="mt-2"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_selesai')" />
            </div>

            {{-- Alert 1: Warning Tanggal Lampau (Backdate / Susulan) --}}
            <div x-cloak x-show="isTanggalLampau && !konflikCuti" class="rounded-2xl border border-amber-300 bg-amber-50/90 p-4 shadow-sm md:col-span-2">
                <div class="flex items-start gap-3">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-800">
                        <x-icon name="alert-triangle" class="h-4 w-4" />
                    </span>
                    <div class="text-xs leading-relaxed text-amber-950">
                        <div class="flex items-center gap-2">
                            <p class="font-bold text-amber-950">Pemberitahuan: Agenda Tanggal Lampau (Backdate)</p>
                            <span class="rounded-md bg-amber-200/90 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-amber-900">Diizinkan</span>
                        </div>
                        <p class="mt-1">
                            Tanggal mulai yang Anda pilih (<span class="font-semibold" x-text="formatTanggalIndo(tanggalMulai)"></span>) berada sebelum hari ini (<span x-text="formatTanggalIndo(today)"></span>). Sistem memperbolehkan Anda menyisipkan kegiatan susulan ini. Pastikan tanggal pelaksanaan sudah sesuai.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Alert 2: Error Bentrok Jadwal Cuti --}}
            <div x-cloak x-show="konflikCuti" class="rounded-2xl border border-rose-300 bg-rose-50 p-4 shadow-sm md:col-span-2">
                <div class="flex items-start gap-3">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-rose-100 text-rose-700">
                        <x-icon name="close" class="h-4 w-4" />
                    </span>
                    <div class="text-xs leading-relaxed text-rose-950">
                        <div class="flex items-center gap-2">
                            <p class="font-bold text-rose-950">Tanggal Tidak Dapat Digunakan (Jadwal Cuti Pegawai)</p>
                            <span class="rounded-md bg-rose-200 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-rose-900">Diblokir</span>
                        </div>
                        <p class="mt-1">
                            Rentang tanggal pelaksanaan bertabrakan dengan jadwal cuti pegawai:
                            <span class="font-semibold" x-text="(konflikCuti?.jenis_cuti || 'Cuti') + ' (' + (konflikCuti?.mulai_label || '') + (konflikCuti?.mulai !== konflikCuti?.selesai ? ' s.d. ' + konflikCuti?.selesai_label : '') + ')'"></span>.
                            Silakan sesuaikan tanggal pelaksanaan agar tidak mencakup masa cuti.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Alert 3: Error Bentrok Jadwal Kegiatan/Agenda Lain --}}
            <div x-cloak x-show="konflikAgenda && !konflikCuti" class="rounded-2xl border border-rose-300 bg-rose-50 p-4 shadow-sm md:col-span-2">
                <div class="flex items-start gap-3">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-xl bg-rose-100 text-rose-700">
                        <x-icon name="close" class="h-4 w-4" />
                    </span>
                    <div class="text-xs leading-relaxed text-rose-950">
                        <div class="flex items-center gap-2">
                            <p class="font-bold text-rose-950">Tanggal Tidak Dapat Digunakan (Kegiatan Sedang Berjalan)</p>
                            <span class="rounded-md bg-rose-200 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-rose-900">Bentrok</span>
                        </div>
                        <p class="mt-1">
                            Rentang tanggal ini bertabrakan dengan kegiatan <span x-text="isAdmin ? 'pegawai' : 'Anda'"></span> yang sudah terjadwal:
                            <span class="font-bold text-slate-900" x-text="konflikAgenda?.kegiatan_nama"></span>
                            (<span x-text="konflikAgenda?.rentang_label"></span>).
                            <span x-text="isAdmin ? 'Satu pegawai tidak diperbolehkan memiliki lebih dari satu kegiatan dalam waktu yang sama.' : 'Anda tidak diperbolehkan memiliki lebih dari satu kegiatan dalam waktu yang sama.'"></span>
                        </p>
                    </div>
                </div>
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

            <div
                x-data="{
                    nomor: @js(old('no_surat_tugas', $agenda->no_surat_tugas ?? '')),
                    tpl: 'B-/32090/KP./' + @js((string) now()->year),
                    posisi() {
                        const a = this.nomor.indexOf('/32090/KP.');
                        return { a: a, b: a + '/32090/KP.'.length };
                    },
                    fokus(el) {
                        if (this.nomor === '') {
                            this.nomor = this.tpl;
                            this.$nextTick(() => el.setSelectionRange(2, 2));
                        }
                    },
                    tekan(e) {
                        if (e.key !== '/' || this.posisi().a < 0) return;
                        const el = e.target;
                        const c = el.selectionStart;
                        const p = this.posisi();
                        let tujuan = null;
                        if (c <= p.a) tujuan = p.b;
                        else if (c >= p.b) {
                            const j = this.nomor.indexOf('/', p.b);
                            if (j >= 0) tujuan = j + 1;
                        }
                        if (tujuan !== null) {
                            e.preventDefault();
                            el.setSelectionRange(tujuan, tujuan);
                        }
                    },
                    rapikan() {
                        if (/^B-\/32090\/KP\.\/\d{4}$/.test(this.nomor)) this.nomor = '';
                    },
                    open: false,
                    loading: false,
                    error: '',
                    q: '',
                    items: [],
                    loaded: false,
                    async muat(refresh = false) {
                        this.loading = true;
                        this.error = '';
                        try {
                            const res = await fetch(@js(route('api.surat-tugas-sheet')) + (refresh ? '?refresh=1' : ''), { headers: { 'Accept': 'application/json' } });
                            const json = await res.json();
                            if (!res.ok) throw new Error(json.message || 'Gagal memuat.');
                            this.items = json.data;
                            this.loaded = true;
                        } catch (e) {
                            this.error = e.message;
                        } finally {
                            this.loading = false;
                        }
                    },
                    toggle() {
                        this.open = !this.open;
                        if (this.open && !this.loaded) this.muat();
                    },
                    pilih(n) {
                        this.nomor = n;
                        this.open = false;
                    },
                    get hasil() {
                        const k = this.q.toLowerCase();
                        return this.items.filter(i => !k || (i.nomor + ' ' + i.nama + ' ' + i.uraian).toLowerCase().includes(k));
                    },
                }"
                x-on:click.outside="open = false"
                class="relative"
            >
                <x-input-label for="no_surat_tugas" value="Nomor Surat Tugas" />
                <div class="mt-2 flex gap-2">
                    <input id="no_surat_tugas" name="no_surat_tugas" type="text" x-model="nomor" x-on:focus="fokus($el)" x-on:keydown="tekan($event)" x-on:blur="rapikan()" maxlength="100" autocomplete="off" placeholder="Klik untuk isi B-…/32090/KP.…/2026, atau pilih dari sheet" class="block w-full rounded-xl border-slate-200 font-mono text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" />
                    <button type="button" class="sikat-btn-secondary shrink-0" x-on:click="toggle()">Pilih dari Sheet</button>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">Ketik angka urut, tekan <kbd>/</kbd> untuk pindah ke kode klasifikasi, lalu isi kodenya.</p>

                <div x-cloak x-show="open" x-transition.opacity class="absolute left-0 right-0 z-30 mt-2 rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="q" placeholder="Cari nomor, nama, atau uraian..." class="block w-full rounded-lg border-slate-200 text-sm" />
                        <button type="button" class="text-xs font-semibold text-brand-600 hover:underline" x-on:click="muat(true)">Muat ulang</button>
                    </div>
                    <p x-show="loading" class="mt-2 text-xs text-slate-500">Memuat dari Google Sheet...</p>
                    <p x-show="error" x-text="error" class="mt-2 text-xs font-medium text-red-600"></p>
                    <ul class="mt-2 max-h-64 divide-y divide-slate-100 overflow-y-auto">
                        <template x-for="i in hasil" x-bind:key="i.nomor + i.nama">
                            <li>
                                <button type="button" class="w-full px-2 py-2 text-left hover:bg-slate-50" x-on:click="pilih(i.nomor)">
                                    <span class="block font-mono text-xs font-semibold text-slate-800" x-text="i.nomor"></span>
                                    <span class="block text-[11px] text-slate-500" x-text="[i.tanggal, i.nama].filter(Boolean).join(' · ')"></span>
                                    <span class="block truncate text-[11px] text-slate-400" x-text="i.uraian"></span>
                                </button>
                            </li>
                        </template>
                    </ul>
                    <p x-show="loaded && !loading && hasil.length === 0" class="mt-2 text-xs text-slate-500">Tidak ada nomor yang cocok.</p>
                </div>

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
        <button
            type="submit"
            class="sikat-btn-primary"
            :disabled="Boolean(konflikCuti) || Boolean(konflikAgenda)"
            :class="konflikCuti || konflikAgenda ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''"
        >
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda' }}
        </button>
    </div>

    {{-- Modal Peringatan Tanggal Lampau (Backdate) --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="showLampauModal"
            x-transition.opacity
            class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/60 p-4 backdrop-blur-sm sm:items-center"
            x-on:keydown.escape.window="batalTanggalLampau()"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="showLampauModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click.outside="batalTanggalLampau()"
                class="w-full max-w-md rounded-3xl border border-amber-200 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-7"
            >
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600 ring-1 ring-amber-200/80">
                        <x-icon name="alert-triangle" class="h-6 w-6" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-slate-950">Peringatan Tanggal Lampau</h2>
                            <span class="rounded-md bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase text-amber-800">Backdate</span>
                        </div>
                        <p class="mt-2 text-xs leading-5 text-slate-600">
                            Tanggal yang Anda pilih (<span class="font-bold text-slate-950" x-text="formatTanggalIndo(pendingValue)"></span>) berada sebelum hari ini (<span class="font-semibold text-slate-800" x-text="formatTanggalIndo(today)"></span>).
                        </p>
                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Menyisipkan kegiatan susulan diperbolehkan untuk pencatatan agenda. Apakah Anda ingin tetap melanjutkan?
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button
                        type="button"
                        class="sikat-btn-secondary"
                        x-on:click="batalTanggalLampau()"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        class="sikat-btn bg-amber-500 text-white shadow-sm shadow-amber-500/20 hover:bg-amber-600 focus-visible:ring-amber-500/20"
                        x-on:click="lanjutTanggalLampau()"
                    >
                        <x-icon name="check" class="h-4 w-4" />
                        Lanjut
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Modal Peringatan Bentrok Jadwal Cuti --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="showCutiModal"
            x-transition.opacity
            class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/60 p-4 backdrop-blur-sm sm:items-center"
            x-on:keydown.escape.window="tutupModalCuti()"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="showCutiModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click.outside="tutupModalCuti()"
                class="w-full max-w-md rounded-3xl border border-rose-200 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-7"
            >
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-200/80">
                        <x-icon name="close" class="h-6 w-6" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-slate-950">Tanggal Tidak Dapat Digunakan</h2>
                            <span class="rounded-md bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold uppercase text-rose-800">Cuti</span>
                        </div>
                        <p class="mt-2 text-xs leading-5 text-slate-600">
                            Tanggal <span class="font-bold text-slate-950" x-text="formatTanggalIndo(tanggalBermasalah)"></span> tidak dapat dipilih karena <span x-text="isAdmin ? 'pegawai sedang dalam masa cuti:' : 'Anda sedang dalam masa cuti:'"></span>
                        </p>
                        <div class="mt-3 rounded-2xl border border-rose-100 bg-rose-50/60 p-3.5 text-xs">
                            <div class="flex justify-between py-0.5">
                                <span class="text-slate-500">Jenis Cuti:</span>
                                <span class="font-bold text-rose-950" x-text="cutiTerpilih?.jenis_cuti"></span>
                            </div>
                            <div class="flex justify-between py-0.5">
                                <span class="text-slate-500">Periode:</span>
                                <span class="font-semibold text-slate-800" x-text="(cutiTerpilih?.mulai_label || '') + (cutiTerpilih?.mulai !== cutiTerpilih?.selesai ? ' s.d. ' + cutiTerpilih?.selesai_label : '')"></span>
                            </div>
                            <template x-if="cutiTerpilih?.keterangan">
                                <div class="mt-1.5 border-t border-rose-100/80 pt-1.5 text-slate-600">
                                    <span class="text-[11px] text-slate-400">Keterangan:</span>
                                    <p class="italic text-slate-700" x-text="cutiTerpilih?.keterangan"></p>
                                </div>
                            </template>
                        </div>
                        <p class="mt-3 text-xs leading-5 text-slate-500">
                            Silakan pilih tanggal lain di luar masa cuti pegawai.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        class="sikat-btn w-full bg-slate-900 text-white shadow-sm hover:bg-slate-800 sm:w-auto"
                        x-on:click="tutupModalCuti()"
                    >
                        Paham, Pilih Tanggal Lain
                    </button>
                </div>
            </div>
        </div>
    </template>

    {{-- Modal Peringatan Bentrok Kegiatan yang Sedang Berjalan / Aktif --}}
    <template x-teleport="body">
        <div
            x-cloak
            x-show="showAgendaBentrokModal"
            x-transition.opacity
            class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/60 p-4 backdrop-blur-sm sm:items-center"
            x-on:keydown.escape.window="tutupModalAgendaBentrok()"
            role="dialog"
            aria-modal="true"
        >
            <div
                x-show="showAgendaBentrokModal"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click.outside="tutupModalAgendaBentrok()"
                class="w-full max-w-lg rounded-3xl border border-rose-200 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-7"
            >
                <div class="flex items-start gap-4">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-rose-50 text-rose-600 ring-1 ring-rose-200/80">
                        <x-icon name="alert-triangle" class="h-6 w-6" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-bold text-slate-950">Tanggal Tidak Dapat Dipilih</h2>
                            <span class="rounded-md bg-rose-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-rose-800">Kegiatan Bentrok</span>
                        </div>
                        <p class="mt-1.5 text-xs leading-5 text-slate-600">
                            Tanggal <span class="font-bold text-slate-950" x-text="formatTanggalIndo(tanggalBermasalah)"></span> tidak dapat digunakan karena <span x-text="isAdmin ? 'pegawai sudah memiliki kegiatan aktif yang sedang berjalan:' : 'Anda sudah memiliki kegiatan aktif yang sedang berjalan:'"></span>
                        </p>

                        {{-- Kartu Detail Spesifik Kegiatan yang Sedang Berjalan --}}
                        <div class="mt-3.5 space-y-2 rounded-2xl border border-slate-200/80 bg-slate-50/80 p-4 text-xs">
                            <div class="flex items-start justify-between gap-2 border-b border-slate-200/60 pb-2">
                                <span class="shrink-0 text-slate-500">Nama Kegiatan</span>
                                <span class="text-right font-bold text-slate-950" x-text="agendaBentrokTerpilih?.kegiatan_nama"></span>
                            </div>

                            <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2">
                                <span class="shrink-0 text-slate-500">Tim Pelaksana</span>
                                <span class="text-right font-semibold text-slate-800" x-text="agendaBentrokTerpilih?.tim_nama || '—'"></span>
                            </div>

                            <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2">
                                <span class="shrink-0 text-slate-500">Periode Kegiatan</span>
                                <span class="text-right font-semibold text-brand-700" x-text="agendaBentrokTerpilih?.rentang_label"></span>
                            </div>

                            <div class="flex items-start justify-between gap-2 border-b border-slate-200/60 pb-2">
                                <span class="shrink-0 text-slate-500">Lokasi / Tujuan</span>
                                <span class="text-right font-medium text-slate-700" x-text="agendaBentrokTerpilih?.lokasi"></span>
                            </div>

                            <template x-if="agendaBentrokTerpilih?.no_surat_tugas">
                                <div class="flex items-center justify-between gap-2 border-b border-slate-200/60 pb-2">
                                    <span class="shrink-0 text-slate-500">No. Surat Tugas</span>
                                    <span class="font-mono text-right font-medium text-slate-700" x-text="agendaBentrokTerpilih?.no_surat_tugas"></span>
                                </div>
                            </template>

                            <template x-if="agendaBentrokTerpilih?.keterangan">
                                <div class="pt-0.5">
                                    <span class="text-[11px] text-slate-400">Keterangan:</span>
                                    <p class="mt-0.5 italic text-slate-600" x-text="agendaBentrokTerpilih?.keterangan"></p>
                                </div>
                            </template>
                        </div>

                        <div class="mt-3 flex items-start gap-2 rounded-xl bg-amber-50/70 p-2.5 text-[11px] text-amber-900 border border-amber-200/60">
                            <x-icon name="info" class="h-4 w-4 shrink-0 text-amber-600 mt-0.5" />
                            <p x-text="isAdmin ? 'Satu pegawai tidak diperbolehkan memiliki lebih dari satu kegiatan dalam waktu yang sama. Silakan pilih tanggal pelaksanaan yang lain.' : 'Anda tidak diperbolehkan memiliki lebih dari satu kegiatan dalam waktu yang sama. Silakan pilih tanggal pelaksanaan yang lain.'"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button
                        type="button"
                        class="sikat-btn w-full bg-slate-900 text-white shadow-sm hover:bg-slate-800 sm:w-auto"
                        x-on:click="tutupModalAgendaBentrok()"
                    >
                        Paham, Pilih Tanggal Lain
                    </button>
                </div>
            </div>
        </div>
    </template>
</form>

<script>
    function agendaFormState(config) {
        return {
            isAdmin: config.isAdmin,
            userId: String(config.userId || ''),
            nip: config.nip || '',
            daftarCuti: config.daftarCuti || [],
            daftarAgendaEksisting: config.daftarAgendaEksisting || [],
            currentAgendaId: config.currentAgendaId || null,
            today: config.today,
            kegiatanId: config.kegiatanId || '',
            kegiatanOptions: config.kegiatanOptions || [],
            tanggalMulai: config.tanggalMulai || '',
            tanggalSelesai: config.tanggalSelesai || '',
            confirmedMulai: config.tanggalMulai || '',
            confirmedSelesai: config.tanggalSelesai || '',
            periode: '',
            jadwal: '',
            showLampauModal: false,
            showCutiModal: false,
            showAgendaBentrokModal: false,
            pendingField: null,
            pendingValue: null,
            tanggalBermasalah: '',
            cutiTerpilih: null,
            agendaBentrokTerpilih: null,
            namaBulan: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],

            init() {
                this.muatInfoKegiatanAwal();
            },

            muatInfoKegiatanAwal() {
                const kId = String(this.kegiatanId || '');
                if (kId && this.kegiatanOptions) {
                    const k = this.kegiatanOptions.find(opt => String(opt.value) === kId);
                    if (k) {
                        this.periode = k.periode || '';
                        this.jadwal = k.jadwal || '';
                    }
                }
            },

            ubahKegiatan(detail) {
                if (detail && detail.value !== undefined) {
                    this.kegiatanId = String(detail.value || '');
                    this.periode = detail.periode || '';
                    this.jadwal = detail.jadwal || '';
                }
            },

            ubahPegawai(detail) {
                if (detail && detail.value !== undefined) {
                    this.userId = String(detail.value || '');
                    this.nip = detail.nip || '';
                    this.validasiTanggal();
                }
            },

            get cutiPegawai() {
                if (!this.userId) return [];
                return this.daftarCuti.filter(c => String(c.user_id) === String(this.userId));
            },

            isTanggalCuti(dateStr) {
                if (!dateStr || !this.userId) return null;
                return this.cutiPegawai.find(c => dateStr >= c.mulai && dateStr <= c.selesai) || null;
            },

            cekRentangCuti(mulai, selesai) {
                if (!this.userId || !mulai) return null;
                const end = selesai || mulai;
                return this.cutiPegawai.find(c => mulai <= c.selesai && end >= c.mulai) || null;
            },

            get konflikCuti() {
                if (!this.userId || !this.tanggalMulai) return null;
                return this.cekRentangCuti(this.tanggalMulai, this.tanggalSelesai);
            },

            get agendaPegawai() {
                if (!this.userId) return [];
                return this.daftarAgendaEksisting.filter(a => {
                    if (this.currentAgendaId && Number(a.id) === Number(this.currentAgendaId)) {
                        return false;
                    }
                    return String(a.user_id) === String(this.userId);
                });
            },

            isTanggalBentrokAgenda(dateStr) {
                if (!dateStr || !this.userId) return null;
                return this.agendaPegawai.find(a => dateStr >= a.mulai && dateStr <= a.selesai) || null;
            },

            cekRentangBentrokAgenda(mulai, selesai) {
                if (!this.userId || !mulai) return null;
                const end = selesai || mulai;
                return this.agendaPegawai.find(a => mulai <= a.selesai && end >= a.mulai) || null;
            },

            get konflikAgenda() {
                if (!this.userId || !this.tanggalMulai) return null;
                return this.cekRentangBentrokAgenda(this.tanggalMulai, this.tanggalSelesai);
            },

            get isTanggalLampau() {
                if (!this.tanggalMulai) return false;
                return this.tanggalMulai < this.today;
            },

            formatTanggalIndo(dateStr) {
                if (!dateStr) return '';
                const parts = dateStr.split('-');
                if (parts.length !== 3) return dateStr;
                const d = parseInt(parts[2], 10);
                const m = parseInt(parts[1], 10) - 1;
                const y = parts[0];
                return `${d} ${this.namaBulan[m]} ${y}`;
            },

            tanganiUbahTanggal(jenis, val) {
                if (!val) {
                    if (jenis === 'mulai') {
                        this.tanggalMulai = '';
                        this.confirmedMulai = '';
                    } else {
                        this.tanggalSelesai = '';
                        this.confirmedSelesai = '';
                    }
                    return;
                }

                // 1. Cek Cuti Pegawai
                const cuti = this.isTanggalCuti(val);
                if (cuti) {
                    this.cutiTerpilih = cuti;
                    this.tanggalBermasalah = val;
                    this.showCutiModal = true;
                    this.revertInput(jenis);
                    return;
                }

                if (jenis === 'selesai' && this.tanggalMulai) {
                    const cutiRentang = this.cekRentangCuti(this.tanggalMulai, val);
                    if (cutiRentang) {
                        this.cutiTerpilih = cutiRentang;
                        this.tanggalBermasalah = val;
                        this.showCutiModal = true;
                        this.revertInput(jenis);
                        return;
                    }
                }

                // 2. Cek Kegiatan Aktif / Agenda Sedang Berjalan (Bentrok)
                const agendaBentrok = this.isTanggalBentrokAgenda(val);
                if (agendaBentrok) {
                    this.agendaBentrokTerpilih = agendaBentrok;
                    this.tanggalBermasalah = val;
                    this.showAgendaBentrokModal = true;
                    this.revertInput(jenis);
                    return;
                }

                if (jenis === 'selesai' && this.tanggalMulai) {
                    const bentrokRentang = this.cekRentangBentrokAgenda(this.tanggalMulai, val);
                    if (bentrokRentang) {
                        this.agendaBentrokTerpilih = bentrokRentang;
                        this.tanggalBermasalah = val;
                        this.showAgendaBentrokModal = true;
                        this.revertInput(jenis);
                        return;
                    }
                }

                // 3. Cek Tanggal Lampau (< today)
                if (val < this.today) {
                    this.pendingField = jenis;
                    this.pendingValue = val;
                    this.showLampauModal = true;
                    return;
                }

                // 4. Normal / valid
                this.terapkanTanggal(jenis, val);
            },

            revertInput(jenis) {
                this.$nextTick(() => {
                    if (jenis === 'mulai') {
                        this.tanggalMulai = this.confirmedMulai;
                        const el = document.getElementById('tanggal_mulai');
                        if (el) el.value = this.confirmedMulai;
                    } else {
                        this.tanggalSelesai = this.confirmedSelesai;
                        const el = document.getElementById('tanggal_selesai');
                        if (el) el.value = this.confirmedSelesai;
                    }
                });
            },

            lanjutTanggalLampau() {
                this.showLampauModal = false;
                if (this.pendingField && this.pendingValue) {
                    this.terapkanTanggal(this.pendingField, this.pendingValue);
                }
                this.pendingField = null;
                this.pendingValue = null;
            },

            batalTanggalLampau() {
                this.showLampauModal = false;
                if (this.pendingField) {
                    this.revertInput(this.pendingField);
                }
                this.pendingField = null;
                this.pendingValue = null;
            },

            tutupModalCuti() {
                this.showCutiModal = false;
                this.cutiTerpilih = null;
                this.tanggalBermasalah = '';
            },

            tutupModalAgendaBentrok() {
                this.showAgendaBentrokModal = false;
                this.agendaBentrokTerpilih = null;
                this.tanggalBermasalah = '';
            },

            terapkanTanggal(jenis, val) {
                if (jenis === 'mulai') {
                    this.tanggalMulai = val;
                    this.confirmedMulai = val;
                    if (!this.tanggalSelesai || this.tanggalSelesai < val) {
                        if (!this.isTanggalCuti(val) && !this.isTanggalBentrokAgenda(val)) {
                            this.tanggalSelesai = val;
                            this.confirmedSelesai = val;
                        }
                    }
                } else {
                    if (this.tanggalMulai && val < this.tanggalMulai) {
                        this.tanggalMulai = val;
                        this.confirmedMulai = val;
                    }
                    this.tanggalSelesai = val;
                    this.confirmedSelesai = val;
                }
            },

            validasiTanggal() {
                // Validasi Cuti
                if (this.tanggalMulai && this.isTanggalCuti(this.tanggalMulai)) {
                    this.cutiTerpilih = this.isTanggalCuti(this.tanggalMulai);
                    this.tanggalBermasalah = this.tanggalMulai;
                    this.showCutiModal = true;
                    this.tanggalMulai = '';
                    this.confirmedMulai = '';
                    const el = document.getElementById('tanggal_mulai');
                    if (el) el.value = '';
                }
                // Validasi Agenda Bentrok
                else if (this.tanggalMulai && this.isTanggalBentrokAgenda(this.tanggalMulai)) {
                    this.agendaBentrokTerpilih = this.isTanggalBentrokAgenda(this.tanggalMulai);
                    this.tanggalBermasalah = this.tanggalMulai;
                    this.showAgendaBentrokModal = true;
                    this.tanggalMulai = '';
                    this.confirmedMulai = '';
                    const el = document.getElementById('tanggal_mulai');
                    if (el) el.value = '';
                }

                if (this.tanggalSelesai && (this.isTanggalCuti(this.tanggalSelesai) || this.isTanggalBentrokAgenda(this.tanggalSelesai))) {
                    this.tanggalSelesai = '';
                    this.confirmedSelesai = '';
                    const el = document.getElementById('tanggal_selesai');
                    if (el) el.value = '';
                }
            }
        };
    }
</script>
