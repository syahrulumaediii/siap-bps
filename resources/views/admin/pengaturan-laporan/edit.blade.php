<x-app-layout>
    <x-page-header
        title="Pengaturan Laporan"
        description="Atur identitas penanda tangan dan tempat penerbitan seluruh dokumen Word SiKAT."
        eyebrow="Operasional / Pengaturan Laporan"
    >
        {{-- <x-slot name="actions">
            <a href="{{ route('admin.template-laporan.index') }}" class="sikat-btn-secondary">
                <x-icon name="file-text" class="h-4 w-4" />
                Template Laporan
            </a>
        </x-slot> --}}
    </x-page-header>

    <div class="mt-6">
        <x-form-errors />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
        <section class="sikat-card overflow-hidden">
            <div class="sikat-card-header">
                <div>
                    <h2 class="sikat-section-title">Identitas Penanda Tangan</h2>
                    <p class="mt-1 text-xs text-slate-500">Data ini dicetak pada bagian tanda tangan laporan.</p>
                </div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                    <x-icon name="shield-check" class="h-[18px] w-[18px]" />
                </span>
            </div>

            <form method="POST" action="{{ route('admin.pengaturan-laporan.update') }}" class="space-y-5 p-5 sm:p-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="nama_penandatangan" value="Nama Penanda Tangan" />
                    <x-text-input
                        id="nama_penandatangan"
                        name="nama_penandatangan"
                        type="text"
                        class="mt-2"
                        :value="old('nama_penandatangan', $pengaturan->nama_penandatangan)"
                        maxlength="150"
                        required
                    />
                    <x-input-error :messages="$errors->get('nama_penandatangan')" />
                </div>

                <div>
                    <x-input-label for="jabatan_penandatangan" value="Jabatan Penanda Tangan" />
                    <x-text-input
                        id="jabatan_penandatangan"
                        name="jabatan_penandatangan"
                        type="text"
                        class="mt-2"
                        :value="old('jabatan_penandatangan', $pengaturan->jabatan_penandatangan)"
                        maxlength="150"
                        required
                    />
                    <x-input-error :messages="$errors->get('jabatan_penandatangan')" />
                </div>

                <div>
                    <x-input-label for="tempat_cetak" value="Tempat Cetak" />
                    <x-text-input
                        id="tempat_cetak"
                        name="tempat_cetak"
                        type="text"
                        class="mt-2"
                        :value="old('tempat_cetak', $pengaturan->tempat_cetak)"
                        maxlength="100"
                        placeholder="Cirebon"
                    />
                    <p class="mt-1.5 text-[11px] text-slate-400">Kosongkan untuk menggunakan tempat default Cirebon.</p>
                    <x-input-error :messages="$errors->get('tempat_cetak')" />
                </div>

                <div class="flex items-center justify-end border-t border-slate-100 pt-5">
                    <button type="submit" class="sikat-btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan Pengaturan
                    </button>
                </div>
            </form>
        </section>

        <aside class="space-y-6">
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Berlaku untuk Semua Laporan</h2>
                        <p class="mt-1 text-xs text-slate-500">Informasi penggunaan pengaturan.</p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                        <x-icon name="info" class="h-[18px] w-[18px]" />
                    </span>
                </div>
                <div class="p-5 sm:p-6">
                    <p class="text-sm leading-6 text-slate-600">
                        Pengaturan ini digunakan pada seluruh laporan Word yang dibuat dari aplikasi.
                    </p>
                    <div class="mt-5 space-y-3 border-t border-slate-100 pt-5 text-xs">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Nama</span>
                            <span class="max-w-[220px] text-right font-semibold text-slate-800">{{ $pengaturan->nama_penandatangan }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Jabatan</span>
                            <span class="max-w-[220px] text-right font-semibold text-slate-800">{{ $pengaturan->jabatan_penandatangan }}</span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Tempat cetak</span>
                            <span class="text-right font-semibold text-slate-800">{{ $pengaturan->tempat_cetak ?: 'Cirebon' }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3.5 text-xs leading-5 text-blue-800">
                <p class="font-semibold">Catatan</p>
                <p class="mt-1">Nama dan jabatan wajib diisi. Perubahan berlaku untuk laporan yang dibuat setelah pengaturan disimpan.</p>
            </div>
        </aside>
    </div>
</x-app-layout>
