<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Dashboard Pimpinan"
            description="Pantau agenda, cuti, dan dokumen yang membutuhkan verifikasi atau persetujuan pimpinan."
            eyebrow="Pimpinan / Dashboard"
        />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <section class="siap-card p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Agenda hari ini</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($agendaHariIni, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Agenda yang berlangsung hari ini.</p>
            </section>
            <section class="siap-card p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pegawai cuti</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900">{{ number_format($sedangCuti, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Pegawai yang sedang cuti hari ini.</p>
            </section>
            <section class="siap-card p-5">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Menunggu tindakan</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight text-amber-600">{{ number_format($menungguPersetujuan, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">Riwayat status diajukan/diperiksa.</p>
            </section>
        </div>

        <section class="siap-card overflow-hidden">
            <div class="siap-card-header">
                <div>
                    <h2 class="siap-section-title">Aktivitas Persetujuan Terbaru</h2>
                    <p class="mt-1 text-xs text-slate-500">Delapan riwayat tindakan terakhir.</p>
                </div>
                <a href="{{ route('pimpinan.persetujuan.index') }}" class="siap-btn-secondary">
                    <x-icon name="clipboard-list" class="h-4 w-4" />
                    Lihat Semua
                </a>
            </div>

            @if ($riwayatTerbaru->isEmpty())
                <x-empty-state title="Belum ada aktivitas" description="Riwayat persetujuan akan tampil setelah dokumen diajukan." icon="clipboard-list" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Modul</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($riwayatTerbaru as $item)
                                <tr>
                                    <td class="px-5 py-3 text-xs text-slate-500">{{ $item->acted_at?->translatedFormat('d M Y, H:i') ?? $item->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="px-5 py-3 text-xs font-semibold text-slate-700">{{ ucfirst($item->modul) }} #{{ $item->reference_id }}</td>
                                    <td class="px-5 py-3"><x-status-badge :status="$item->status" /></td>
                                    <td class="px-5 py-3 text-xs text-slate-600">{{ $item->actedBy?->name ?? 'Sistem' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
