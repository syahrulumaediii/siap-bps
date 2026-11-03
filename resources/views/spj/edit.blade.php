<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Ubah Dokumen SPJ"
            description="Perbarui informasi dasar dokumen pertanggungjawaban SPJ."
            eyebrow="Keuangan / SPJ / Ubah"
        >
            <x-slot name="actions">
                <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        @if ($spj->status === 'perlu_revisi')
            <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 text-xs text-amber-900">
                <div class="font-bold">Perlu Perbaikan / Revisi</div>
                <div class="mt-1 leading-5">Catatan Pemeriksa: {{ $spj->histories()->where('status', 'perlu_revisi')->latest('id')->value('catatan') }}</div>
            </div>
        @endif

        <form action="{{ route('spj.update', $spj) }}" method="POST" class="sikat-card p-6 space-y-6">
            @csrf
            @method('PUT')

            <input type="hidden" name="agenda_id" value="{{ $spj->agenda_id }}">
            <input type="hidden" name="sppd_id" value="{{ $spj->sppd_id }}">

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-xs text-slate-700">
                <div class="font-bold text-slate-900">Agenda: {{ $spj->agenda->nama_kegiatan }}</div>
                @if ($spj->sppd)
                    <div class="mt-0.5 text-slate-600">SPPD: {{ $spj->sppd->nomor_sppd ?: 'Draft' }} &bull; Tujuan: {{ $spj->sppd->kota_tujuan }}</div>
                @endif
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="jenis_spj" class="sikat-label">Jenis SPJ <span class="text-rose-500">*</span></label>
                    <select id="jenis_spj" name="jenis_spj" required class="sikat-input mt-1 w-full text-xs">
                        @foreach ($jenisSpjOptions as $j)
                            <option value="{{ $j }}" @selected(old('jenis_spj', $spj->jenis_spj) === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nomor_spj" class="sikat-label">Nomor SPJ</label>
                    <input type="text" id="nomor_spj" name="nomor_spj"
                           value="{{ old('nomor_spj', $spj->nomor_spj) }}" class="sikat-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label for="total_diajukan" class="sikat-label">Total Anggaran yang Diajukan (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" id="total_diajukan" name="total_diajukan" min="1" step="0.01" required
                       value="{{ old('total_diajukan', $spj->total_diajukan) }}" class="sikat-input mt-1 w-full text-xs font-bold text-indigo-700">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('spj.show', $spj) }}" class="sikat-btn-secondary">Batal</a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
