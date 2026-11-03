@php
    $action = $action ?? route('admin.rekap.kegiatan');
    $resetUrl = $resetUrl ?? $action;
    $filter = $filter ?? [];
    $opsiFilter = $opsiFilter ?? [];
    $tampilkanPegawai = $tampilkanPegawai ?? false;
    $tampilkanKegiatan = $tampilkanKegiatan ?? false;
    $tampilkanJenis = $tampilkanJenis ?? false;
    $bulanWajib = $bulanWajib ?? false;
    $labelTim = $labelTim ?? 'Tim';
    $pertahankanTujuanFilter = $pertahankanTujuanFilter ?? false;
@endphp

<section class="sikat-card overflow-hidden">
    <div class="sikat-card-header">
        <div>
            <h2 class="sikat-section-title">Filter Rekap</h2>
            <p class="mt-1 text-xs text-slate-500">Pilih periode dan data yang ingin ditampilkan.</p>
        </div>
        <span class="sikat-badge bg-slate-100 text-slate-600">{{ $periode['label'] ?? '' }}</span>
    </div>

    <form method="GET" action="{{ $action }}" class="p-4 sm:p-5">
        <x-form-errors />

        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <div>
                <x-input-label for="filter-tahun" value="Tahun *" />
                <x-text-input
                    id="filter-tahun"
                    name="tahun"
                    type="number"
                    min="2020"
                    max="2100"
                    :value="old('tahun', $filter['tahun'] ?? now()->year)"
                    class="mt-2"
                    required
                />
            </div>

            <div>
                <x-input-label for="filter-bulan" value="{{ $bulanWajib ? 'Bulan *' : 'Bulan' }}" />
                <x-select-input id="filter-bulan" name="bulan" class="mt-2" :required="$bulanWajib">
                    @if (! $bulanWajib)
                        <option value="">Sepanjang tahun</option>
                    @endif
                    @foreach (range(1, 12) as $bulan)
                        <option value="{{ $bulan }}" @selected((int) old('bulan', $filter['bulan'] ?? 0) === $bulan)>
                            {{ \Carbon\Carbon::create(2026, $bulan, 1)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </x-select-input>
            </div>

            <div>
                <x-input-label for="filter-tim" :value="$labelTim" />
                <x-select-input id="filter-tim" name="tim_id" class="mt-2">
                    <option value="">Semua tim</option>
                    @foreach ($opsiFilter['daftarTim'] as $tim)
                        <option value="{{ $tim->id }}" @selected((int) old('tim_id', $filter['tim_id'] ?? 0) === $tim->id)>
                            {{ $tim->nama }}
                        </option>
                    @endforeach
                </x-select-input>
            </div>

            @if ($tampilkanKegiatan)
                <div>
                    <x-input-label for="filter-kegiatan" value="Kegiatan" />
                    <x-select-input id="filter-kegiatan" name="kegiatan_id" class="mt-2">
                        <option value="">Semua kegiatan</option>
                        @foreach ($opsiFilter['daftarKegiatan'] as $kegiatan)
                            <option value="{{ $kegiatan->id }}" @selected((int) old('kegiatan_id', $filter['kegiatan_id'] ?? 0) === $kegiatan->id)>
                                {{ $kegiatan->nama }} ({{ $kegiatan->tahun }})@if (! $kegiatan->is_active) — Nonaktif @endif
                            </option>
                        @endforeach
                    </x-select-input>
                </div>
            @endif

            @if ($tampilkanPegawai)
                <div>
                    <x-input-label for="filter-pegawai" value="Pegawai" />
                    <x-select-input id="filter-pegawai" name="pegawai_id" class="mt-2">
                        <option value="">Semua pegawai</option>
                        @foreach ($opsiFilter['daftarPegawai'] as $pegawai)
                            <option value="{{ $pegawai->id }}" @selected((int) old('pegawai_id', $filter['pegawai_id'] ?? 0) === $pegawai->id)>
                                {{ $pegawai->name }} - {{ $pegawai->nip }}
                            </option>
                        @endforeach
                    </x-select-input>
                </div>
            @endif

            @if ($tampilkanJenis)
                <div>
                    <x-input-label for="filter-jenis" value="Jenis Kepentingan" />
                    <x-select-input id="filter-jenis" name="jenis_kepentingan_id" class="mt-2">
                        <option value="">Semua jenis</option>
                        @foreach ($opsiFilter['daftarJenisKepentingan'] as $jenis)
                            <option value="{{ $jenis->id }}" @selected((int) old('jenis_kepentingan_id', $filter['jenis_kepentingan_id'] ?? 0) === $jenis->id)>
                                {{ $jenis->nama }}@if (! $jenis->is_active) — Nonaktif @endif
                            </option>
                        @endforeach
                    </x-select-input>
                </div>
            @endif
        </div>

        @if ($pertahankanTujuanFilter)
            @if (filled($filter['tujuan_kecamatan_id'] ?? null))
                <input type="hidden" name="tujuan_kecamatan_id" value="{{ $filter['tujuan_kecamatan_id'] }}">
            @endif
            @if (filled($filter['tujuan_lain'] ?? null))
                <input type="hidden" name="tujuan_lain" value="{{ $filter['tujuan_lain'] }}">
            @endif
            @if (! empty($filter['tanpa_tujuan']))
                <input type="hidden" name="tanpa_tujuan" value="1">
            @endif
        @endif

        <div class="mt-4 flex flex-col-reverse gap-2 border-t border-slate-100 pt-4 sm:flex-row sm:justify-end">
            <a href="{{ $resetUrl }}" class="sikat-btn-secondary">
                <x-icon name="refresh-cw" class="h-4 w-4" />
                Reset
            </a>
            <button type="submit" class="sikat-btn-primary">
                <x-icon name="filter" class="h-4 w-4" />
                Terapkan Filter
            </button>
        </div>
    </form>
</section>
