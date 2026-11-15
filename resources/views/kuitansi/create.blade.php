<x-app-layout>
    @php
        $backRoute = $agenda
            ? route('agenda.pengeluaran.index', $agenda)
            : route('sppd.pengeluaran.index', $sppd);
        $storeRoute = $agenda
            ? route('agenda.kuitansi.store', $agenda)
            : route('sppd.kuitansi.store', $sppd);
        $eyebrow = $agenda
            ? 'Agenda / Pengeluaran / Kuitansi Baru'
            : 'SPPD / Kuitansi / Baru';
    @endphp

    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Buat Kuitansi Pembayaran"
            description="Buat bukti kuitansi pembayaran resmi pertanggungjawaban kegiatan BPS Kabupaten Cirebon."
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

        <form action="{{ $storeRoute }}" method="POST" class="siap-card p-6 space-y-6">
            @csrf

            @if ($agenda)
                <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-4 text-xs text-indigo-900">
                    <div class="font-bold">Kegiatan: {{ $agenda->kegiatan?->nama ?? 'Kegiatan' }}</div>
                    <div class="mt-1">Pelaksana: {{ $agenda->user?->name }} (NIP: {{ $agenda->user?->nip }})</div>
                    <div class="mt-0.5 text-indigo-700">Tujuan: {{ $agenda->tujuanLabel() }} &bull; Tanggal: {{ $agenda->rentangTanggal() }} &bull; Total Pengeluaran Riil: {{ $agenda->totalPengeluaranRiilFormatted() }}</div>
                </div>
            @else
                <div class="rounded-xl border border-indigo-200 bg-indigo-50/70 p-4 text-xs text-indigo-900">
                    <div class="font-bold">Referensi SPPD: {{ $sppd->nomor_sppd ?: 'Draft' }}</div>
                    <div class="mt-1">Pelaksana: {{ $sppd->pegawai?->name }} (NIP: {{ $sppd->pegawai?->nip }})</div>
                    <div class="mt-0.5 text-indigo-700">Tujuan: {{ $sppd->kota_tujuan }} &bull; Estimasi Pagu Biaya: {{ $sppd->totalBiayaFormatted() }}</div>
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nomor_kuitansi" class="siap-label">Nomor Kuitansi (Opsional)</label>
                    <input type="text" id="nomor_kuitansi" name="nomor_kuitansi"
                           placeholder="Contoh: 001/KUIT/10/2026 (Kosongkan jika otomatis/nanti)"
                           value="{{ old('nomor_kuitansi') }}" class="siap-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="tanggal" class="siap-label">Tanggal Kuitansi <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" required
                           value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                           class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="penerima" class="siap-label">Nama Penerima Uang <span class="text-rose-500">*</span></label>
                    <input type="text" id="penerima" name="penerima" required
                           value="{{ old('penerima', $penerimaDefault) }}" class="siap-input mt-1 w-full text-xs font-medium">
                </div>

                <div>
                    <label for="nominal" class="siap-label">Nominal Pembayaran (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required
                           value="{{ old('nominal', $nominalDefault) }}" class="siap-input mt-1 w-full text-xs font-bold text-indigo-700">
                </div>
            </div>

            <div>
                <label for="terbilang" class="siap-label">Kalimat Terbilang (Opsional - Terisi Otomatis jika kosong)</label>
                <input type="text" id="terbilang" name="terbilang"
                       placeholder="Biarkan kosong untuk otomatis dihitung dari nominal Rupiah"
                       value="{{ old('terbilang') }}" class="siap-input mt-1 w-full text-xs">
            </div>

            <div>
                <label for="keterangan" class="siap-label">Untuk Pembayaran (Keterangan) <span class="text-rose-500">*</span></label>
                <textarea id="keterangan" name="keterangan" rows="3" required class="siap-input mt-1 w-full text-xs">{{ old('keterangan', $keteranganDefault) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ $backRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary bg-indigo-600 hover:bg-indigo-700">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Kuitansi
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
