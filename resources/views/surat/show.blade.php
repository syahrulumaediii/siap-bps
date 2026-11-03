<x-app-layout>
    <div class="space-y-6">
        {{-- Header & Aksi Utama --}}
        <x-page-header
            :title="$surat->perihal"
            :description="'Nomor: ' . ($surat->nomor_surat ?: 'Tanpa Nomor / Draft') . ' • Tanggal: ' . $surat->formattedTanggalSurat()"
            :eyebrow="'Persuratan & Disposisi / ' . $surat->jenisLabel()"
        >
            <x-slot name="actions">
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ $surat->jenis === 'keluar' ? route('surat.keluar') : route('surat.masuk') }}" class="sikat-btn-secondary">
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        Kembali
                    </a>

                    {{-- Unduh Lembar Disposisi Word & PDF --}}
                    <a href="{{ route('surat.lembar-disposisi', $surat) }}" class="sikat-btn-secondary text-blue-700">
                        <x-icon name="file-text" class="h-4 w-4" />
                        Disposisi (Word)
                    </a>
                    <a href="{{ route('surat.lembar-disposisi-pdf', $surat) }}" class="sikat-btn-secondary text-rose-700 bg-rose-50 border-rose-200 hover:bg-rose-100">
                        <x-icon name="download" class="h-4 w-4 text-rose-600" />
                        Disposisi (PDF)
                    </a>

                    {{-- Unduh Surat Keluar Word & PDF jika keluar --}}
                    @if ($surat->jenis === 'keluar')
                        <a href="{{ route('surat.download-word', $surat) }}" class="sikat-btn-secondary text-indigo-700">
                            <x-icon name="file-text" class="h-4 w-4" />
                            Draft Surat (Word)
                        </a>
                        <a href="{{ route('surat.download-pdf', $surat) }}" class="sikat-btn-secondary text-rose-700 bg-rose-50 border-rose-200 hover:bg-rose-100">
                            <x-icon name="download" class="h-4 w-4 text-rose-600" />
                            Draft Surat (PDF)
                        </a>
                    @endif

                    {{-- Unduh Berkas Asli jika ada --}}
                    @if ($surat->file_surat_path)
                        <a href="{{ route('surat.download-file', $surat) }}" class="sikat-btn-secondary text-emerald-700">
                            <x-icon name="arrow-down-tray" class="h-4 w-4" />
                            Berkas Asli
                        </a>
                    @endif

                    @can('update', $surat)
                        <a href="{{ route('surat.edit', $surat) }}" class="sikat-btn-secondary">
                            <x-icon name="pencil" class="h-4 w-4" />
                            Edit
                        </a>
                    @endcan

                    @can('arsip', $surat)
                        @if (! $surat->isDiarsipkan())
                            <form action="{{ route('surat.arsip.store', $surat) }}" method="POST" onsubmit="return confirm('Pindahkan surat ini ke arsip dokumen?');">
                                @csrf
                                <button type="submit" class="sikat-btn-secondary text-zinc-700">
                                    <x-icon name="archive" class="h-4 w-4" />
                                    Arsipkan
                                </button>
                            </form>
                        @endif
                    @endcan

                    @can('delete', $surat)
                        <form action="{{ route('surat.destroy', $surat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini beserta seluruh disposisi dan lampirannya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="sikat-btn-secondary text-rose-600 hover:bg-rose-50">
                                <x-icon name="trash" class="h-4 w-4" />
                                Hapus
                            </button>
                        </form>
                    @endcan
                </div>
            </x-slot>
        </x-page-header>

        {{-- Status & Sifat Badges Banner --}}
        <div class="sikat-card p-4 flex flex-wrap items-center justify-between gap-3 bg-gradient-to-r from-slate-50 to-white">
            <div class="flex items-center gap-2 flex-wrap">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $surat->sifatBadgeColor() }}">
                    Sifat: {{ $surat->sifatLabel() }}
                </span>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $surat->statusBadgeColor() }}">
                    Status: {{ $surat->statusLabel() }}
                </span>
                @if ($surat->klasifikasi)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-mono font-semibold bg-slate-100 text-slate-700">
                        Kode: {{ $surat->klasifikasi }}
                    </span>
                @endif
                @if ($surat->agenda)
                    <a href="{{ route('agenda.show', $surat->agenda_id) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                        <x-icon name="calendar" class="h-3.5 w-3.5" />
                        Agenda: {{ Str::limit($surat->agenda->nama_kegiatan, 40) }}
                    </a>
                @endif
            </div>

            <div class="text-xs text-slate-500">
                Dicatat oleh: <span class="font-semibold text-slate-800">{{ $surat->pembuat?->name ?: '-' }}</span>
                pada {{ $surat->created_at->translatedFormat('d F Y H:i') }}
            </div>
        </div>

        {{-- Grid Detail Surat & Lampiran --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom Kiri: Rincian Surat --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Metadata Surat --}}
                <div class="sikat-card p-5 space-y-4">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <x-icon name="document-text" class="h-4 w-4 text-blue-600" />
                        Informasi Utama Surat
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                        <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                            <div class="text-slate-400 font-medium">Asal / Pengirim</div>
                            <div class="font-bold text-slate-900 text-sm">{{ $surat->pengirim ?: '-' }}</div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                            <div class="text-slate-400 font-medium">Tujuan / Penerima</div>
                            <div class="font-bold text-slate-900 text-sm">{{ $surat->penerima ?: '-' }}</div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                            <div class="text-slate-400 font-medium">Tanggal Surat</div>
                            <div class="font-semibold text-slate-800">{{ $surat->formattedTanggalSurat() }}</div>
                        </div>

                        <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                            <div class="text-slate-400 font-medium">Tanggal Diterima di Kantor</div>
                            <div class="font-semibold text-slate-800">{{ $surat->formattedTanggalDiterima() }}</div>
                        </div>
                    </div>

                    @if ($surat->ringkasan)
                        <div class="pt-2">
                            <div class="text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Isi Surat:</div>
                            <div class="p-4 bg-slate-50 rounded-xl text-xs text-slate-800 whitespace-pre-line leading-relaxed border border-slate-100">
                                {{ $surat->ringkasan }}
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Tanda Tangan Digital Surat --}}
                <x-digital-signature-card :document="$surat" type="surat" />

                {{-- Section Disposisi Surat --}}
                <div class="sikat-card p-5 space-y-5" id="section-disposisi">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <x-icon name="share-2" class="h-4 w-4 text-purple-600" />
                            Disposisi & Instruksi Tindak Lanjut ({{ $surat->disposisi->count() }})
                        </h3>

                        @can('disposisi', $surat)
                            <button
                                type="button"
                                x-data=""
                                x-on:click="$dispatch('open-modal-disposisi')"
                                class="sikat-btn-primary text-xs py-1.5 px-3"
                            >
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                Buat Disposisi
                            </button>
                        @endcan
                    </div>

                    @if ($surat->disposisi->isEmpty())
                        <div class="py-8 text-center bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                            <div class="mx-auto mb-2 grid h-10 w-10 place-items-center rounded-xl bg-purple-50 text-purple-600">
                                <x-icon name="share-2" class="h-5 w-5" />
                            </div>
                            <div class="text-xs font-semibold text-slate-800">Belum ada disposisi</div>
                            <p class="text-[11px] text-slate-500 mt-0.5">Surat ini belum didisposisikan kepada pegawai pelaksana.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($surat->disposisi as $disp)
                                <div class="p-4 rounded-xl border border-slate-200 bg-white space-y-3 relative hover:shadow-sm transition">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="space-y-0.5">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="text-xs font-bold text-slate-900">Kepada: {{ $disp->penerima?->name }}</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $disp->statusBadgeColor() }}">
                                                    {{ $disp->statusLabel() }}
                                                </span>
                                                @if ($disp->isTerlambat())
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800">
                                                        Lewat Batas Waktu
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="text-[11px] text-slate-500">
                                                Dari: <span class="font-medium text-slate-700">{{ $disp->pemberi?->name }}</span>
                                                • {{ $disp->created_at->translatedFormat('d M Y, H:i') }}
                                            </div>
                                        </div>

                                        <div class="text-right text-[11px]">
                                            @if ($disp->batas_waktu)
                                                <div class="font-medium {{ $disp->isTerlambat() ? 'text-rose-600 font-bold' : 'text-slate-600' }}">
                                                    Batas: {{ $disp->formattedBatasWaktu() }}
                                                </div>
                                            @endif
                                            @if ($disp->selesai_at)
                                                <div class="text-emerald-700 font-medium">Selesai: {{ $disp->formattedSelesaiAt() }}</div>
                                            @elseif ($disp->dibaca_at)
                                                <div class="text-blue-600">Dibaca: {{ $disp->formattedDibacaAt() }}</div>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Instruksi --}}
                                    <div class="text-xs text-slate-800 p-3 bg-purple-50/40 rounded-lg border border-purple-100/60 leading-relaxed">
                                        <span class="font-semibold text-purple-900 block mb-0.5">Instruksi:</span>
                                        {{ $disp->instruksi }}
                                    </div>

                                    @if ($disp->catatan_penyelesaian)
                                        <div class="text-xs p-3 rounded-lg border {{ $disp->isDitolak() ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                                            <span class="font-semibold block mb-0.5">{{ $disp->isDitolak() ? 'Alasan Penolakan:' : 'Catatan Penyelesaian:' }}</span>
                                            {{ $disp->catatan_penyelesaian }}
                                        </div>
                                    @endif

                                    {{-- Aksi Penerima Disposisi --}}
                                    @if (auth()->id() === $disp->kepada_user_id)
                                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2 flex-wrap">
                                            <div class="text-[11px] font-semibold text-slate-600">Aksi Anda sebagai Penerima Disposisi:</div>

                                            <div class="flex items-center gap-2" x-data="{ modalAksi: false, tipeAksi: 'selesai', catatan: '' }">
                                                @if ($disp->isBaru())
                                                    <form action="{{ route('disposisi.update-status', $disp) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="dibaca">
                                                        <button type="submit" class="sikat-btn-secondary text-[11px] py-1 px-2.5 text-blue-700">
                                                            Tandai Dibaca
                                                        </button>
                                                    </form>
                                                @endif

                                                @if (in_array($disp->status, ['baru', 'dibaca'], true))
                                                    <form action="{{ route('disposisi.update-status', $disp) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="status" value="diproses">
                                                        <button type="submit" class="sikat-btn-secondary text-[11px] py-1 px-2.5 text-amber-700">
                                                            Mulai Proses
                                                        </button>
                                                    </form>
                                                @endif

                                                @if (in_array($disp->status, ['baru', 'dibaca', 'diproses'], true))
                                                    {{-- Tombol Selesaikan --}}
                                                    <button
                                                        type="button"
                                                        x-on:click="tipeAksi = 'selesai'; modalAksi = true"
                                                        class="sikat-btn-primary text-[11px] py-1 px-2.5 bg-emerald-600 hover:bg-emerald-700 border-emerald-600"
                                                    >
                                                        Selesaikan
                                                    </button>

                                                    {{-- Tombol Tolak --}}
                                                    <button
                                                        type="button"
                                                        x-on:click="tipeAksi = 'ditolak'; modalAksi = true"
                                                        class="sikat-btn-secondary text-[11px] py-1 px-2.5 text-rose-600 hover:bg-rose-50"
                                                    >
                                                        Tolak
                                                    </button>

                                                    {{-- Modal Dialog Konfirmasi Aksi --}}
                                                    <div
                                                        x-show="modalAksi"
                                                        x-cloak
                                                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
                                                    >
                                                        <div class="sikat-card w-full max-w-md p-5 space-y-4 bg-white" x-on:click.outside="modalAksi = false">
                                                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                                                <h4 class="text-sm font-bold text-slate-900" x-text="tipeAksi === 'selesai' ? 'Selesaikan Disposisi' : 'Tolak Disposisi'"></h4>
                                                                <button type="button" x-on:click="modalAksi = false" class="text-slate-400 hover:text-slate-600">&times;</button>
                                                            </div>

                                                            <form action="{{ route('disposisi.update-status', $disp) }}" method="POST" class="space-y-4">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" :value="tipeAksi">

                                                                <div>
                                                                    <label class="block text-xs font-semibold text-slate-700 mb-1" x-text="tipeAksi === 'selesai' ? 'Catatan Hasil Pekerjaan (Opsional)' : 'Alasan Penolakan (Wajib)'"></label>
                                                                    <textarea
                                                                        name="catatan"
                                                                        rows="3"
                                                                        :required="tipeAksi === 'ditolak'"
                                                                        placeholder="Tuliskan keterangan..."
                                                                        class="sikat-input w-full text-xs"
                                                                    ></textarea>
                                                                </div>

                                                                <div class="flex items-center justify-end gap-2 pt-2">
                                                                    <button type="button" x-on:click="modalAksi = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                                    <button type="submit" class="sikat-btn-primary text-xs" :class="tipeAksi === 'selesai' ? 'bg-emerald-600' : 'bg-rose-600'">
                                                                        Simpan
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Hapus Disposisi oleh pembuat jika masih baru --}}
                                    @can('delete', $disp)
                                        <div class="text-right">
                                            <form action="{{ route('disposisi.destroy', $disp) }}" method="POST" onsubmit="return confirm('Hapus disposisi ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[10px] text-slate-400 hover:text-rose-600 underline">
                                                    Hapus Disposisi
                                                </button>
                                            </form>
                                        </div>
                                    @endcan
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Kolom Kanan: Berkas Surat Utama & Lampiran --}}
            <div class="space-y-6">
                {{-- Berkas Surat Utama --}}
                <div class="sikat-card p-5 space-y-3">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                        <x-icon name="document" class="h-4 w-4 text-emerald-600" />
                        Berkas Fisik Surat Utama
                    </h3>

                    @if ($surat->file_surat_path)
                        <div class="p-3 bg-emerald-50/60 rounded-xl border border-emerald-100 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-700">
                                    <x-icon name="document-text" class="h-4 w-4" />
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-slate-900 truncate">
                                        {{ basename($surat->file_surat_path) }}
                                    </div>
                                    <div class="text-[10px] text-emerald-700">Tersimpan aman (Privat)</div>
                                </div>
                            </div>
                            <a href="{{ route('surat.download-file', $surat) }}" class="sikat-btn-secondary text-xs py-1 px-2.5 text-emerald-800">
                                Unduh
                            </a>
                        </div>
                    @else
                        <div class="p-4 text-center bg-slate-50 rounded-xl text-xs text-slate-400">
                            Berkas surat utama belum diunggah.
                        </div>
                    @endif
                </div>

                {{-- Lampiran Tambahan --}}
                <div class="sikat-card p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                            <x-icon name="paper-clip" class="h-4 w-4 text-blue-600" />
                            Lampiran Tambahan ({{ $surat->lampiran->count() }})
                        </h3>
                    </div>

                    @if ($surat->lampiran->isEmpty())
                        <div class="py-4 text-center text-xs text-slate-400">
                            Belum ada berkas lampiran tambahan.
                        </div>
                    @else
                        <div class="space-y-2">
                            @foreach ($surat->lampiran as $lamp)
                                <div class="p-2.5 rounded-lg border border-slate-200 bg-slate-50/50 flex items-center justify-between gap-2 text-xs">
                                    <div class="min-w-0 flex items-center gap-2">
                                        <x-icon name="file-text" class="h-4 w-4 text-slate-500 shrink-0" />
                                        <div class="min-w-0">
                                            <div class="font-medium text-slate-900 truncate" title="{{ $lamp->nama_file }}">
                                                {{ $lamp->nama_file }}
                                            </div>
                                            <div class="text-[10px] text-slate-400">{{ $lamp->formattedUkuran() }}</div>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('surat.lampiran.download', $lamp) }}" title="Unduh" class="text-blue-600 hover:text-blue-800 p-1">
                                            <x-icon name="arrow-down-tray" class="h-3.5 w-3.5" />
                                        </a>

                                        @can('manageLampiran', $surat)
                                            <form action="{{ route('surat.lampiran.destroy', $lamp) }}" method="POST" onsubmit="return confirm('Hapus lampiran ini?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus" class="text-rose-500 hover:text-rose-700 p-1">
                                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Form Unggah Lampiran Tambahan --}}
                    @can('manageLampiran', $surat)
                        <form action="{{ route('surat.lampiran.upload', $surat) }}" method="POST" enctype="multipart/form-data" class="pt-2 border-t border-slate-100 space-y-2">
                            @csrf
                            <label class="block text-[11px] font-semibold text-slate-700">Unggah Lampiran Tambahan</label>
                            <div class="flex items-center gap-2">
                                <input
                                    type="file"
                                    name="lampiran"
                                    required
                                    class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300"
                                >
                                <button type="submit" class="sikat-btn-secondary text-xs py-1 px-3 shrink-0">
                                    Unggah
                                </button>
                            </div>
                        </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Tambah Disposisi Baru --}}
    @can('disposisi', $surat)
        <div
            x-data="{ open: false }"
            x-on:open-modal-disposisi.window="open = true"
            x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
        >
            <div class="sikat-card w-full max-w-lg p-6 space-y-5 bg-white" x-on:click.outside="open = false">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Buat Disposisi Baru</h3>
                        <p class="text-xs text-slate-500">Teruskan surat kepada pegawai pelaksana untuk ditindaklanjuti.</p>
                    </div>
                    <button type="button" x-on:click="open = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                </div>

                <form action="{{ route('disposisi.store', $surat) }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Pilih Pegawai Penerima Disposisi <span class="text-rose-500">*</span>
                        </label>
                        <select name="kepada_user_ids[]" multiple required class="sikat-input w-full text-xs h-32" size="5">
                            @foreach ($pegawaiAktif as $peg)
                                <option value="{{ $peg->id }}">{{ $peg->name }} ({{ $peg->jabatan ?: $peg->role?->label() }})</option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-400 mt-1">Tahan tombol Ctrl (Windows) untuk memilih lebih dari satu pegawai.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Petunjuk / Instruksi Disposisi <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            name="instruksi"
                            rows="3"
                            required
                            placeholder="Contoh: Harap ditindaklanjuti segera dan buat laporan rekapitulasi data paling lambat minggu ini."
                            class="sikat-input w-full text-xs"
                        ></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Batas Waktu Penyelesaian (Opsional)
                        </label>
                        <input
                            type="date"
                            name="batas_waktu"
                            class="sikat-input w-full text-xs"
                        >
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                        <button type="button" x-on:click="open = false" class="sikat-btn-secondary text-xs">
                            Batal
                        </button>
                        <button type="submit" class="sikat-btn-primary text-xs">
                            <x-icon name="send" class="h-3.5 w-3.5" />
                            Kirim Disposisi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan
</x-app-layout>
