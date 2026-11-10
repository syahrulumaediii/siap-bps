<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Anggota Tim Saya"
            description="Daftar pegawai dan kegiatan operasional yang berada di bawah kepemimpinan Anda sebagai Kepala Tim."
            eyebrow="Kepala Tim / Tim Saya"
        />

        @forelse ($timList as $tim)
            <div class="space-y-6">
                {{-- Kartu Profil Tim --}}
                <div class="sikat-card overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 p-5 sm:p-6 bg-slate-50/50">
                        <div class="flex items-center gap-3">
                            <span class="h-10 w-2 shrink-0 rounded-full" style="background-color: {{ $tim->warna }}"></span>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-slate-900">{{ $tim->nama }}</h2>
                                    <span class="rounded-lg bg-slate-200/80 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $tim->kode }}</span>
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $tim->keterangan ?: 'Tidak ada keterangan tambahan.' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                                <x-icon name="users" class="h-4 w-4 text-brand-600" />
                                {{ $tim->users->count() }} Anggota Pegawai
                            </span>
                            <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm">
                                <x-icon name="activity" class="h-4 w-4 text-orange-600" />
                                {{ $tim->kegiatan->count() }} Kegiatan
                            </span>
                        </div>
                    </div>

                    {{-- Tabel Anggota Pegawai --}}
                    <div class="p-5 sm:p-6">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Daftar Anggota Pegawai Tim</h3>
                        @if ($tim->users->isEmpty())
                            <p class="text-xs text-slate-400 italic">Belum ada pegawai yang ditempatkan pada tim ini.</p>
                        @else
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($tim->users as $anggota)
                                    <div class="flex items-start gap-3 rounded-2xl border border-slate-200/90 bg-white p-3.5 shadow-sm transition hover:border-brand-300">
                                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold text-white shadow-sm">
                                            {{ $anggota->initials() }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-1">
                                                <p class="truncate text-xs font-bold text-slate-900">{{ $anggota->name }}</p>
                                                @if ((int) $anggota->id === (int) auth()->id())
                                                    <span class="shrink-0 rounded bg-indigo-50 px-1.5 py-0.5 text-[9px] font-extrabold text-indigo-700">Anda</span>
                                                @endif
                                            </div>
                                            <p class="font-mono text-[10px] text-slate-400">NIP {{ $anggota->nip }}</p>
                                            <p class="mt-1 truncate text-[11px] text-slate-600">{{ $anggota->jabatan ?: 'Staf Pelaksana' }}</p>
                                            @if ($anggota->no_whatsapp)
                                                <p class="mt-1 text-[10px] text-emerald-600 font-medium">WA: {{ $anggota->no_whatsapp }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Kegiatan Tim --}}
                    @if ($tim->kegiatan->isNotEmpty())
                        <div class="border-t border-slate-100 bg-slate-50/40 p-5 sm:p-6">
                            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Kegiatan Aktif Tim</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($tim->kegiatan as $keg)
                                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs text-slate-700 shadow-sm">
                                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $tim->warna }}"></span>
                                        <strong>{{ $keg->kode }}</strong> — {{ $keg->nama }} ({{ $keg->tahun }})
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <x-empty-state
                title="Belum ada tim yang dipimpin"
                description="Anda belum ditunjuk sebagai Kepala Tim pada tim mana pun di Master Data Tim."
                icon="layers"
            />
        @endforelse
    </div>
</x-app-layout>

