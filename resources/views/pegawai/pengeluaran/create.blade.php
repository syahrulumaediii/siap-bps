@php
    $agenda = $agenda ?? $sppd?->agenda;
    $indexRoute = $agenda ? route('agenda.pengeluaran.index', $agenda) : route('sppd.pengeluaran.index', $sppd);
    $storeRoute = $agenda ? route('agenda.pengeluaran.store', $agenda) : route('sppd.pengeluaran.store', $sppd);
    $namaPegawai = $agenda?->user?->name ?? ($sppd?->pegawai?->name ?? '-');
    $tujuan = $agenda?->tujuanLabel() ?? ($sppd?->kota_tujuan ?? '-');
    $kegiatanNama = $agenda?->kegiatan?->nama ?? ($sppd?->maksud_perjalanan ?? '-');
    $tanggalDefault = old('tanggal_pengeluaran', $agenda?->tanggal_mulai?->format('Y-m-d') ?? ($sppd?->tanggal_berangkat?->format('Y-m-d') ?? now()->format('Y-m-d')));
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Tambah Pengeluaran Riil"
            description="Catat bukti pengeluaran riil kegiatan kedinasan dan unggah nota/struk pendukung."
            eyebrow="Kegiatan / Pengeluaran Riil / Baru"
        >
            <x-slot name="actions">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form action="{{ $storeRoute }}" method="POST" enctype="multipart/form-data" class="siap-card p-6 space-y-6">
            @csrf

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 text-xs text-slate-600">
                <div class="font-semibold text-slate-800">Kegiatan: {{ $kegiatanNama }} &bull; {{ $namaPegawai }}</div>
                <div class="mt-1">Tujuan: {{ $tujuan }}</div>
                @if ($agenda?->no_surat_tugas)
                    <div class="mt-0.5 text-slate-500 font-mono">Surat Tugas: {{ $agenda->no_surat_tugas }}</div>
                @endif
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tanggal_pengeluaran" class="siap-label">Tanggal Pengeluaran <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required
                           value="{{ $tanggalDefault }}"
                           class="siap-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="jenis_pengeluaran" class="siap-label">Jenis Pengeluaran <span class="text-rose-500">*</span></label>
                    <select id="jenis_pengeluaran" name="jenis_pengeluaran" required class="siap-input mt-1 w-full text-xs">
                        <option value="">-- Pilih Jenis Pengeluaran --</option>
                        @foreach ($jenisPengeluaranOptions as $opt)
                            <option value="{{ $opt }}" @selected(old('jenis_pengeluaran') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="uraian" class="siap-label">Uraian / Keterangan Pengeluaran <span class="text-rose-500">*</span></label>
                <textarea id="uraian" name="uraian" rows="3" required placeholder="Contoh: Tiket bus/travel Cirebon - Bandung PP, Biaya penginapan hotel 1 malam, Uang harian..." class="siap-input mt-1 w-full text-xs">{{ old('uraian') }}</textarea>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nominal" class="siap-label">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required placeholder="Contoh: 350000"
                           value="{{ old('nominal') }}" class="siap-input mt-1 w-full text-xs font-semibold">
                </div>

                <div>
                    <label for="lokasi" class="siap-label">Lokasi / Tempat Pembayaran (Opsional)</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Hotel Grand Cirebon, Terminal Harjamukti"
                           value="{{ old('lokasi') }}" class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label for="bukti" class="siap-label">Unggah Bukti Fisik / Nota / Kuitansi</label>
                <input type="file" id="bukti" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                       class="siap-input mt-1 w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-[11px] text-slate-500">
                    Format: JPG, JPEG, PNG, atau PDF. Maksimal 5 MB per berkas. Berkas disimpan pada penyimpanan privat terenkripsi.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Pengeluaran
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
