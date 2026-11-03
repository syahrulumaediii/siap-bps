@php
    $cuti = $cuti ?? null;
    $isEdit = $cuti !== null;
    $action = $isEdit ? route('admin.cuti.update', $cuti) : route('admin.cuti.store');
    $selectedPegawai = (string) old('user_id', $cuti?->user_id ?? '');
    $nipAwal = collect($pegawaiOptions)->firstWhere('value', $selectedPegawai)['nip'] ?? '';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <x-form-errors />

    <section class="sikat-card relative z-20">
        <div class="sikat-card-header">
            <div>
                <h2 class="sikat-section-title">Data Cuti Pegawai</h2>
                <p class="mt-1 text-xs text-slate-500">Catat cuti pegawai dengan rentang tanggal yang tidak bertabrakan dengan agenda.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="calendar-off" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div
            class="grid gap-5 p-5 sm:p-6 md:grid-cols-2"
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
                <x-input-error :messages="$errors->get('user_id')" />
            </div>

            <div>
                <x-input-label value="NIP Pegawai" />
                <div class="mt-2 flex h-[46px] items-center rounded-xl border border-slate-200 bg-slate-50 px-3.5">
                    <span class="font-mono text-sm font-semibold text-slate-700" x-text="nip || 'Belum dipilih'">Belum dipilih</span>
                </div>
                <p class="mt-1.5 text-[11px] text-slate-400">NIP terisi otomatis berdasarkan pegawai yang dipilih.</p>
            </div>

            <div>
                <x-input-label for="jenis_cuti" value="Jenis Cuti *" />
                <x-select-input id="jenis_cuti" name="jenis_cuti" class="mt-2" required>
                    <option value="">Pilih jenis cuti</option>
                    @foreach ($daftarJenisCuti as $jenis)
                        <option value="{{ $jenis }}" @selected(old('jenis_cuti', $cuti?->jenis_cuti ?? '') === $jenis)>{{ $jenis }}</option>
                    @endforeach
                </x-select-input>
                <x-input-error :messages="$errors->get('jenis_cuti')" />
            </div>

            <div class="hidden md:block"></div>

            <div>
                <x-input-label for="tanggal_mulai" value="Tanggal Mulai *" />
                <x-text-input
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    type="date"
                    :value="old('tanggal_mulai', $cuti?->tanggal_mulai?->format('Y-m-d') ?? '')"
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
                    :value="old('tanggal_selesai', $cuti?->tanggal_selesai?->format('Y-m-d') ?? '')"
                    class="mt-2"
                    required
                />
                <x-input-error :messages="$errors->get('tanggal_selesai')" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="keterangan" value="Keterangan" />
                <x-textarea-input id="keterangan" name="keterangan" class="mt-2" rows="3" maxlength="1000" placeholder="Alasan atau catatan tambahan cuti (opsional).">{{ old('keterangan', $cuti?->keterangan ?? '') }}</x-textarea-input>
                <x-input-error :messages="$errors->get('keterangan')" />
            </div>
        </div>
    </section>

    <div class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-amber-900">
        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-amber-600 shadow-sm ring-1 ring-amber-100">
            <x-icon name="alert-triangle" class="h-4 w-4" />
        </span>
        <div>
            <p class="text-sm font-semibold">Pemeriksaan bentrok otomatis</p>
            <p class="mt-1 text-xs leading-5 text-amber-800/80">
                Cuti tidak dapat disimpan apabila beririsan dengan agenda pegawai atau data cuti lain pada tanggal yang sama. Periksa kembali tanggal sebelum menyimpan.
            </p>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.cuti.index') }}" class="sikat-btn-secondary">Batal</a>
        <button type="submit" class="sikat-btn-primary">
            <x-icon name="check" class="h-4 w-4" />
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Cuti' }}
        </button>
    </div>
</form>
