<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Disposisi Saya"
            description="Pantau instruksi kerja, batas waktu, dan kelola status penyelesaian tugas dari pimpinan."
            eyebrow="Persuratan & Disposisi / Disposisi Saya"
        />

        {{-- Kartu Ringkasan Disposisi --}}
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-5">
            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-purple-100 text-purple-700">
                    <x-icon name="mail" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Total Tugas</div>
                    <div class="text-xl font-bold text-slate-900">{{ number_format($statistik['total']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-700">
                    <x-icon name="bell" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Baru</div>
                    <div class="text-xl font-bold text-sky-900">{{ number_format($statistik['baru']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                    <x-icon name="clock" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Diproses</div>
                    <div class="text-xl font-bold text-amber-900">{{ number_format($statistik['diproses']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-emerald-100 text-emerald-700">
                    <x-icon name="check-circle" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Selesai</div>
                    <div class="text-xl font-bold text-emerald-900">{{ number_format($statistik['selesai']) }}</div>
                </div>
            </div>

            <div class="sikat-card p-4 flex items-center gap-3">
                <div class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-rose-100 text-rose-700">
                    <x-icon name="exclamation-circle" class="h-5 w-5" />
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-500">Terlambat</div>
                    <div class="text-xl font-bold text-rose-900">{{ number_format($statistik['terlambat']) }}</div>
                </div>
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <div class="sikat-card p-4">
            <form action="{{ route('disposisi.saya') }}" method="GET" class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('disposisi.saya') }}" class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ empty($filters['status']) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    @foreach (['baru', 'dibaca', 'diproses', 'selesai', 'ditolak'] as $st)
                        <a href="{{ route('disposisi.saya', ['status' => $st, 'q' => $filters['q'] ?? '']) }}"
                           class="rounded-lg px-3 py-1.5 text-xs font-semibold {{ ($filters['status'] ?? '') === $st ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ ucfirst($st) }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Cari perihal, instruksi..."
                        class="sikat-input text-xs py-1.5 w-60"
                    >
                    <button type="submit" class="sikat-btn-secondary text-xs py-1.5">Cari</button>
                    @if (array_filter($filters))
                        <a href="{{ route('disposisi.saya') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Daftar Disposisi Saya --}}
        <div class="space-y-4">
            @if ($disposisiList->isEmpty())
                <div class="sikat-card p-12 text-center">
                    <div class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="mail" class="h-6 w-6" />
                    </div>
                    <div class="text-sm font-semibold text-slate-800">Tidak ada disposisi tugas</div>
                    <p class="text-xs text-slate-500 mt-1">Saat ini belum ada disposisi yang ditujukan kepada Anda.</p>
                </div>
            @else
                @foreach ($disposisiList as $disp)
                    <div class="sikat-card p-5 space-y-4 hover:shadow-md transition">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $disp->statusBadgeColor() }}">
                                        Status: {{ $disp->statusLabel() }}
                                    </span>
                                    @if ($disp->isTerlambat())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-rose-100 text-rose-800">
                                            Lewat Batas Waktu
                                        </span>
                                    @endif
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $disp->surat?->sifatBadgeColor() }}">
                                        {{ $disp->surat?->sifatLabel() }}
                                    </span>
                                </div>

                                <a href="{{ route('surat.show', $disp->surat) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600 transition block">
                                    {{ $disp->surat?->perihal }}
                                </a>

                                <div class="text-xs text-slate-500">
                                    Surat No: <span class="font-medium text-slate-700">{{ $disp->surat?->nomor_surat ?: 'Tanpa Nomor' }}</span>
                                    • Pengirim: <span class="font-medium text-slate-700">{{ $disp->surat?->pengirim ?: '-' }}</span>
                                </div>
                            </div>

                            <div class="text-right text-xs space-y-1">
                                <div class="text-slate-500">
                                    Dari: <span class="font-semibold text-slate-800">{{ $disp->pemberi?->name }}</span>
                                </div>
                                @if ($disp->batas_waktu)
                                    <div class="font-medium {{ $disp->isTerlambat() ? 'text-rose-600 font-bold' : 'text-slate-700' }}">
                                        Batas: {{ $disp->formattedBatasWaktu() }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Instruksi --}}
                        <div class="p-3.5 bg-purple-50/50 rounded-xl border border-purple-100 text-xs text-slate-800 leading-relaxed">
                            <span class="font-bold text-purple-900 block mb-1">Instruksi Pimpinan:</span>
                            {{ $disp->instruksi }}
                        </div>

                        @if ($disp->catatan_penyelesaian)
                            <div class="p-3 rounded-xl border text-xs {{ $disp->isDitolak() ? 'bg-rose-50 text-rose-800 border-rose-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200' }}">
                                <span class="font-bold block mb-0.5">{{ $disp->isDitolak() ? 'Alasan Penolakan:' : 'Catatan Penyelesaian:' }}</span>
                                {{ $disp->catatan_penyelesaian }}
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3 flex-wrap">
                            <div class="text-xs text-slate-400">
                                @if ($disp->selesai_at)
                                    Diselesaikan pada {{ $disp->formattedSelesaiAt() }}
                                @elseif ($disp->dibaca_at)
                                    Dibaca pada {{ $disp->formattedDibacaAt() }}
                                @else
                                    Diterima pada {{ $disp->created_at->translatedFormat('d M Y, H:i') }}
                                @endif
                            </div>

                            <div class="flex items-center gap-2" x-data="{ modalAksi: false, tipeAksi: 'selesai' }">
                                <a href="{{ route('surat.show', $disp->surat) }}" class="sikat-btn-secondary text-xs py-1.5 px-3">
                                    Lihat Surat
                                </a>

                                @if ($disp->isBaru())
                                    <form action="{{ route('disposisi.update-status', $disp) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="dibaca">
                                        <button type="submit" class="sikat-btn-secondary text-xs py-1.5 px-3 text-blue-700">
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($disp->status, ['baru', 'dibaca'], true))
                                    <form action="{{ route('disposisi.update-status', $disp) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="sikat-btn-secondary text-xs py-1.5 px-3 text-amber-700">
                                            Mulai Proses
                                        </button>
                                    </form>
                                @endif

                                @if (in_array($disp->status, ['baru', 'dibaca', 'diproses'], true))
                                    <button
                                        type="button"
                                        x-on:click="tipeAksi = 'selesai'; modalAksi = true"
                                        class="sikat-btn-primary text-xs py-1.5 px-3 bg-emerald-600 hover:bg-emerald-700 border-emerald-600"
                                    >
                                        Selesaikan
                                    </button>

                                    <button
                                        type="button"
                                        x-on:click="tipeAksi = 'ditolak'; modalAksi = true"
                                        class="sikat-btn-secondary text-xs py-1.5 px-3 text-rose-600 hover:bg-rose-50"
                                    >
                                        Tolak
                                    </button>

                                    {{-- Modal Konfirmasi --}}
                                    <div
                                        x-show="modalAksi"
                                        x-cloak
                                        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm"
                                    >
                                        <div class="sikat-card w-full max-w-md p-5 space-y-4 bg-white" x-on:click.outside="modalAksi = false">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                                <h4 class="text-sm font-bold text-slate-900" x-text="tipeAksi === 'selesai' ? 'Selesaikan Disposisi Tugas' : 'Tolak Disposisi Tugas'"></h4>
                                                <button type="button" x-on:click="modalAksi = false" class="text-slate-400 hover:text-slate-600">&times;</button>
                                            </div>

                                            <form action="{{ route('disposisi.update-status', $disp) }}" method="POST" class="space-y-4">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" :value="tipeAksi">

                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1" x-text="tipeAksi === 'selesai' ? 'Catatan Penyelesaian Tugas (Opsional)' : 'Alasan Penolakan Tugas (Wajib)'"></label>
                                                    <textarea
                                                        name="catatan"
                                                        rows="3"
                                                        :required="tipeAksi === 'ditolak'"
                                                        placeholder="Tuliskan keterangan hasil atau kendala..."
                                                        class="sikat-input w-full text-xs"
                                                    ></textarea>
                                                </div>

                                                <div class="flex items-center justify-end gap-2 pt-2">
                                                    <button type="button" x-on:click="modalAksi = false" class="sikat-btn-secondary text-xs">Batal</button>
                                                    <button type="submit" class="sikat-btn-primary text-xs" :class="tipeAksi === 'selesai' ? 'bg-emerald-600' : 'bg-rose-600'">
                                                        Kirim
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="p-4">
                    {{ $disposisiList->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
