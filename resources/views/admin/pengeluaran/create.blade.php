@php
    $indexRoute = route('admin.agenda.pengeluaran.index', $agenda);
    $storeRoute = route('admin.agenda.pengeluaran.store', $agenda);
    $namaPegawai = $agenda->user?->name ?? '-';
    $tujuan = $agenda->tujuanLabel();
    $kegiatanNama = $agenda->kegiatan?->nama ?? '-';
    $tanggalDefault = old('tanggal_pengeluaran', $agenda->tanggal_mulai?->format('Y-m-d') ?? now()->format('Y-m-d'));
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Tambah Pengeluaran Riil (Admin)"
            description="Catat bukti pengeluaran riil kegiatan kedinasan dan unggah nota/struk pendukung."
            eyebrow="Manajemen Agenda / Pengeluaran Riil / Baru"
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
                @if ($agenda->no_surat_tugas)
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
                <label for="uraian" class="siap-label">Uraian / Keterangan Pembayaran <span class="text-rose-500">*</span></label>
                <input type="text" id="uraian" name="uraian" required
                       value="{{ old('uraian') }}"
                       placeholder="Contoh: Tiket Travel Cirebon - Bandung PP, BBM Kendaraan Dinas"
                       class="siap-input mt-1 w-full text-xs">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nominal" class="siap-label">Nominal Biaya (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" required min="1" step="1000"
                           value="{{ old('nominal') }}"
                           placeholder="0"
                           class="siap-input mt-1 w-full text-xs font-semibold">
                </div>

                <div>
                    <label for="lokasi" class="siap-label">Lokasi / Keterangan Tempat</label>
                    <input type="text" id="lokasi" name="lokasi"
                           value="{{ old('lokasi', $tujuan) }}"
                           placeholder="Nama SPBU, hotel, atau tujuan"
                           class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label for="bukti" class="siap-label">Berkas Bukti / Foto Nota / Struk Fisik</label>
                <input type="file" id="bukti" name="bukti[]" multiple accept="image/jpeg,image/png,application/pdf"
                       class="siap-input mt-1 w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                <p class="mt-1.5 text-[11px] text-slate-500">
                    Bisa memilih lebih dari 1 file. Format: JPG, PNG, atau PDF (maksimal 10MB per file).
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Pengeluaran
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

