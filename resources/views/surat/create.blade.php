<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <x-page-header
            title="Pencatatan Surat Baru"
            description="Lengkapi informasi surat masuk atau surat keluar untuk pengarsipan dan alur disposisi."
            eyebrow="Persuratan & Disposisi / Buat Surat"
        >
            <x-slot name="actions">
                <a href="{{ $jenisAwal === 'keluar' ? route('surat.keluar') : route('surat.masuk') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <form action="{{ route('surat.store') }}" method="POST" enctype="multipart/form-data" class="sikat-card p-6 space-y-6">
            @csrf

            {{-- Pilihan Jenis Surat --}}
            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Jenis Surat <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="flex items-center gap-3 p-3.5 border rounded-xl cursor-pointer transition hover:bg-slate-50 border-slate-200 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/40">
                        <input type="radio" name="jenis" value="masuk" @checked(old('jenis', $jenisAwal) === 'masuk') class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <div class="text-sm font-bold text-slate-900">Surat Masuk</div>
                            <div class="text-xs text-slate-500">Surat dari instansi, pihak eksternal, atau BPS Pusat/Provinsi</div>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3.5 border rounded-xl cursor-pointer transition hover:bg-slate-50 border-slate-200 has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/40">
                        <input type="radio" name="jenis" value="keluar" @checked(old('jenis', $jenisAwal) === 'keluar') class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <div class="text-sm font-bold text-slate-900">Surat Keluar</div>
                            <div class="text-xs text-slate-500">Surat resmi yang dikeluarkan BPS Kabupaten Cirebon</div>
                        </div>
                    </label>
                </div>
                @error('jenis')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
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
                        value="{{ old('nomor_surat') }}"
                        placeholder="Contoh: B-123/3209/HM.210/2026"
                        class="sikat-input w-full text-xs"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">Kosongkan jika nomor resmi kantor belum diterbitkan.</p>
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
                        value="{{ old('tanggal_surat', now()->toDateString()) }}"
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
                        value="{{ old('tanggal_diterima', now()->toDateString()) }}"
                        class="sikat-input w-full text-xs"
                    >
                    <p class="text-[11px] text-slate-400 mt-1">Khusus untuk pencatatan surat masuk.</p>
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
                        value="{{ old('pengirim', $jenisAwal === 'keluar' ? 'BPS Kabupaten Cirebon' : '') }}"
                        placeholder="Instansi, lembaga, atau pejabat pengirim"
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
                        value="{{ old('penerima') }}"
                        placeholder="Pihak, instansi, atau pejabat penerima"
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
                        value="{{ old('perihal') }}"
                        required
                        placeholder="Ringkasan hal pokok surat (misal: Undangan Rapat Koordinasi SAKERNAS 2026)"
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
                        placeholder="Keterangan singkat mengenai isi, waktu kegiatan, tempat, atau instruksi terkait..."
                        class="sikat-input w-full text-xs"
                    >{{ old('ringkasan') }}</textarea>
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
                        <option value="biasa" @selected(old('sifat') === 'biasa')>Biasa</option>
                        <option value="penting" @selected(old('sifat') === 'penting')>Penting</option>
                        <option value="segera" @selected(old('sifat') === 'segera')>Segera</option>
                        <option value="rahasia" @selected(old('sifat') === 'rahasia')>Rahasia (Akses Terbatas)</option>
                    </select>
                    @error('sifat')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Kode Klasifikasi Arsip
                    </label>
                    <input
                        type="text"
                        name="klasifikasi"
                        value="{{ old('klasifikasi') }}"
                        placeholder="Contoh: HM.210 / PR.100"
                        class="sikat-input w-full text-xs font-mono"
                    >
                    @error('klasifikasi')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">
                        Terkait Agenda Kegiatan (Opsional)
                    </label>
                    <select name="agenda_id" class="sikat-input w-full text-xs">
                        <option value="">-- Tidak Terkait Agenda --</option>
                        @foreach ($daftarAgenda as $ag)
                            <option value="{{ $ag->id }}" @selected(old('agenda_id', $agendaTerpilih?->id) == $ag->id)>
                                {{ Str::limit($ag->nama_kegiatan, 35) }} ({{ $ag->tanggal_mulai->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                    @error('agenda_id')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <hr class="border-slate-100">

            {{-- Berkas & Lampiran --}}
            <div class="space-y-4">
                <div class="text-xs font-semibold text-slate-800 uppercase tracking-wider">Berkas & Lampiran Surat (Privat)</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="p-4 border border-dashed border-slate-300 rounded-xl bg-slate-50/50">
                        <label class="block text-xs font-bold text-slate-800 mb-1">
                            Berkas Fisik Surat Utama
                        </label>
                        <p class="text-[11px] text-slate-500 mb-3">Format PDF atau DOCX/DOC (Maks. 10 MB)</p>
                        <input
                            type="file"
                            name="file_surat"
                            accept=".pdf,.doc,.docx"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                        >
                        @error('file_surat')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="p-4 border border-dashed border-slate-300 rounded-xl bg-slate-50/50">
                        <label class="block text-xs font-bold text-slate-800 mb-1">
                            Lampiran Tambahan (Multi-File)
                        </label>
                        <p class="text-[11px] text-slate-500 mb-3">PDF, Word, atau Gambar bukti (Maks. 10 MB per file)</p>
                        <input
                            type="file"
                            name="lampiran[]"
                            multiple
                            accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300"
                        >
                        @error('lampiran.*')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ $jenisAwal === 'keluar' ? route('surat.keluar') : route('surat.masuk') }}" class="sikat-btn-secondary">
                    Batal
                </a>
                <button type="submit" class="sikat-btn-primary">
                    <x-icon name="check" class="h-4 w-4" />
                    Simpan Surat
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
