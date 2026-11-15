@php
    $indexRoute = route('admin.agenda.pengeluaran.index', $agenda);
    $updateRoute = route('admin.agenda.pengeluaran.update', [$agenda, $pengeluaran]);
    $downloadBuktiRoute = fn ($b) => route('admin.agenda.pengeluaran.bukti.download', [$agenda, $pengeluaran, $b]);
    $destroyBuktiRoute = fn ($b) => route('admin.agenda.pengeluaran.bukti.destroy', [$agenda, $pengeluaran, $b]);
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">
        <x-page-header
            title="Ubah Pengeluaran Riil (Admin)"
            description="Perbarui informasi pengeluaran riil dan kelola berkas bukti fisik."
            eyebrow="Manajemen Agenda / Pengeluaran Riil / Ubah"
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
                <label for="uraian" class="siap-label">Uraian / Keterangan Pembayaran <span class="text-rose-500">*</span></label>
                <input type="text" id="uraian" name="uraian" required
                       value="{{ old('uraian', $pengeluaran->uraian) }}"
                       class="siap-input mt-1 w-full text-xs">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="nominal" class="siap-label">Nominal Biaya (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" id="nominal" name="nominal" required min="1" step="1000"
                           value="{{ old('nominal', $pengeluaran->nominal) }}"
                           class="siap-input mt-1 w-full text-xs font-semibold">
                </div>

                <div>
                    <label for="lokasi" class="siap-label">Lokasi / Keterangan Tempat</label>
                    <input type="text" id="lokasi" name="lokasi"
                           value="{{ old('lokasi', $pengeluaran->lokasi) }}"
                           class="siap-input mt-1 w-full text-xs">
                </div>
            </div>

            <div>
                <label class="siap-label">Berkas Bukti / Nota Terunggah</label>
                @if ($pengeluaran->bukti->isEmpty())
                    <p class="mt-1 text-xs text-slate-400 italic">Belum ada berkas bukti terunggah.</p>
                @else
                    <div class="mt-2 space-y-2">
                        @foreach ($pengeluaran->bukti as $b)
                            <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50/50 p-2.5 text-xs">
                                <div class="flex items-center gap-2 min-w-0">
                                    <x-icon name="document-text" class="h-4 w-4 text-brand-600 shrink-0" />
                                    <span class="truncate font-medium text-slate-700">{{ $b->nama_file }}</span>
                                    <span class="text-[10px] text-slate-400">({{ $b->ukuranFormatted() }})</span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ $downloadBuktiRoute($b) }}" class="siap-btn-secondary text-[11px] py-1 px-2.5">
                                        <x-icon name="download" class="h-3 w-3" />
                                        Unduh
                                    </a>
                                    <button type="submit" form="form-hapus-bukti-{{ $b->id }}"
                                            class="rounded-lg p-1 text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition"
                                            title="Hapus berkas ini">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <label for="bukti" class="siap-label">Tambah Berkas Bukti Baru</label>
                <input type="file" id="bukti" name="bukti[]" multiple accept="image/jpeg,image/png,application/pdf"
                       class="siap-input mt-1 w-full text-xs file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                <p class="mt-1.5 text-[11px] text-slate-500">
                    Pilih file baru bila ingin menambahkan nota bukti tambahan.
                </p>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ $indexRoute }}" class="siap-btn-secondary">Batal</a>
                <button type="submit" class="siap-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>

        {{-- Hidden forms untuk hapus bukti individual --}}
        @foreach ($pengeluaran->bukti as $b)
            <form id="form-hapus-bukti-{{ $b->id }}" action="{{ $destroyBuktiRoute($b) }}" method="POST"
                  onsubmit="return confirm('Hapus berkas bukti ini?');" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
</x-app-layout>

