<x-app-layout>
    <x-page-header
        title="Template Laporan Word"
        description="Kelola template dokumen Word untuk laporan kegiatan dan laporan transport lokal."
        eyebrow="Operasional / Template Laporan"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.pengaturan-laporan.edit') }}" class="sikat-btn-secondary">
                <x-icon name="shield-check" class="h-4 w-4" />
                Pengaturan Laporan
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        <x-form-errors />
    </div>

    <div class="mt-6 rounded-2xl border border-blue-100 bg-blue-50 px-4 py-3.5 text-xs leading-5 text-blue-800">
        <p class="font-semibold">Ketentuan template</p>
        <p class="mt-1">
            Hanya file <span class="font-semibold">.docx</span> yang dapat diunggah, maksimal 5 MB. Template dapat diedit melalui Microsoft Word atau LibreOffice.
            Jangan mengubah nama placeholder. Template yang tidak valid tidak akan menggantikan template aktif.
        </p>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        @foreach ([$templateKegiatan, $templateTranslok] as $template)
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="sikat-section-title">{{ $template['label'] }}</h2>
                            <span @class([
                                'sikat-badge',
                                'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100' => $template['tersedia'],
                                'bg-amber-50 text-amber-700 ring-1 ring-amber-100' => ! $template['tersedia'],
                            ])>
                                {{ $template['tersedia'] ? 'Tersedia' : 'Belum tersedia' }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Gunakan tombol unduh untuk memeriksa atau mengedit template aktif.</p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-slate-100 text-slate-500">
                        <x-icon name="file-text" class="h-[18px] w-[18px]" />
                    </span>
                </div>

                <div class="p-5 sm:p-6">
                    <dl class="grid gap-3 rounded-xl border border-slate-100 bg-slate-50/60 p-4 text-xs sm:grid-cols-3">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Nama file aktif</dt>
                            <dd class="mt-1 break-all font-mono text-[11px] font-semibold text-slate-700">{{ $template['nama_file'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Terakhir diperbarui</dt>
                            <dd class="mt-1 text-[11px] font-medium text-slate-700">{{ $template['diperbarui'] ?? 'Belum tersedia' }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Ukuran</dt>
                            <dd class="mt-1 text-[11px] font-medium text-slate-700">{{ $template['ukuran'] ?? '—' }}</dd>
                        </div>
                    </dl>

                    @if ($template['tersedia'])
                        <a href="{{ $template['unduh_url'] }}" class="sikat-btn-secondary mt-4">
                            <x-icon name="download" class="h-4 w-4" />
                            Unduh Template Aktif
                        </a>
                    @endif

                    <form
                        method="POST"
                        action="{{ $template['update_url'] }}"
                        enctype="multipart/form-data"
                        class="mt-5 space-y-4 border-t border-slate-100 pt-5"
                    >
                        @csrf

                        <div>
                            <x-input-label for="template-{{ $template['jenis'] }}" value="Unggah Template Baru" />
                            <input
                                id="template-{{ $template['jenis'] }}"
                                name="template"
                                type="file"
                                accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                class="mt-2 block w-full cursor-pointer rounded-xl border border-slate-300 bg-white text-xs text-slate-500 shadow-sm file:mr-3 file:border-0 file:bg-brand-50 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-brand-700 hover:file:bg-brand-100 focus:outline-none focus:ring-4 focus:ring-brand-500/10"
                                required
                            >
                            <p class="mt-1.5 text-[11px] text-slate-400">File .docx maksimal 5 MB.</p>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="sikat-btn-primary">
                                <x-icon name="upload" class="h-4 w-4" />
                                Simpan Template
                            </button>
                        </div>
                    </form>

                    <details class="mt-5 rounded-xl border border-slate-200">
                        <summary class="cursor-pointer list-none px-4 py-3 text-xs font-semibold text-slate-700 [&::-webkit-details-marker]:hidden">
                            Placeholder yang didukung ({{ count($template['placeholders']) }})
                            <span class="float-right text-[10px] font-medium text-slate-400">Klik untuk melihat</span>
                        </summary>
                        <div class="flex flex-wrap gap-1.5 border-t border-slate-100 p-4">
                            @foreach ($template['placeholders'] as $placeholder)
                                <code class="rounded-md bg-slate-100 px-2 py-1 font-mono text-[10px] text-slate-600">&#36;{{ '{'.$placeholder.'}' }}</code>
                            @endforeach
                        </div>
                    </details>
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>
