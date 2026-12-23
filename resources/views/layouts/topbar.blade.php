@php
    $pengguna = auth()->user();
@endphp

<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/85 backdrop-blur-xl">
    <div class="flex h-[72px] items-center gap-3 px-4 sm:px-6 lg:px-8">
        <button
            type="button"
            class="-ml-1 grid h-10 w-10 shrink-0 place-items-center rounded-xl text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30 lg:hidden"
            x-on:click="sidebarOpen = true"
            aria-label="Buka menu navigasi"
            aria-controls="sidebar"
        >
            <x-icon name="menu" class="h-5 w-5" />
        </button>

        <div class="min-w-0 lg:hidden">
            <x-brand-logo compact />
        </div>

        <div class="hidden min-w-0 lg:block">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-slate-400">BPS Kabupaten Cirebon</p>
            <p class="mt-1 truncate text-sm font-semibold text-slate-700">Ruang kerja SIAP-BPS</p>
        </div>

        <div class="ml-auto flex min-w-0 items-center gap-2 sm:gap-3">
            @php
                $adaKepalaTim = \App\Models\Tim::query()->whereNotNull('kepala_tim_id')->exists();
                $isCurrentKepalaTim = $pengguna->isKepalaTim();
            @endphp
            <div class="hidden items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 md:flex" title="Shortcut Ganti Akun Cepat">
                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="role" value="admin">
                    <button
                        type="submit"
                        class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition {{ $pengguna->isAdmin() ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}"
                    >
                        Admin
                    </button>
                </form>
                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="role" value="pegawai">
                    <button
                        type="submit"
                        class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition {{ ($pengguna->isPegawai() && ! $isCurrentKepalaTim) ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}"
                    >
                        Pegawai
                    </button>
                </form>
                @if ($adaKepalaTim)
                    <form method="POST" action="{{ route('login.quick') }}">
                        @csrf
                        <input type="hidden" name="role" value="kepala_tim">
                        <button
                            type="submit"
                            class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition {{ $isCurrentKepalaTim ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}"
                        >
                            Kepala Tim
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('login.quick') }}">
                    @csrf
                    <input type="hidden" name="role" value="pimpinan">
                    <button
                        type="submit"
                        class="rounded-lg px-2.5 py-1 text-[11px] font-semibold transition {{ $pengguna->isPimpinan() ? 'bg-brand-600 text-white shadow-sm' : 'text-slate-600 hover:bg-white hover:text-slate-900' }}"
                    >
                        Pimpinan
                    </button>
                </form>
            </div>

            <div class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-medium text-slate-600 shadow-sm xl:flex">
                <x-icon name="calendar" class="h-4 w-4 text-brand-600" />
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>

            {{-- Dropdown Notifikasi --}}
            @php
                if ($pengguna->hasRole(\App\Enums\Role::Pegawai)) {
                    \App\Services\AgendaReminderService::sinkronkanNotifikasiPegawai($pengguna);
                }
                $unreadCount = $pengguna->unreadNotifications()->count();
                $recentNotifications = $pengguna->notifications()->latest()->take(5)->get();
            @endphp
            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
                <button
                    type="button"
                    @click="open = ! open"
                    class="relative grid h-9 w-9 place-items-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-indigo-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30"
                    title="Notifikasi Saya"
                    aria-label="Notifikasi"
                >
                    <x-icon name="bell" class="h-4 w-4" />
                    @if ($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-600 px-1 text-[10px] font-bold text-white shadow">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </button>

                <div
                    x-show="open"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/10 z-50 overflow-hidden"
                >
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3 bg-slate-50/75">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-slate-900">Notifikasi</span>
                            @if ($unreadCount > 0)
                                <span class="rounded-full bg-rose-100 px-1.5 py-0.5 text-[10px] font-bold text-rose-700">
                                    {{ $unreadCount }} Baru
                                </span>
                            @endif
                        </div>
                        @if ($unreadCount > 0)
                            <form action="{{ route('notifications.read-all') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-[11px] font-semibold text-brand-600 hover:text-brand-800">
                                    Tandai semua dibaca
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                        @forelse ($recentNotifications as $notif)
                            @php
                                $isUnread = $notif->unread();
                                $pesan = $notif->data['pesan'] ?? 'Notifikasi aktivitas baru.';
                                $labelReminder = $notif->data['label_reminder'] ?? null;
                                $jenisReminder = $notif->data['jenis_reminder'] ?? null;
                                $waktu = $notif->created_at->diffForHumans();
                            @endphp
                            <div class="p-3 hover:bg-slate-50 transition {{ $isUnread ? 'bg-indigo-50/40' : '' }}">
                                <div class="flex items-start justify-between gap-2">
                                    <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="inline flex-1">
                                        @csrf
                                        <button type="submit" class="text-left group block w-full">
                                            @if ($labelReminder)
                                                <span class="mb-1 inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $jenisReminder === 'hari_ini' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800' }}">
                                                    {{ $labelReminder }}
                                                </span>
                                            @elseif (($notif->data['tipe'] ?? '') === 'pengajuan_cuti')
                                                <span class="mb-1 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                                    Pengajuan Cuti
                                                </span>
                                            @elseif (($notif->data['tipe'] ?? '') === 'cuti_status')
                                                @php($statusAksi = $notif->data['aksi'] ?? '')
                                                <span class="mb-1 inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider {{ $statusAksi === 'disetujui' ? 'bg-emerald-100 text-emerald-800' : ($statusAksi === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-700') }}">
                                                    {{ $statusAksi === 'disetujui' ? 'Cuti Disetujui (ACC)' : ($statusAksi === 'ditolak' ? 'Cuti Ditolak' : 'Status Cuti') }}
                                                </span>
                                            @elseif (($notif->data['tipe'] ?? '') === 'sppd_pengajuan')
                                                <span class="mb-1 inline-flex items-center gap-1 rounded-md bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-amber-800">
                                                    Pengajuan SPPD
                                                </span>
                                            @elseif (($notif->data['tipe'] ?? '') === 'sppd_status')
                                                <span class="mb-1 inline-flex items-center gap-1 rounded-md bg-blue-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-blue-700">
                                                    Status SPPD
                                                </span>
                                            @elseif (($notif->data['tipe'] ?? '') === 'agenda_changed')
                                                <span class="mb-1 inline-flex items-center gap-1 rounded-md bg-indigo-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-indigo-700">
                                                    Agenda Kegiatan
                                                </span>
                                            @endif
                                            <p class="text-xs text-slate-800 group-hover:text-brand-700 {{ $isUnread ? 'font-semibold' : '' }}">
                                                {{ $pesan }}
                                            </p>
                                            <span class="text-[10px] text-slate-400 mt-1 block">{{ $waktu }}</span>
                                        </button>
                                    </form>
                                    @if ($isUnread)
                                        <span class="h-2 w-2 rounded-full bg-brand-600 shrink-0 mt-1.5" title="Belum dibaca"></span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">
                                Tidak ada notifikasi saat ini.
                            </div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-100 bg-slate-50 p-2 text-center">
                        <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-brand-600 hover:text-brand-800 block py-1">
                            Lihat Semua Notifikasi &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="hidden h-7 w-px bg-slate-200 sm:block" aria-hidden="true"></div>

            {{-- Dropdown Profil & Logout --}}
            <div class="relative" x-data="{ openProfile: false }" @click.outside="openProfile = false" @close.stop="openProfile = false">
                <button
                    type="button"
                    @click="openProfile = ! openProfile"
                    class="group flex min-w-0 items-center gap-2.5 rounded-xl p-1.5 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/30 sm:pr-2.5"
                    :class="openProfile ? 'bg-slate-100' : ''"
                    title="Menu Profil & Akun"
                    aria-label="Menu Profil"
                    :aria-expanded="openProfile"
                >
                    @if ($pengguna->avatarUrl())
                        <img
                            src="{{ $pengguna->avatarUrl() }}"
                            alt="Foto profil {{ $pengguna->name }}"
                            class="h-9 w-9 shrink-0 rounded-xl object-cover shadow-sm ring-1 ring-slate-200/80"
                        >
                    @else
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-gradient-to-br from-brand-500 to-brand-700 text-xs font-bold text-white shadow-sm shadow-brand-600/20">
                            {{ $pengguna->initials() }}
                        </span>
                    @endif

                    <span class="hidden min-w-0 text-left md:block">
                        <span class="block max-w-[160px] truncate text-xs font-semibold text-slate-800 group-hover:text-brand-700">{{ $pengguna->name }}</span>
                        <span class="mt-0.5 block text-[10px] font-medium text-slate-500">
                            @if ($pengguna->isKepalaTim())
                                Kepala Tim ({{ $pengguna->timDipimpinPertama()?->nama }})
                            @else
                                {{ $pengguna->role->label() }}
                            @endif
                        </span>
                    </span>

                    <x-icon
                        name="chevron-down"
                        class="hidden h-4 w-4 shrink-0 text-slate-400 transition duration-200 group-hover:text-brand-600 md:block"
                        x-bind:class="openProfile ? 'rotate-180 text-brand-600' : ''"
                    />
                </button>

                <div
                    x-show="openProfile"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-75"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 z-50 mt-2 w-64 overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-900/10"
                >
                    <div class="border-b border-slate-100 bg-slate-50/75 px-4 py-3.5">
                        <p class="truncate text-xs font-bold text-slate-900">{{ $pengguna->name }}</p>
                        @if ($pengguna->email)
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $pengguna->email }}</p>
                        @endif
                        <span class="mt-2 inline-flex items-center rounded-md bg-brand-50 px-2 py-0.5 text-[10px] font-bold text-brand-700 ring-1 ring-inset ring-brand-600/20">
                            {{ $pengguna->role->label() }}
                        </span>
                    </div>

                    <div class="p-1.5">
                        <a
                            href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold transition {{ request()->routeIs('profile.edit') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                        >
                            <x-icon name="user" class="h-4 w-4 text-slate-400" />
                            <span>Profil Saya</span>
                        </a>
                    </div>

                    <div class="border-t border-slate-100 p-1.5">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="flex w-full items-center gap-2.5 rounded-xl px-3 py-2.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50 hover:text-rose-700 focus:outline-none"
                            >
                                <x-icon name="logout" class="h-4 w-4" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
