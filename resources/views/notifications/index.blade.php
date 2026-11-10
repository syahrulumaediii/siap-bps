<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">
        <x-page-header
            title="Notifikasi Saya"
            description="Pemberitahuan perubahan status dokumen SPJ, perjalanan dinas, dan pengumuman sistem."
            eyebrow="Aplikasi / Notifikasi"
        >
            <x-slot name="actions">
                <a href="{{ route('profile.edit') }}#preferensi-notifikasi" class="sikat-btn-secondary text-xs">
                    <x-icon name="sliders" class="h-4 w-4" />
                    Preferensi Notifikasi
                </a>
                @if (auth()->user()->unreadNotifications->isNotEmpty())
                    <form action="{{ route('notifications.read-all') }}" method="POST">
                        @csrf
                        <button type="submit" class="sikat-btn-secondary text-xs">
                            <x-icon name="check-circle" class="h-4 w-4" />
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="divide-y divide-slate-100">
                @forelse ($notifications as $notification)
                    @php($isRead = $notification->read_at !== null)
                    <div class="p-4 flex items-start justify-between gap-4 {{ $isRead ? 'bg-white' : 'bg-indigo-50/40' }} hover:bg-slate-50 transition">
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-full {{ $isRead ? 'bg-slate-100 text-slate-500' : 'bg-indigo-600 text-white' }}">
                                <x-icon name="bell" class="h-4 w-4" />
                            </div>
                            <div class="space-y-1">
                                @if (! empty($notification->data['label_reminder']))
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ ($notification->data['jenis_reminder'] ?? '') === 'hari_ini' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $notification->data['label_reminder'] }}
                                    </span>
                                @elseif (($notification->data['tipe'] ?? '') === 'pengajuan_cuti')
                                    <span class="inline-flex items-center rounded-md bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                        Pengajuan Cuti
                                    </span>
                                @elseif (($notification->data['tipe'] ?? '') === 'cuti_status')
                                    @php($statusAksi = $notification->data['aksi'] ?? '')
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $statusAksi === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($statusAksi === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-700') }}">
                                        {{ $statusAksi === 'disetujui' ? 'Cuti Disetujui (ACC)' : ($statusAksi === 'ditolak' ? 'Cuti Ditolak' : 'Status Cuti') }}
                                    </span>
                                @elseif (($notification->data['tipe'] ?? '') === 'sppd_pengajuan')
                                    <span class="inline-flex items-center rounded-md bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                        Pengajuan SPPD
                                    </span>
                                @elseif (($notification->data['tipe'] ?? '') === 'sppd_status')
                                    <span class="inline-flex items-center rounded-md bg-blue-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-blue-700">
                                        Status SPPD
                                    </span>
                                @elseif (($notification->data['tipe'] ?? '') === 'agenda_changed')
                                    <span class="inline-flex items-center rounded-md bg-indigo-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                                        Agenda Kegiatan
                                    </span>
                                @endif
                                <p class="text-xs font-semibold text-slate-900">
                                    {{ $notification->data['pesan'] ?? 'Pembaruan dokumen' }}
                                </p>
                                @if (! empty($notification->data['catatan']))
                                    <p class="text-xs text-slate-600 italic bg-white p-2 rounded border border-slate-200">
                                        "{{ $notification->data['catatan'] }}"
                                    </p>
                                @endif
                                <div class="flex items-center gap-2 text-[11px] text-slate-400">
                                    <span>{{ $notification->created_at->diffForHumans() }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $notification->created_at->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if (! empty($notification->data['url']))
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="sikat-btn-primary text-xs py-1 px-3">
                                        Buka Dokumen
                                    </button>
                                </form>
                            @elseif (! $isRead)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="sikat-btn-secondary text-xs py-1 px-2.5">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center text-xs text-slate-400">
                        Belum ada notifikasi untuk Anda.
                    </div>
                @endforelse
            </div>

            @if ($notifications->hasPages())
                <div class="border-t border-slate-100 p-4">
                    {{ $notifications->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
