<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Tambah Pengeluaran Riil"
            description="Catat pengeluaran riil perjalanan dinas dan unggah bukti nota/kuitansi pendukung."
            eyebrow="SPPD / Pengeluaran Riil / Baru"
        >
            <x-slot name="actions">
                <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form action="{{ route('sppd.pengeluaran.store', $sppd) }}" method="POST" enctype="multipart/form-data" class="sikat-card p-6 space-y-6">
            @csrf

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4 text-xs text-slate-600">
                <div class="font-semibold text-slate-800">SPPD: {{ $sppd->nomor_sppd ?: 'Draft' }} &bull; {{ $sppd->pegawai?->name }}</div>
                <div class="mt-1">Tujuan: {{ $sppd->kota_tujuan }} ({{ $sppd->maksud_perjalanan }})</div>
                <div class="mt-0.5 text-slate-500">Estimasi Pagu Biaya: {{ $sppd->totalBiayaFormatted() }}</div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tanggal_pengeluaran" class="sikat-label">Tanggal Pengeluaran <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required
                           value="{{ old('tanggal_pengeluaran', $sppd->tanggal_berangkat?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                           class="sikat-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="jenis_pengeluaran" class="sikat-label">Jenis Pengeluaran <span class="text-rose-500">*</span></label>
                    <select id="jenis_pengeluaran" name="jenis_pengeluaran" required class="sikat-input mt-1 w-full text-xs">
                        <option value="">-- Pilih Jenis Pengeluaran --</option>
                        @foreach ($jenisPengeluaranOptions as $opt)
                            <option value="{{ $opt }}" @selected(old('jenis_pengeluaran') === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="uraian" class="sikat-label">Uraian / Keterangan Pengeluaran <span class="text-rose-500">*</span></label>
                <textarea id="uraian" name="uraian" rows="3" required placeholder="Contoh: Tiket bus/travel Cirebon - Bandung PP, Biaya penginapan hotel 1 malam..." class="sikat-input mt-1 w-full text-xs">{{ old('uraian') }}</textarea>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nominal" class="sikat-label">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required placeholder="Contoh: 350000"
                           value="{{ old('nominal') }}" class="sikat-input mt-1 w-full text-xs font-semibold">
                </div>

                <div>
                    <label for="lokasi" class="sikat-label">Lokasi / Tempat Pembayaran (Opsional)</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Contoh: Hotel Grand Cirebon, Terminal Harjamukti"
                           value="{{ old('lokasi') }}" class="sikat-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label for="bukti" class="sikat-label">Unggah Bukti Fisik / Nota / Kuitansi</label>
                <input type="file" id="bukti" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                       class="sikat-input mt-1 w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-[11px] text-slate-500">
                    Format: JPG, JPEG, PNG, atau PDF. Maksimal 5 MB per berkas. Berkas disimpan pada penyimpanan privat terenkripsi.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-secondary">Batal</a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Pengeluaran
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
