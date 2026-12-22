@php
    $isAdmin = $isAdmin ?? false;
    $jumlahDokumentasi = $agenda->dokumentasi->count();
    $sisaSlot = max(0, 5 - $jumlahDokumentasi);
    $storeRoute = route(
        $isAdmin ? 'admin.agenda.dokumentasi.store' : 'agenda.dokumentasi.store',
        $agenda
    );
    $errorDokumentasi = collect($errors->getBag('default')->keys())
        ->filter(fn (string $key): bool => str_starts_with($key, 'dokumentasi'));
@endphp

<section class="siap-card overflow-hidden">
    <div class="siap-card-header">
        <div>
            <h2 class="siap-section-title">Dokumentasi Agenda</h2>
            <p class="mt-1 text-xs text-slate-500">Maksimal 5 file. Format JPG, JPEG, PNG, atau PDF dengan ukuran maksimal 2 MB per file.</p>
        </div>
        <span class="siap-badge bg-slate-100 text-slate-600">{{ $jumlahDokumentasi }}/5 file</span>
    </div>

    @if ($errorDokumentasi->isNotEmpty())
        <div class="mx-5 mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700 sm:mx-6">
            <ul class="space-y-1">
                @foreach ($errorDokumentasi as $key)
                    @foreach ($errors->get($key) as $error)
                        <li class="flex items-start gap-1.5">
                            <x-icon name="alert-triangle" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                            <span>{{ $error }}</span>
                        </li>
                    @endforeach
                @endforeach
            </ul>
        </div>
    @endif

    <div class="p-5 sm:p-6">
        @if ($agenda->dokumentasi->isEmpty())
            <x-empty-state
                title="Belum ada dokumentasi untuk agenda ini."
                description="Unggah foto atau dokumen pendukung setelah agenda tersimpan."
                icon="file-text"
                class="py-8"
            />
        @else
            <div class="grid gap-3.5 sm:grid-cols-2">
                @foreach ($agenda->dokumentasi as $dokumentasi)
                    <div class="flex min-w-0 flex-col justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-slate-300 hover:shadow">
                        <div class="flex min-w-0 items-center gap-3">
                            @if ($dokumentasi->isGambar())
                                <a
                                    href="{{ $dokumentasi->url() }}"
                                    target="_blank"
                                    class="group relative grid h-14 w-14 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-sm transition hover:ring-2 hover:ring-brand-500/20"
                                    title="Klik untuk membuka gambar"
                                >
                                    <img
                                        src="{{ $dokumentasi->url() }}"
                                        alt="{{ $dokumentasi->nama_file }}"
                                        class="h-full w-full object-cover transition group-hover:scale-105"
                                        loading="lazy"
                                    >
                                    <span class="absolute inset-0 flex items-center justify-center bg-slate-900/30 opacity-0 transition group-hover:opacity-100">
                                        <x-icon name="external-link" class="h-3.5 w-3.5 text-white drop-shadow" />
                                    </span>
                                </a>
                            @else
                                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-xl border border-slate-200 bg-slate-50 text-brand-600 shadow-sm">
                                    <x-icon name="file-text" class="h-6 w-6" />
                                </span>
                            @endif

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-bold text-slate-800" title="{{ $dokumentasi->nama_file }}">{{ $dokumentasi->nama_file }}</p>
                                <p class="mt-0.5 truncate font-mono text-[10px] text-brand-700" title="{{ $dokumentasi->path }}">{{ $dokumentasi->path }}</p>
                                <p class="mt-1 text-[11px] font-medium text-slate-400">{{ $dokumentasi->tipe_file }} &middot; {{ $dokumentasi->ukuranLabel() }}</p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-2.5">
                            <div class="flex items-center gap-1.5">
                                @if ($dokumentasi->isGambar())
                                    <a
                                        href="{{ $dokumentasi->url() }}"
                                        target="_blank"
                                        class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/70 px-2.5 text-xs font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
                                        title="Buka gambar di tab baru"
                                    >
                                        <x-icon name="eye" class="h-3.5 w-3.5" />
                                        Lihat
                                    </a>
                                @endif

                                <a
                                    href="{{ route('dokumentasi.download', $dokumentasi) }}"
                                    class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50/70 px-2.5 text-xs font-semibold text-slate-700 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700"
                                    title="Unduh dokumentasi"
                                >
                                    <x-icon name="download" class="h-3.5 w-3.5" />
                                    Unduh
                                </a>
                            </div>

                            <x-confirm-delete
                                :action="$isAdmin
                                    ? route('admin.agenda.dokumentasi.destroy', [$agenda, $dokumentasi])
                                    : route('agenda.dokumentasi.destroy', [$agenda, $dokumentasi])"
                                title="Hapus dokumentasi ini?"
                                message="File dokumentasi akan dihapus dari penyimpanan dan tidak dapat dikembalikan."
                            />
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="mt-5 border-t border-slate-100 pt-5">
            @if ($sisaSlot > 0)
                <form method="POST" action="{{ $storeRoute }}" enctype="multipart/form-data" class="space-y-3">
                    @csrf

                    <div>
                        <x-input-label for="dokumentasi" value="Tambah Dokumentasi" />
                        <input
                            id="dokumentasi"
                            name="dokumentasi[]"
                            type="file"
                            multiple
                            accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                            class="mt-2 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 shadow-sm file:mr-3 file:border-0 file:bg-brand-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100 focus:outline-none focus:ring-4 focus:ring-brand-500/10"
                            required
                        >
                        <p class="mt-1.5 text-[11px] text-slate-400">
                            Anda dapat menambahkan maksimal {{ $sisaSlot }} file lagi. Format JPG, JPEG, PNG, atau PDF; maksimal 2 MB per file.
                        </p>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="siap-btn-primary">
                            <x-icon name="upload" class="h-4 w-4" />
                            Unggah Dokumentasi
                        </button>
                    </div>
                </form>
            @else
                <div class="flex items-start gap-2.5 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-3 text-xs text-slate-500">
                    <x-icon name="info" class="mt-0.5 h-3.5 w-3.5 shrink-0" />
                    Batas maksimal 5 file dokumentasi untuk agenda ini telah tercapai. Hapus salah satu file untuk mengunggah file baru.
                </div>
            @endif
        </div>
    </div>
</section>
