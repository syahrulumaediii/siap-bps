<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <x-page-header
            title="Ubah Data Surat"
            description="Perbarui informasi surat keluar atau surat masuk."
            eyebrow="Persuratan & Disposisi / Edit Surat"
        >
            <x-slot name="actions">
                <a href="{{ route('surat.show', $surat) }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <form action="{{ route('surat.update', $surat) }}" method="POST" enctype="multipart/form-data" class="sikat-card p-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Jenis Surat --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Jenis Surat</label>
                <div class="flex items-center gap-4">
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="jenis" value="masuk" @checked(old('jenis', $surat->jenis) === 'masuk') class="text-blue-600">
                        <span class="text-sm font-semibold text-slate-800">Surat Masuk</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="jenis" value="keluar" @checked(old('jenis', $surat->jenis) === 'keluar') class="text-indigo-600">
                        <span class="text-sm font-semibold text-slate-800">Surat Keluar</span>
                    </label>
                </div>
            </div>

            <hr class="border-slate-100">

            {{-- Nomor & Tanggal --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Nomor Surat
                    </label>
                    <input
                        type="text"
                        name="nomor_surat"
                        value="{{ old('nomor_surat', $surat->nomor_surat) }}"
                        class="sikat-input w-full text-xs"
                    >
                    @error('nomor_surat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Tanggal Surat <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal_surat"
                        value="{{ old('tanggal_surat', $surat->tanggal_surat?->format('Y-m-d')) }}"
                        required
                        class="sikat-input w-full text-xs"
                    >
                    @error('tanggal_surat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Tanggal Diterima
                    </label>
                    <input
                        type="date"
                        name="tanggal_diterima"
                        value="{{ old('tanggal_diterima', $surat->tanggal_diterima?->format('Y-m-d')) }}"
                        class="sikat-input w-full text-xs"
                    >
                    @error('tanggal_diterima')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Pengirim & Penerima --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Pengirim / Asal Surat
                    </label>
                    <input
                        type="text"
                        name="pengirim"
                        value="{{ old('pengirim', $surat->pengirim) }}"
                        class="sikat-input w-full text-xs"
                    >
                    @error('pengirim')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Penerima / Tujuan Surat
                    </label>
                    <input
                        type="text"
                        name="penerima"
                        value="{{ old('penerima', $surat->penerima) }}"
                        class="sikat-input w-full text-xs"
                    >
                    @error('penerima')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Perihal & Ringkasan --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Perihal / Judul Surat <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="perihal"
                        value="{{ old('perihal', $surat->perihal) }}"
                        required
                        class="sikat-input w-full text-xs font-medium"
                    >
                    @error('perihal')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Ringkasan Isi Surat / Catatan
                    </label>
                    <textarea
                        name="ringkasan"
                        rows="3"
                        class="sikat-input w-full text-xs"
                    >{{ old('ringkasan', $surat->ringkasan) }}</textarea>
                    @error('ringkasan')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Sifat, Klasifikasi, Agenda --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Sifat Surat <span class="text-rose-500">*</span>
                    </label>
                    <select name="sifat" required class="sikat-input w-full text-xs">
                        <option value="biasa" @selected(old('sifat', $surat->sifat) === 'biasa')>Biasa</option>
                        <option value="penting" @selected(old('sifat', $surat->sifat) === 'penting')>Penting</option>
                        <option value="segera" @selected(old('sifat', $surat->sifat) === 'segera')>Segera</option>
                        <option value="rahasia" @selected(old('sifat', $surat->sifat) === 'rahasia')>Rahasia (Akses Terbatas)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Kode Klasifikasi Arsip
                    </label>
                    <input
                        type="text"
                        name="klasifikasi"
                        value="{{ old('klasifikasi', $surat->klasifikasi) }}"
                        class="sikat-input w-full text-xs font-mono"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Terkait Agenda Kegiatan
                    </label>
                    <select name="agenda_id" class="sikat-input w-full text-xs">
                        <option value="">-- Tidak Terkait Agenda --</option>
                        @foreach ($daftarAgenda as $ag)
                            <option value="{{ $ag->id }}" @selected(old('agenda_id', $surat->agenda_id) == $ag->id)>
                                {{ Str::limit($ag->nama_kegiatan, 35) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <hr class="border-slate-100">

            {{-- File Surat Utama --}}
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1">Ganti Berkas Surat Utama (Opsional)</label>
                @if ($surat->file_surat_path)
                    <div class="mb-2 text-xs text-emerald-700 flex items-center gap-1.5">
                        <x-icon name="check-circle" class="h-4 w-4" />
                        <span>Berkas saat ini tersimpan di server. Unggah file baru untuk menggantinya.</span>
                    </div>
                @endif
                <input
                    type="file"
                    name="file_surat"
                    accept=".pdf,.doc,.docx"
                    class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                >
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('surat.show', $surat) }}" class="sikat-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
