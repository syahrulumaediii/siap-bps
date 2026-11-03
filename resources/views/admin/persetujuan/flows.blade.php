<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Alur Persetujuan"
            description="Atur tahapan verifikasi dan persetujuan dokumen."
            eyebrow="Akses / Persetujuan"
        />

        <x-form-errors />

        <div class="grid gap-5">
            @forelse ($flows as $flow)
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">{{ $flow->nama }}</h2>
                            <p class="mt-1 text-xs text-slate-500">Modul {{ $flow->modul }} · {{ $flow->steps->count() }} tahap</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span @class([
                                'sikat-badge',
                                'bg-emerald-50 text-emerald-700' => $flow->is_active,
                                'bg-slate-100 text-slate-500' => ! $flow->is_active,
                            ])>{{ $flow->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            <a href="{{ route('admin.persetujuan.flows.edit', $flow) }}" class="sikat-btn-secondary !px-3 !py-1.5 text-[11px]">
                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                Ubah
                            </a>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[680px] text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                                <tr>
                                    <th class="px-5 py-3">Urutan</th>
                                    <th class="px-5 py-3">Tahap</th>
                                    <th class="px-5 py-3">Role Penyetuju</th>
                                    <th class="px-5 py-3">Wajib</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($flow->steps as $step)
                                    <tr>
                                        <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $step->urutan }}</td>
                                        <td class="px-5 py-3 text-xs font-semibold text-slate-700">{{ $step->nama_tahap }}</td>
                                        <td class="px-5 py-3 text-xs text-slate-600">{{ $step->role_penyetuju->label() }}</td>
                                        <td class="px-5 py-3 text-xs text-slate-600">{{ $step->is_required ? 'Ya' : 'Tidak' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <x-empty-state title="Belum ada alur" description="Alur persetujuan belum dikonfigurasi." icon="clipboard-list" />
            @endforelse
        </div>
    </div>
</x-app-layout>
