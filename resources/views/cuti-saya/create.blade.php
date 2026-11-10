<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Ajukan Cuti"
            description="{{ $user->isKepalaTim() ? 'Sebagai Kepala Tim, permohonan cuti Anda akan langsung diteruskan ke Pimpinan (Kepala BPS) untuk ditinjau dan disetujui (ACC).' : 'Kirimkan permohonan cuti Anda. Pengajuan akan diteruskan ke Kepala Tim untuk ditinjau dan disetujui (ACC).' }}"
            eyebrow="Cuti Saya / Ajukan"
        >
            <x-slot name="actions">
                <a href="{{ route('cuti-saya.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        {{-- Info Tim & Penyetuju --}}
        <div class="rounded-2xl border border-indigo-100 bg-indigo-50/70 p-4 sm:p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-indigo-200">
                        <x-icon name="layers" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-indigo-700">Penempatan Tim Kerja</p>
                        <p class="text-sm font-bold text-slate-900">
                            {{ $tim?->nama ?? ($user->isKepalaTim() ? 'Kepala Tim Kerja' : 'Belum terdaftar dalam tim kerja') }}
                        </p>
                    </div>
                </div>

                @if ($user->isKepalaTim())
                    <div class="flex items-center gap-2.5 rounded-xl border border-amber-200 bg-amber-50/90 px-3.5 py-2">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-amber-100 text-[10px] font-bold text-amber-800">
                            <x-icon name="shield-check" class="h-4 w-4" />
                        </span>
                        <div class="text-xs">
                            <p class="text-[10px] font-bold text-amber-800 uppercase">Pejabat Penyetuju Cuti</p>
                            <p class="font-bold text-slate-900">
                                Pimpinan (Kepala BPS Kabupaten Cirebon)
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2.5 rounded-xl border border-white/80 bg-white/70 px-3.5 py-2">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-indigo-100 text-[10px] font-bold text-indigo-700">
                            <x-icon name="user" class="h-4 w-4" />
                        </span>
                        <div class="text-xs">
                            <p class="text-[10px] font-medium text-slate-400 uppercase">Pejabat Penyetuju (Kepala Tim)</p>
                            <p class="font-semibold text-slate-800">
                                {{ $kepalaTim?->name ?? 'Pimpinan / Administrator' }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <form method="POST" action="{{ route('cuti-saya.store') }}" class="space-y-6">
            @csrf

            <x-form-errors />

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Formulir Permohonan Cuti</h2>
                        <p class="mt-1 text-xs text-slate-500">Tentukan rentang tanggal dan jenis cuti yang diajukan.</p>
                    </div>
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-600">
                        <x-icon name="calendar-off" class="h-[18px] w-[18px]" />
                    </span>
                </div>

                <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
                    {{-- Jenis Cuti --}}
                    <div class="md:col-span-2">
                        <x-input-label for="jenis_cuti" value="Jenis Cuti *" />
                        <x-select-input id="jenis_cuti" name="jenis_cuti" class="mt-2" required>
                            <option value="">Pilih jenis cuti...</option>
                            @foreach ($daftarJenisCuti as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_cuti') === $jenis)>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </x-select-input>
                        <x-input-error :messages="$errors->get('jenis_cuti')" />
                    </div>

                    {{-- Tanggal Mulai --}}
                    <div>
                        <x-input-label for="tanggal_mulai" value="Tanggal Mulai *" />
                        <x-text-input
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            type="date"
                            :value="old('tanggal_mulai')"
                            class="mt-2"
                            required
                        />
                        <x-input-error :messages="$errors->get('tanggal_mulai')" />
                    </div>

                    {{-- Tanggal Selesai --}}
                    <div>
                        <x-input-label for="tanggal_selesai" value="Tanggal Selesai *" />
                        <x-text-input
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            type="date"
                            :value="old('tanggal_selesai')"
                            class="mt-2"
                            required
                        />
                        <x-input-error :messages="$errors->get('tanggal_selesai')" />
                    </div>

                    {{-- Keterangan / Alasan Cuti --}}
                    <div class="md:col-span-2">
                        <x-input-label for="keterangan" value="Alasan / Keterangan Cuti" />
                        <x-textarea-input
                            id="keterangan"
                            name="keterangan"
                            class="mt-2"
                            rows="3"
                            placeholder="Tuliskan keterangan atau alasan pengajuan cuti Anda (opsional)..."
                        >{{ old('keterangan') }}</x-textarea-input>
                        <p class="mt-1.5 text-[11px] text-slate-400">Maksimal 500 karakter.</p>
                        <x-input-error :messages="$errors->get('keterangan')" />
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                    <a href="{{ route('cuti-saya.index') }}" class="sikat-btn-secondary">Batal</a>
                    <button type="submit" class="sikat-btn-primary">
                        <x-icon name="send" class="h-4 w-4" />
                        Kirim Pengajuan Cuti
                    </button>
                </div>
            </section>
        </form>
    </div>
</x-app-layout>

