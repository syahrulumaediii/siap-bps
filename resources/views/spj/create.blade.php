<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Buat Dokumen SPJ Baru"
            description="Inisialisasi dokumen pertanggungjawaban (SPJ/SPG) dan checklist kelengkapan berkas."
            eyebrow="Keuangan / SPJ / Baru"
        >
            <x-slot name="actions">
                <a href="{{ route('spj.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form action="{{ route('spj.store') }}" method="POST" class="sikat-card p-6 space-y-6">
            @csrf

            @if ($sppdTerpilih)
                <input type="hidden" name="sppd_id" value="{{ $sppdTerpilih->id }}">
                <input type="hidden" name="agenda_id" value="{{ $sppdTerpilih->agenda_id }}">

                <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-4 text-xs text-indigo-900">
                    <div class="font-bold">Terhubung dengan SPPD: {{ $sppdTerpilih->nomor_sppd ?: 'Draft' }}</div>
                    <div class="mt-1">Pelaksana: {{ $sppdTerpilih->pegawai?->name }} &bull; Tujuan: {{ $sppdTerpilih->kota_tujuan }}</div>
                    <div class="mt-0.5 text-indigo-700">Agenda: {{ $sppdTerpilih->agenda?->nama_kegiatan }}</div>
                </div>
            @else
                <div>
                    <label for="agenda_id" class="sikat-label">Agenda Kegiatan Terkait <span class="text-rose-500">*</span></label>
                    <select id="agenda_id" name="agenda_id" required class="sikat-input mt-1 w-full text-xs">
                        <option value="">-- Pilih Agenda Kegiatan --</option>
                        @foreach ($agendaOptions as $ag)
                            <option value="{{ $ag->id }}" @selected(old('agenda_id', $agendaTerpilih?->id) == $ag->id)>
                                {{ $ag->nama_kegiatan }} ({{ $ag->tanggal_mulai->format('d/m/Y') }}) - {{ $ag->user?->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="jenis_spj" class="sikat-label">Jenis SPJ <span class="text-rose-500">*</span></label>
                    <select id="jenis_spj" name="jenis_spj" required class="sikat-input mt-1 w-full text-xs">
                        @foreach ($jenisSpjOptions as $j)
                            <option value="{{ $j }}" @selected(old('jenis_spj', $sppdTerpilih ? 'SPJ Perjalanan Dinas' : '') === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nomor_spj" class="sikat-label">Nomor SPJ (Opsional)</label>
                    <input type="text" id="nomor_spj" name="nomor_spj" placeholder="Contoh: 012/SPJ/BPS/10/2026 (Bisa diisi nanti)"
                           value="{{ old('nomor_spj') }}" class="sikat-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label for="total_diajukan" class="sikat-label">Total Anggaran yang Diajukan (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" id="total_diajukan" name="total_diajukan" min="1" step="0.01" required
                       value="{{ old('total_diajukan', $nominalDefault > 0 ? $nominalDefault : '') }}"
                       placeholder="Contoh: 1500000" class="sikat-input mt-1 w-full text-xs font-bold text-indigo-700">
                <p class="mt-1 text-[11px] text-slate-500">
                    Nilai nominal total pertanggungjawaban yang dimintakan pengesahan dan pencairan dana.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('spj.index') }}" class="sikat-btn-secondary">Batal</a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan & Lanjutkan Checklist
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
