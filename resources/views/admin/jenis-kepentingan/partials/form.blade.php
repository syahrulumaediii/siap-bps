@php
    $isEdit = $jenisKepentingan !== null;
    $action = $isEdit ? route('admin.jenis-kepentingan.update', $jenisKepentingan) : route('admin.jenis-kepentingan.store');
    $statusAktif = old('is_active', $jenisKepentingan?->is_active ?? true);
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
                <h2 class="sikat-section-title">Informasi Jenis Kepentingan</h2>
                <p class="mt-1 text-xs text-slate-500">Nama harus unik agar rekap agenda tetap konsisten.</p>
            </div>
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                <x-icon name="tag" class="h-[18px] w-[18px]" />
            </span>
        </div>

        <div class="space-y-5 p-5 sm:p-6">
            <div>
                <x-input-label for="nama" value="Nama Jenis Kepentingan *" />
                <x-text-input id="nama" name="nama" type="text" :value="old('nama', $jenisKepentingan->nama ?? '')" class="mt-2" maxlength="100" placeholder="Contoh: Dalam Kota" required autofocus />
                <p class="mt-1.5 text-[11px] text-slate-400">Maksimal 100 karakter dan harus unik.</p>
                <x-input-error :messages="$errors->get('nama')" />
            </div>

            <div>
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
                        <span class="block text-sm font-semibold text-slate-800">Aktifkan jenis kepentingan</span>
                        <span class="mt-0.5 block text-xs leading-5 text-slate-500">Hanya data aktif yang akan tampil pada dropdown agenda di tahap berikutnya.</span>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('is_active')" />
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <a href="{{ route('admin.jenis-kepentingan.index') }}" class="sikat-btn-secondary">Batal</a>
            <button type="submit" class="sikat-btn-primary">
                <x-icon name="check" class="h-4 w-4" />
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jenis' }}
            </button>
        </div>
    </section>
</form>
