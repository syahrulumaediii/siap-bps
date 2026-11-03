<x-app-layout>
    @php
        $pegawaiTerbanyak = $ringkasan['pegawai_terbanyak'];

        $filterParams = array_filter([
            'tahun' => $filter['tahun'],
            'bulan' => $filter['bulan'],
            'tim_id' => $filter['tim_id'],
            'pegawai_id' => $filter['pegawai_id'],
            'kegiatan_id' => $filter['kegiatan_id'],
            'jenis_kepentingan_id' => $filter['jenis_kepentingan_id'],
        ], fn ($nilai) => $nilai !== null && $nilai !== '');

        $urlWord = route('admin.rekap.pegawai.word', $filterParams);
        $urlPdf = route('admin.rekap.pegawai.pdf', $filterParams);
        $urlExcel = route('admin.rekap.pegawai.excel', $filterParams);

        $kartuRingkasan = [
            [
                'label' => 'Total Agenda',
                'value' => $ringkasan['total_agenda'],
                'description' => 'Agenda pada periode filter.',
                'icon' => 'clipboard-list',
                'accent' => 'bg-brand-50 text-brand-600 ring-brand-100',
            ],
            [
                'label' => 'Pegawai dengan Agenda',
                'value' => $ringkasan['total_pegawai'],
                'description' => 'Pegawai unik pada hasil filter.',
                'icon' => 'users',
                'accent' => 'bg-violet-50 text-violet-600 ring-violet-100',
            ],
            [
                'label' => 'Total Hari Kegiatan',
                'value' => $ringkasan['total_hari'],
                'description' => 'Hari efektif dalam periode.',
                'icon' => 'calendar-days',
                'accent' => 'bg-emerald-50 text-emerald-600 ring-emerald-100',
            ],
            [
                'label' => 'Pegawai Terbanyak',
                'value' => $pegawaiTerbanyak['nama'] ?? 'Belum ada',
                'description' => $pegawaiTerbanyak ? $pegawaiTerbanyak['jumlah'].' agenda' : 'Belum ada agenda pada filter ini.',
                'icon' => 'user-check',
                'accent' => 'bg-amber-50 text-amber-600 ring-amber-100',
            ],
        ];
    @endphp

    <div class="space-y-6">
        <x-page-header
            title="Rekap Agenda per Pegawai"
            description="Rekap agenda seluruh pegawai beserta tim utama, durasi, tujuan, dan status laporan."
            eyebrow="Rekap / Per Pegawai"
        >
            <x-slot name="actions">
                <a href="{{ $urlWord }}" class="sikat-btn-secondary">
                    <x-icon name="download" class="h-4 w-4" />
                    Unduh Word
                </a>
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
            'action' => route('admin.rekap.pegawai'),
            'resetUrl' => route('admin.rekap.pegawai'),
            'filter' => $filter,
            'opsiFilter' => $opsiFilter,
            'periode' => $periode,
            'tampilkanPegawai' => true,
            'tampilkanKegiatan' => true,
            'tampilkanJenis' => true,
            'labelTim' => 'Tim Pegawai',
        ])

        @include('admin.rekap.partials.ringkasan', ['items' => $kartuRingkasan])

        <section class="sikat-card overflow-hidden">
            <div class="sikat-card-header">
                <div>
                    <h2 class="sikat-section-title">Daftar Agenda Pegawai</h2>
                    <p class="mt-1 text-xs text-slate-500">{{ $ringkasan['total_agenda'] }} agenda pada {{ $periode['label'] }}.</p>
                </div>
                <span class="sikat-badge bg-slate-100 text-slate-600">{{ $periode['label'] }}</span>
            </div>

            @if ($daftarAgenda->isEmpty())
                <x-empty-state
                    title="Belum ada agenda pegawai pada filter ini"
                    description="Ubah periode, pegawai, tim, atau kegiatan untuk melihat data."
                    icon="users"
                />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[1380px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-4 py-3.5">No.</th>
                                <th class="px-4 py-3.5">Nama Pegawai</th>
                                <th class="px-4 py-3.5">NIP</th>
                                <th class="px-4 py-3.5">Tim Utama</th>
                                <th class="px-4 py-3.5">Tanggal</th>
                                <th class="px-4 py-3.5">Kegiatan</th>
                                <th class="px-4 py-3.5">Jenis Kepentingan</th>
                                <th class="px-4 py-3.5">Tujuan</th>
                                <th class="px-4 py-3.5">No. Surat Tugas</th>
                                <th class="px-4 py-3.5">Durasi</th>
                                <th class="px-4 py-3.5">Status Laporan</th>
                                <th class="px-4 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($daftarAgenda as $agenda)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-400">{{ $daftarAgenda->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="text-xs font-semibold text-slate-800">{{ $agenda->user->name }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-mono text-[11px] text-slate-600">{{ $agenda->user->nip }}</td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        @if ($agenda->user->tim)
                                            <span class="inline-flex items-center gap-1.5 text-xs text-slate-600">
                                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $agenda->user->tim->warna }}"></span>
                                                {{ $agenda->user->tim->nama }}
                                            </span>
                                        @else
                                            <span class="text-xs font-medium text-slate-400">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-slate-600">{{ $agenda->tanggalLabel() }}</td>
                                    <td class="max-w-[240px] px-4 py-4">
                                        <p class="text-xs font-semibold leading-5 text-slate-800">{{ $agenda->kegiatan->nama }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4"><span class="sikat-badge bg-brand-50 text-brand-700">{{ $agenda->jenisKepentingan->nama }}</span></td>
                                    <td class="max-w-[180px] px-4 py-4 text-xs leading-5 text-slate-600">{{ $agenda->tujuanLabel() }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 font-mono text-[11px] text-slate-500">{{ $agenda->no_surat_tugas ?: '—' }}</td>
                                    <td class="whitespace-nowrap px-4 py-4"><span class="sikat-badge bg-slate-100 text-slate-600">{{ $agenda->durasi_efektif }} hari</span></td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span @class([
                                            'sikat-badge',
                                            'bg-emerald-50 text-emerald-700' => $agenda->sudahAdaLaporan(),
                                            'bg-amber-50 text-amber-700' => ! $agenda->sudahAdaLaporan(),
                                        ])>{{ $agenda->sudahAdaLaporan() ? 'Sudah Diisi' : 'Belum Diisi' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right">
                                        <a href="{{ route('admin.agenda.show', $agenda) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700">
                                            <x-icon name="eye" class="h-3.5 w-3.5" />
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $daftarAgenda->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $daftarAgenda->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $daftarAgenda->total() }}</span> agenda
                    </p>
                    {{ $daftarAgenda->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
