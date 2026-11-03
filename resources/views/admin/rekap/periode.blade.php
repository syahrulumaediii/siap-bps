<x-app-layout>
    @php
        $filterParams = array_filter([
            'tahun' => $filter['tahun'],
            'bulan' => $filter['bulan'],
            'tim_id' => $filter['tim_id'],
            'pegawai_id' => $filter['pegawai_id'],
        ], fn ($nilai) => $nilai !== null && $nilai !== '');

        $urlWord = route('admin.rekap.periode.word', $filterParams);
        $urlPdf = route('admin.rekap.periode.pdf', $filterParams);
        $urlExcel = route('admin.rekap.periode.excel', $filterParams);

        $kartuRingkasan = [
            [
                'label' => 'Pegawai Aktif',
                'value' => $ringkasan['total_pegawai'],
                'description' => 'Pegawai pada filter aktif.',
                'icon' => 'users',
                'accent' => 'bg-brand-50 text-brand-600 ring-brand-100',
            ],
            [
                'label' => 'Pegawai dengan Agenda',
                'value' => $ringkasan['pegawai_dengan_agenda'],
                'description' => 'Memiliki minimal satu agenda.',
                'icon' => 'user-check',
                'accent' => 'bg-violet-50 text-violet-600 ring-violet-100',
            ],
            [
                'label' => 'Total Hari Agenda',
                'value' => $ringkasan['total_hari_agenda'],
                'description' => 'Akumulasi hari agenda pegawai.',
                'icon' => 'calendar-days',
                'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
            ],
            [
                'label' => 'Total Hari Cuti',
                'value' => $ringkasan['total_hari_cuti'],
                'description' => 'Akumulasi hari cuti pegawai.',
                'icon' => 'calendar-off',
                'accent' => 'bg-slate-100 text-slate-600 ring-slate-200',
            ],
        ];
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Rekap Kalender Pegawai per Periode"
            description="Matriks penggunaan tanggal pegawai untuk melihat agenda, cuti, dan jadwal kosong dalam satu bulan."
            eyebrow="Rekap / Per Periode"
        >
            <x-slot name="actions">
                <a href="{{ $urlWord }}" class="sikat-btn-secondary">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh Word
                </a>
                <a href="{{ $urlPdf }}" class="sikat-btn-secondary text-rose-700 bg-rose-50 border-rose-200 hover:bg-rose-100">
                    <x-icon name="download" class="h-4 w-4 text-rose-600" />
                    PDF (Landscape)
                </a>
                <a href="{{ $urlExcel }}" class="sikat-btn-secondary text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Excel
                </a>
                <span class="sikat-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100">{{ $periode['label'] }}</span>
            </x-slot>
        </x-page-header>

        @include('admin.rekap.partials.filter', [
            'action' => route('admin.rekap.periode'),
            'resetUrl' => route('admin.rekap.periode'),
            'filter' => $filter,
            'opsiFilter' => $opsiFilter,
            'periode' => $periode,
            'tampilkanPegawai' => true,
            'bulanWajib' => true,
            'labelTim' => 'Tim Pegawai',
        ])

        @include('admin.rekap.partials.ringkasan', ['items' => $kartuRingkasan])

        <section class="sikat-card overflow-hidden">
            <div class="sikat-card-header">
                <div>
                    <h2 class="sikat-section-title">Matriks Jadwal {{ $periode['label'] }}</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Menampilkan seluruh pegawai aktif pada filter. Gulir horizontal untuk melihat seluruh tanggal.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-end gap-2">
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-slate-500">
                        <span class="h-2.5 w-2.5 rounded-full bg-brand-500"></span>
                        Agenda
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-slate-500">
                        <span class="h-2.5 w-2.5 rounded-full bg-[#9CA3AF]"></span>
                        CT Cuti
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-medium text-slate-500">
                        <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                        !
                        Bentrok
                    </span>
                </div>
            </div>

            @if ($baris === [])
                <x-empty-state
                    title="Belum ada pegawai pada filter ini"
                    description="Ubah tim atau pegawai untuk menampilkan matriks jadwal."
                    icon="users"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="matriks-rekap w-full min-w-max text-left">
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50 text-[10px] font-bold uppercase tracking-[0.08em] text-slate-500">
                                <th class="matriks-sticky-no matriks-header px-2 py-3 text-center">No.</th>
                                <th class="matriks-sticky-nama matriks-header px-3 py-3">Nama Pegawai</th>
                                <th class="matriks-sticky-nip matriks-header px-3 py-3">NIP</th>
                                <th class="matriks-sticky-tim matriks-header px-3 py-3">Tim</th>
                                @foreach ($tanggal as $hari)
                                    <th @class([
                                        'matriks-tanggal matriks-header px-1 py-2 text-center',
                                        'matriks-akhir-pekan' => $hari['akhir_pekan'],
                                        'matriks-hari-ini' => $hari['hari_ini'],
                                    ])>
                                        <span class="block text-[9px] font-medium text-slate-400">{{ $hari['nama_hari'] }}</span>
                                        <span class="mt-0.5 block text-[11px] font-bold text-slate-700">{{ $hari['hari_ke'] }}</span>
                                    </th>
                                @endforeach
                                <th class="matriks-total px-3 py-3 text-center">Total Hari Agenda</th>
                                <th class="matriks-total px-3 py-3 text-center">Total Hari Cuti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($baris as $row)
                                <tr class="bg-white transition hover:bg-slate-50/60">
                                    <td class="matriks-sticky-no bg-white px-2 py-3 text-center text-xs text-slate-400">{{ $loop->iteration }}</td>
                                    <td class="matriks-sticky-nama bg-white px-3 py-3">
                                        <p class="max-w-[190px] truncate text-xs font-semibold text-slate-800" title="{{ $row['pegawai']->name }}">{{ $row['pegawai']->name }}</p>
                                    </td>
                                    <td class="matriks-sticky-nip bg-white px-3 py-3 font-mono text-[10px] text-slate-600">{{ $row['pegawai']->nip }}</td>
                                    <td class="matriks-sticky-tim bg-white px-3 py-3 text-[11px] text-slate-600">
                                        {{ $row['pegawai']->tim?->nama ?? 'Belum ditentukan' }}
                                    </td>
                                    @foreach ($tanggal as $hari)
                                        @php($sel = $row['sel'][$hari['tanggal']] ?? null)
                                        <td
                                            @class([
                                                'matriks-tanggal border-l border-slate-100 px-1 py-2 text-center text-[10px]',
                                                'matriks-akhir-pekan' => $hari['akhir_pekan'],
                                                'matriks-hari-ini' => $hari['hari_ini'],
                                            ])
                                            @if ($sel)
                                                style="background-color: {{ $sel['warna'] }}; color: #fff;"
                                            @endif
                                            @if ($sel)
                                                title="{{ $sel['tooltip'] }}"
                                            @endif
                                        >
                                            @if ($sel)
                                                <span class="font-bold">{{ $sel['label'] }}</span>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td class="matriks-total px-3 py-3 text-center">
                                        <span class="sikat-badge bg-emerald-50 text-emerald-700">{{ $row['total_hari_agenda'] }} hari</span>
                                    </td>
                                    <td class="matriks-total px-3 py-3 text-center">
                                        <span class="sikat-badge bg-slate-100 text-slate-600">{{ $row['total_hari_cuti'] }} hari</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="flex items-start gap-3 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-4 sm:px-5">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-white text-brand-600 shadow-sm ring-1 ring-brand-100">
                <x-icon name="info" class="h-4 w-4" />
            </span>
            <div>
                <p class="text-sm font-semibold text-brand-950">Cara membaca matriks</p>
                <p class="mt-1 text-xs leading-5 text-brand-900/80">
                    Kode kegiatan ditampilkan pada sel agenda. Jika kode kosong, digunakan singkatan nama kegiatan maksimal 8 karakter.
                    Sel <strong>CT</strong> menandai cuti. Sel <strong>!</strong> hanya muncul untuk data lama yang bentrok.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
