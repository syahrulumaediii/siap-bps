<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Audit Log"
            description="Riwayat perubahan data, tindakan persetujuan, dan aktivitas penting aplikasi."
            eyebrow="Akses / Audit"
        />

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.audit.index') }}" class="grid gap-3 lg:grid-cols-6 lg:items-end">
                    <div>
                        <x-input-label for="modul" value="Modul" />
                        <x-select-input id="modul" name="modul" class="mt-2">
                            <option value="">Semua modul</option>
                            @foreach ($daftarModul as $itemModul)
                                <option value="{{ $itemModul }}" @selected($modul === $itemModul)>{{ ucfirst($itemModul) }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="aksi" value="Aksi" />
                        <x-select-input id="aksi" name="aksi" class="mt-2">
                            <option value="">Semua aksi</option>
                            @foreach ($daftarAksi as $itemAksi)
                                <option value="{{ $itemAksi }}" @selected($aksi === $itemAksi)>{{ ucfirst($itemAksi) }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="user_id" value="Pengguna" />
                        <x-select-input id="user_id" name="user_id" class="mt-2">
                            <option value="">Semua pengguna</option>
                            @foreach ($daftarPengguna as $pengguna)
                                <option value="{{ $pengguna->id }}" @selected((int) $userId === $pengguna->id)>{{ $pengguna->name }}</option>
                            @endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="dari" value="Dari tanggal" />
                        <x-text-input id="dari" name="dari" type="date" class="mt-2" :value="$dari" />
                    </div>
                    <div>
                        <x-input-label for="sampai" value="Sampai tanggal" />
                        <x-text-input id="sampai" name="sampai" type="date" class="mt-2" :value="$sampai" />
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="sikat-btn-primary flex-1 justify-center">Terapkan</button>
                        @if ($modul !== '' || $aksi !== '' || $userId > 0 || $dari !== null || $sampai !== null)
                            <a href="{{ route('admin.audit.index') }}" class="sikat-btn-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($audit->isEmpty())
                <x-empty-state title="Belum ada audit log" description="Audit log akan muncul setelah ada perubahan data atau tindakan pengguna." icon="file-text" />
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[1100px] text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Waktu</th>
                                <th class="px-5 py-3">Pengguna</th>
                                <th class="px-5 py-3">Modul</th>
                                <th class="px-5 py-3">Aksi</th>
                                <th class="px-5 py-3">Objek</th>
                                <th class="px-5 py-3">IP</th>
                                <th class="px-5 py-3">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($audit as $item)
                                <tr class="align-top transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">{{ $item->created_at?->translatedFormat('d M Y, H:i:s') }}</td>
                                    <td class="px-5 py-3 text-xs text-slate-700">{{ $item->user?->name ?? 'Sistem' }}<br><span class="text-[10px] text-slate-400">{{ $item->user?->nip }}</span></td>
                                    <td class="px-5 py-3 text-xs font-semibold text-slate-700">{{ $item->modul }}</td>
                                    <td class="px-5 py-3"><span class="sikat-badge bg-slate-100 text-slate-600">{{ $item->aksi }}</span></td>
                                    <td class="px-5 py-3 text-xs text-slate-500">
                                        {{ class_basename((string) $item->model_type) }}
                                        @if ($item->model_id)
                                            #{{ $item->model_id }}
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 font-mono text-[10px] text-slate-400">{{ $item->ip_address ?? '—' }}</td>
                                    <td class="px-5 py-3">
                                        <details class="text-xs">
                                            <summary class="cursor-pointer font-semibold text-brand-700">Lihat JSON</summary>
                                            <div class="mt-2 grid gap-2">
                                                @if ($item->nilai_lama)
                                                    <pre class="max-h-40 overflow-auto rounded-lg bg-slate-950 p-2 text-[10px] leading-4 text-slate-200">{{ json_encode($item->nilai_lama, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                                @if ($item->nilai_baru)
                                                    <pre class="max-h-40 overflow-auto rounded-lg bg-slate-950 p-2 text-[10px] leading-4 text-slate-200">{{ json_encode($item->nilai_baru, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                @endif
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $audit->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
