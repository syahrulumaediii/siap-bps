<x-app-layout>
    @php
        $jenisTerbanyak = $ringkasan['jenis_terbanyak'];

        $filterParams = array_filter([
            'tahun' => $filter['tahun'],
            'bulan' => $filter['bulan'],
            'tim_id' => $filter['tim_id'],
            'pegawai_id' => $filter['pegawai_id'],
            'kegiatan_id' => $filter['kegiatan_id'],
            'jenis_kepentingan_id' => $filter['jenis_kepentingan_id'],
        ], fn ($nilai) => $nilai !== null && $nilai !== '');

        $urlPdf = route('admin.rekap.jenis-kepentingan.pdf', $filterParams);
        $urlExcel = route('admin.rekap.jenis-kepentingan.excel', $filterParams);

        $kartuRingkasan = [
            [
                'label' => 'Jenis Digunakan',
                'value' => $ringkasan['total_jenis'],
                'description' => 'Jenis kepentingan dengan agenda.',
                'icon' => 'tag',
                'accent' => 'bg-brand-50 text-brand-600 ring-brand-100',
            ],
            [
                'label' => 'Total Agenda',
                'value' => $ringkasan['total_agenda'],
                'description' => 'Agenda pada periode filter.',
                'icon' => 'clipboard-list',
                'accent' => 'bg-violet-50 text-violet-600 ring-violet-100',
            ],
            [
                'label' => 'Pegawai Unik',
                'value' => $ringkasan['total_pegawai'],
                'description' => 'Pegawai pada seluruh jenis.',
                'icon' => 'users',
                'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
            ],
            [
                'label' => 'Jenis Terbanyak',
                'value' => $jenisTerbanyak['nama'] ?? 'Belum ada',
                'description' => $jenisTerbanyak ? $jenisTerbanyak['jumlah'].' agenda' : 'Belum ada agenda pada filter ini.',
                'icon' => 'chart-bar',
                'accent' => 'bg-amber-50 text-amber-600 ring-amber-100',
            ],
        ];
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Rekap Berdasarkan Jenis Kepentingan"
            description="Lihat distribusi agenda berdasarkan jenis kepentingan, termasuk jenis nonaktif yang memiliki agenda historis."
            eyebrow="Rekap / Jenis Kepentingan"
        >
            <x-slot name="actions">
                <a href="{{ $urlPdf }}" class="sikat-btn-secondary text-rose-700 bg-rose-50 border-rose-200 hover:bg-rose-100">
                    <x-icon name="download" class="h-4 w-4 text-rose-600" />
                    PDF
                </a>
                <a href="{{ $urlExcel }}" class="sikat-btn-secondary text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100">
                    <x-icon name="file-text" class="h-4 w-4 text-emerald-600" />
                    Excel
                </a>
                <span class="sikat-badge bg-brand-50 text-brand-700 ring-1 ring-brand-100">{{ $periode['label'] }}</span>
            </x-slot>
        </x-page-header>

        @include('admin.rekap.partials.filter', [
            'action' => route('admin.rekap.jenis-kepentingan'),
            'resetUrl' => route('admin.rekap.jenis-kepentingan'),
            'filter' => $filter,
            'opsiFilter' => $opsiFilter,
            'periode' => $periode,
            'tampilkanPegawai' => true,
            'tampilkanKegiatan' => true,
            'labelTim' => 'Tim Kegiatan',
        ])

        @include('admin.rekap.partials.ringkasan', ['items' => $kartuRingkasan])

        <section class="sikat-card overflow-hidden">
            <div class="sikat-card-header">
                <div>
                    <h2 class="sikat-section-title">Distribusi Jenis Kepentingan</h2>
                    <p class="mt-1 text-xs text-slate-500">Persentase dihitung dari total agenda hasil filter. Total hari dipotong sesuai periode.</p>
                </div>
                <span class="sikat-badge bg-slate-100 text-slate-600">{{ $ringkasan['total_agenda'] }} agenda</span>
            </div>

            @if ($daftarJenisKepentingan->isEmpty())
                <x-empty-state
                    title="Belum ada agenda pada filter ini"
                    description="Ubah periode atau filter untuk melihat distribusi jenis kepentingan."
                    icon="tag"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[920px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-4 py-3.5">No.</th>
                                <th class="px-4 py-3.5">Jenis Kepentingan</th>
                                <th class="px-4 py-3.5">Jumlah Agenda</th>
                                <th class="px-4 py-3.5">Pegawai Unik</th>
                                <th class="px-4 py-3.5">Total Hari Kegiatan</th>
                                <th class="px-4 py-3.5">Persentase</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($daftarJenisKepentingan as $jenis)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-400">{{ $daftarJenisKepentingan->firstItem() + $loop->index }}</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600">
                                                <x-icon name="tag" class="h-4 w-4" />
                                            </span>
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800">{{ $jenis['nama'] }}</p>
                                                @if (! $jenis['status_aktif'])
                                                    <span class="mt-0.5 inline-block text-[10px] font-medium text-slate-400">Nonaktif</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4"><span class="sikat-badge bg-brand-50 text-brand-700">{{ $jenis['jumlah_agenda'] }} agenda</span></td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{{ $jenis['jumlah_pegawai'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-4"><span class="sikat-badge bg-slate-100 text-slate-600">{{ $jenis['total_hari'] }} hari</span></td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-100">
                                                <div class="h-full rounded-full bg-brand-500" style="width: {{ $jenis['persentase'] }}%"></div>
                                            </div>
                                            <span class="text-xs font-semibold text-slate-600">{{ $jenis['persentase_label'] }}</span>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ $jenis['lihat_url'] }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                            <x-icon name="eye" class="h-3.5 w-3.5" />
                                            Lihat Agenda
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $daftarJenisKepentingan->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $daftarJenisKepentingan->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $daftarJenisKepentingan->total() }}</span> jenis
                    </p>
                    {{ $daftarJenisKepentingan->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
