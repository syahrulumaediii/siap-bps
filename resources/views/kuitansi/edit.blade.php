<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Ubah Kuitansi Pembayaran SPPD"
            description="Perbarui informasi data kuitansi pembayaran perjalanan dinas."
            eyebrow="SPPD / Kuitansi / Ubah"
        >
            <x-slot name="actions">
                <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form action="{{ route('sppd.kuitansi.update', [$sppd, $kuitansi]) }}" method="POST" class="sikat-card p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nomor_kuitansi" class="sikat-label">Nomor Kuitansi</label>
                    <input type="text" id="nomor_kuitansi" name="nomor_kuitansi"
                           value="{{ old('nomor_kuitansi', $kuitansi->nomor_kuitansi) }}" class="sikat-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="tanggal" class="sikat-label">Tanggal Kuitansi <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" required
                           value="{{ old('tanggal', $kuitansi->tanggal->format('Y-m-d')) }}"
                           class="sikat-input mt-1 w-full text-xs">
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="penerima" class="sikat-label">Nama Penerima Uang <span class="text-rose-500">*</span></label>
                    <input type="text" id="penerima" name="penerima" required
                           value="{{ old('penerima', $kuitansi->penerima) }}" class="sikat-input mt-1 w-full text-xs font-medium">
                </div>

                <div>
                    <label for="nominal" class="sikat-label">Nominal Pembayaran (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required
                           value="{{ old('nominal', $kuitansi->nominal) }}" class="sikat-input mt-1 w-full text-xs font-bold text-indigo-700">
                </div>
            </div>

            <div>
                <label for="terbilang" class="sikat-label">Kalimat Terbilang</label>
                <input type="text" id="terbilang" name="terbilang"
                       value="{{ old('terbilang', $kuitansi->terbilang) }}" class="sikat-input mt-1 w-full text-xs">
            </div>

            <div>
                <label for="keterangan" class="sikat-label">Untuk Pembayaran (Keterangan) <span class="text-rose-500">*</span></label>
                <textarea id="keterangan" name="keterangan" rows="3" required class="sikat-input mt-1 w-full text-xs">{{ old('keterangan', $kuitansi->keterangan) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('sppd.pengeluaran.index', $sppd) }}" class="sikat-btn-secondary">Batal</a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
