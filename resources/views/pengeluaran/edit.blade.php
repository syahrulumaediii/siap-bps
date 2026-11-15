@php
    $agenda = $agenda ?? $sppd?->agenda;
    $indexRoute = $agenda ? route('agenda.pengeluaran.index', $agenda) : route('sppd.pengeluaran.index', $sppd);
    $updateRoute = $agenda ? route('agenda.pengeluaran.update', [$agenda, $pengeluaran]) : route('sppd.pengeluaran.update', [$sppd, $pengeluaran]);
    $downloadBuktiRoute = fn ($b) => $agenda ? route('agenda.pengeluaran.bukti.download', [$agenda, $pengeluaran, $b]) : route('sppd.pengeluaran.bukti.download', [$sppd, $pengeluaran, $b]);
    $destroyBuktiRoute = fn ($b) => $agenda ? route('agenda.pengeluaran.bukti.destroy', [$agenda, $pengeluaran, $b]) : route('sppd.pengeluaran.bukti.destroy', [$sppd, $pengeluaran, $b]);
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Ubah Pengeluaran Riil"
            description="Perbarui informasi pengeluaran riil dan kelola berkas bukti fisik."
            eyebrow="Kegiatan / Pengeluaran Riil / Ubah"
        >
            <x-slot name="actions">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        @if ($pengeluaran->status_verifikasi === 'revisi')
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs text-amber-900">
                <div class="font-bold">Perlu Perbaikan / Revisi</div>
                <div class="mt-1 leading-5">Catatan Verifikator: {{ $pengeluaran->catatan_verifikator ?: 'Silakan perbaiki data/lampirkan bukti pendukung yang sesuai.' }}</div>
            </div>
        @endif

        <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data" class="siap-card p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="tanggal_pengeluaran" class="siap-label">Tanggal Pengeluaran <span class="text-rose-500">*</span></label>
                    <input type="date" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required
                           value="{{ old('tanggal_pengeluaran', $pengeluaran->tanggal_pengeluaran->format('Y-m-d')) }}"
                           class="siap-input mt-1 w-full text-xs">
                </div>

                <div>
                    <label for="jenis_pengeluaran" class="siap-label">Jenis Pengeluaran <span class="text-rose-500">*</span></label>
                    <select id="jenis_pengeluaran" name="jenis_pengeluaran" required class="siap-input mt-1 w-full text-xs">
                        @foreach ($jenisPengeluaranOptions as $opt)
                            <option value="{{ $opt }}" @selected(old('jenis_pengeluaran', $pengeluaran->jenis_pengeluaran) === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="uraian" class="siap-label">Uraian / Keterangan Pengeluaran <span class="text-rose-500">*</span></label>
                <textarea id="uraian" name="uraian" rows="3" required class="siap-input mt-1 w-full text-xs">{{ old('uraian', $pengeluaran->uraian) }}</textarea>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nominal" class="siap-label">Nominal (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" step="0.01" required
                           value="{{ old('nominal', $pengeluaran->nominal) }}" class="siap-input mt-1 w-full text-xs font-semibold">
                </div>

                <div>
                    <label for="lokasi" class="siap-label">Lokasi / Tempat Pembayaran (Opsional)</label>
                    <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $pengeluaran->lokasi) }}" class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            {{-- Daftar Bukti Eksisting --}}
            @if ($pengeluaran->bukti->isNotEmpty())
                <div>
                    <span class="siap-label block">Berkas Bukti Fisik Saat Ini</span>
                    <div class="mt-2 divide-y divide-slate-100 rounded-xl border border-slate-200 bg-slate-50 p-3">
                        @foreach ($pengeluaran->bukti as $b)
                            <div class="flex items-center justify-between py-2 text-xs">
                                <div class="flex items-center gap-2">
                                    <x-icon name="{{ $b->isPdf() ? 'document' : 'photograph' }}" class="h-4 w-4 text-indigo-600" />
                                    <span class="font-medium text-slate-800">{{ $b->nama_file }}</span>
                                    <span class="text-slate-400">({{ $b->ukuranFormatted() }})</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="{{ $downloadBuktiRoute($b) }}" class="text-indigo-600 hover:underline">
                                        Unduh
                                    </a>
                                    <form action="{{ $destroyBuktiRoute($b) }}" method="POST" onsubmit="return confirm('Hapus berkas bukti ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="bukti" class="siap-label">Tambah Berkas Bukti Baru (Opsional)</label>
                <input type="file" id="bukti" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                       class="siap-input mt-1 w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-slate-200">
                <p class="mt-1 text-[11px] text-slate-500">Format: JPG, JPEG, PNG, atau PDF. Maksimal 5 MB per berkas.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
