<x-app-layout>
    @php
        $backRoute = $agenda
            ? route('agenda.pengeluaran.index', $agenda)
            : route('sppd.pengeluaran.index', $sppd);
        $updateRoute = $agenda
            ? route('agenda.kuitansi.update', [$agenda, $kuitansi])
            : route('sppd.kuitansi.update', [$sppd, $kuitansi]);
        $eyebrow = $agenda
            ? 'Agenda / Pengeluaran / Ubah Kuitansi'
            : 'SPPD / Kuitansi / Ubah';
    @endphp

    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Ubah Kuitansi Pembayaran"
            description="Perbarui informasi data kuitansi pembayaran pertanggungjawaban kegiatan."
            :eyebrow="$eyebrow"
        >
            <x-slot name="actions">
                <a href="{{ $backRoute }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form action="{{ $updateRoute }}" method="POST" class="siap-card p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nomor_kuitansi" class="siap-label">Nomor Kuitansi</label>
                    <input type="text" id="nomor_kuitansi" name="nomor_kuitansi"
                           value="{{ old('nomor_kuitansi', $kuitansi->nomor_kuitansi) }}" class="siap-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="tanggal" class="siap-label">Tanggal Kuitansi <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" required
                           value="{{ old('tanggal', $kuitansi->tanggal->format('Y-m-d')) }}"
                           class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="penerima" class="siap-label">Nama Penerima Uang <span class="text-rose-500">*</span></label>
                    <input type="text" id="penerima" name="penerima" required
                           value="{{ old('penerima', $kuitansi->penerima) }}" class="siap-input mt-1 w-full text-xs font-medium">
                </div>

                <div>
                    <label for="nominal" class="siap-label">Nominal Pembayaran (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required
                           value="{{ old('nominal', $kuitansi->nominal) }}" class="siap-input mt-1 w-full text-xs font-bold text-indigo-700">
                </div>
            </div>

            <div>
                <label for="terbilang" class="siap-label">Kalimat Terbilang</label>
                <input type="text" id="terbilang" name="terbilang"
                       value="{{ old('terbilang', $kuitansi->terbilang) }}" class="siap-input mt-1 w-full text-xs">
            </div>

            <div>
                <label for="keterangan" class="siap-label">Untuk Pembayaran (Keterangan) <span class="text-rose-500">*</span></label>
                <textarea id="keterangan" name="keterangan" rows="3" required class="siap-input mt-1 w-full text-xs">{{ old('keterangan', $kuitansi->keterangan) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ $backRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
