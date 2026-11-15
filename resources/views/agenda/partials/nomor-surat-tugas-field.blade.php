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
        async muat() {
            this.loading = true;
            this.error = '';
            try {
                const params = new URLSearchParams({ per_page: '25' });
                if (this.q.trim() !== '') {
                    params.set('search', this.q.trim());
                }
                const res = await fetch(@js(route('api.arsip-surat-tugas')) + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                });
                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Gagal memuat data dari Arsip Surat.');
                this.items = Array.isArray(json.data) ? json.data : [];
                this.loaded = true;
            } catch (e) {
                this.error = e.message || 'Gagal terhubung ke Arsip Surat.';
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
    }"
    x-on:click.outside="open = false"
    class="relative"
>
    <x-input-label for="no_surat_tugas" value="Nomor Surat Tugas" />
    <div class="mt-2 flex gap-2">
        <input id="no_surat_tugas" name="no_surat_tugas" type="text" x-model="nomor" x-on:focus="fokus($el)" x-on:keydown="tekan($event)" x-on:blur="rapikan()" maxlength="100" autocomplete="off" placeholder="Klik untuk isi B-…/32090/KP.…/{{ now()->year }}, atau pilih dari Arsip" class="block w-full rounded-xl border-slate-200 font-mono text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500" />
        <button type="button" class="siap-btn-secondary shrink-0" x-on:click="toggle()">Pilih dari Arsip</button>
    </div>
    <p class="mt-1.5 text-[11px] text-slate-400">Ketik manual atau klik <strong>Pilih dari Arsip</strong> untuk mengambil nomor surat tugas dari aplikasi Arsip Surat.</p>

    <div x-cloak x-show="open" x-transition.opacity class="absolute left-0 right-0 z-30 mt-2 rounded-xl border border-slate-200 bg-white p-3 shadow-xl">
        <div class="flex items-center gap-2">
            <input type="text" x-model="q" x-on:input.debounce.350ms="muat()" placeholder="Cari nomor, perihal, tujuan, atau nama/NIP peserta..." class="block w-full rounded-lg border-slate-200 text-sm" />
            <button type="button" class="shrink-0 text-xs font-semibold text-brand-600 hover:underline" x-on:click="muat()">Muat ulang</button>
        </div>
        <p x-show="loading" class="mt-2 text-xs text-slate-500">Memuat dari Arsip Surat...</p>
        <p x-show="error" x-text="error" class="mt-2 text-xs font-medium text-red-600"></p>
        <ul class="mt-2 max-h-64 divide-y divide-slate-100 overflow-y-auto">
            <template x-for="(i, idx) in items" x-bind:key="i.id ?? (i.nomor + '-' + idx)">
                <li>
                    <button type="button" class="w-full rounded-lg px-2 py-2 text-left hover:bg-slate-50" x-on:click="pilih(i.nomor)">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-semibold text-slate-800" x-text="i.nomor"></span>
                            <span x-show="i.divisi_label" x-text="i.divisi_label" class="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-600"></span>
                        </div>
                        <span class="block text-[11px] text-slate-500" x-text="[i.teks_tanggal || i.tanggal, i.nama].filter(Boolean).join(' · ')"></span>
                        <span class="block truncate text-[11px] text-slate-400" x-text="[i.perihal || i.uraian, i.tujuan].filter(Boolean).join(' — ')"></span>
                    </button>
                </li>
            </template>
        </ul>
        <p x-show="loaded && !loading && !error && items.length === 0" class="mt-2 text-xs text-slate-500">Tidak ada surat tugas yang cocok.</p>
    </div>

    <x-input-error :messages="$errors->get('no_surat_tugas')" />
</div>

