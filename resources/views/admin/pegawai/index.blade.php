<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Master Pegawai"
            description="Kelola akun pegawai, penempatan tim, status akun, dan reset kata sandi."
            eyebrow="Master Data / Pegawai"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.pegawai.create') }}" class="sikat-btn-primary">
                    <x-icon name="plus" class="h-4 w-4" />
                    Tambah Pegawai
                </a>
            </x-slot>
        </x-page-header>

        <section class="sikat-card overflow-hidden">
            <div class="border-b border-slate-100 p-4 sm:p-5">
                <form method="GET" action="{{ route('admin.pegawai.index') }}" class="flex flex-col gap-3 2xl:flex-row 2xl:items-end">
                    <div class="grid flex-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5">
                        <div>
                            <x-input-label for="cari" value="Cari pegawai" />
                            <div class="relative mt-2">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <x-icon name="search" class="h-4 w-4" />
                                </span>
                                <x-text-input id="cari" name="cari" type="search" :value="$search" class="pl-10" placeholder="NIP, nama, jabatan..." />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="filter-tim" value="Tim" />
                            <x-select-input id="filter-tim" name="tim" class="mt-2">
                                <option value="">Semua tim</option>
                                @foreach ($daftarTim as $timOption)
                                    <option value="{{ $timOption->id }}" @selected($timId === $timOption->id)>{{ $timOption->nama }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-status-kepegawaian" value="Status kepegawaian" />
                            <x-select-input id="filter-status-kepegawaian" name="status_kepegawaian" class="mt-2">
                                <option value="">Semua status</option>
                                <option value="PNS" @selected($statusKepegawaian === 'PNS')>PNS</option>
                                <option value="PPPK" @selected($statusKepegawaian === 'PPPK')>PPPK</option>
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-role" value="Role" />
                            <x-select-input id="filter-role" name="role" class="mt-2">
                                <option value="">Semua role</option>
                                @foreach (\App\Enums\Role::cases() as $roleOption)
                                    <option value="{{ $roleOption->value }}" @selected($role === $roleOption->value)>{{ $roleOption->label() }}</option>
                                @endforeach
                            </x-select-input>
                        </div>

                        <div>
                            <x-input-label for="filter-status-akun" value="Status akun" />
                            <x-select-input id="filter-status-akun" name="status_akun" class="mt-2">
                                <option value="">Semua status</option>
                                <option value="aktif" @selected($statusAkun === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected($statusAkun === 'nonaktif')>Nonaktif</option>
                            </x-select-input>
                        </div>
                    </div>

                    <div class="flex shrink-0 gap-2">
                        <button type="submit" class="sikat-btn-primary">
                            <x-icon name="filter" class="h-4 w-4" />
                            Terapkan
                        </button>
                        @if ($search !== '' || $timId > 0 || $statusKepegawaian !== '' || $role !== '' || $statusAkun !== '')
                            <a href="{{ route('admin.pegawai.index') }}" class="sikat-btn-secondary" title="Atur ulang filter">
                                <x-icon name="refresh-cw" class="h-4 w-4" />
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($pegawai->isEmpty())
                <x-empty-state
                    title="Data pegawai tidak ditemukan"
                    description="Ubah kata kunci atau filter pencarian untuk menemukan data pegawai."
                    icon="users"
                >
                    @if ($search === '' && $timId === 0 && $statusKepegawaian === '' && $role === '' && $statusAkun === '')
                        <a href="{{ route('admin.pegawai.create') }}" class="sikat-btn-primary">
                            <x-icon name="plus" class="h-4 w-4" />
                            Tambah Pegawai
                        </a>
                    @else
                        <a href="{{ route('admin.pegawai.index') }}" class="sikat-btn-secondary">Atur Ulang Filter</a>
                    @endif
                </x-empty-state>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-[1280px] w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                                <th class="px-5 py-3.5">NIP</th>
                                <th class="px-5 py-3.5">Nama</th>
                                <th class="px-5 py-3.5">Jabatan</th>
                                <th class="px-5 py-3.5">Golongan</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Tim</th>
                                <th class="px-5 py-3.5">Role</th>
                                <th class="px-5 py-3.5">Akun</th>
                                <th class="sticky right-0 z-20 border-l border-slate-200/70 bg-slate-50 px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($pegawai as $item)
                                @php($isSelf = $item->is(auth()->user()))
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="font-mono text-[11px] font-semibold text-slate-600">{{ $item->nip }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex min-w-[220px] items-center gap-3">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-slate-100 text-[11px] font-bold text-slate-600">
                                                {{ $item->initials() }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-slate-900">{{ $item->name }}</p>
                                                <p class="mt-0.5 truncate text-[11px] text-slate-400">{{ $item->unit_kerja ?? 'Unit kerja belum diisi' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-w-[220px] px-5 py-4 text-xs leading-5 text-slate-600">{{ $item->jabatan ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-xs font-medium text-slate-600">{{ $item->golongan ?? '—' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($item->status_kepegawaian === 'PNS')
                                            <span class="sikat-badge bg-blue-50 text-blue-700">{{ $item->status_kepegawaian }}</span>
                                        @elseif ($item->status_kepegawaian === 'PPPK')
                                            <span class="sikat-badge bg-violet-50 text-violet-700">{{ $item->status_kepegawaian }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($item->tim)
                                            <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-600">
                                                <span class="h-2 w-2 rounded-full" style="background-color: {{ $item->tim->warna }}"></span>
                                                {{ $item->tim->nama }}
                                            </span>
                                        @else
                                            <span class="text-xs text-slate-400">Belum ditentukan</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span @class([
                                            'sikat-badge',
                                            'bg-violet-50 text-violet-700' => $item->isAdmin(),
                                            'bg-slate-100 text-slate-600' => ! $item->isAdmin(),
                                        ])>{{ $item->role->label() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span @class([
                                            'sikat-badge',
                                            'bg-emerald-50 text-emerald-700' => $item->is_active,
                                            'bg-slate-100 text-slate-500' => ! $item->is_active,
                                        ])>
                                            <span @class(['h-1.5 w-1.5 rounded-full', 'bg-emerald-500' => $item->is_active, 'bg-slate-400' => ! $item->is_active])></span>
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="sticky right-0 z-10 border-l border-slate-100 bg-white px-5 py-4 shadow-[-10px_0_15px_-15px_rgba(15,23,42,0.35)]">
                                        <div class="flex items-center justify-end gap-1.5">
                                            <a href="{{ route('admin.pegawai.edit', $item) }}" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-xs font-semibold text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700" title="Edit data pegawai">
                                                <x-icon name="pencil" class="h-3.5 w-3.5" />
                                                Edit
                                            </a>

                                            @if ($isSelf)
                                                <span class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-400" title="Akun yang sedang login tidak dapat dinonaktifkan." aria-label="Akun yang sedang login tidak dapat dinonaktifkan.">
                                                    <x-icon name="power" class="h-3.5 w-3.5" />
                                                </span>
                                            @else
                                                <form method="POST" action="{{ route('admin.pegawai.toggle-status', $item) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" @class([
                                                        'grid h-8 w-8 place-items-center rounded-lg border transition',
                                                        'border-amber-200 bg-white text-amber-700 hover:bg-amber-50' => $item->is_active,
                                                        'border-emerald-200 bg-white text-emerald-700 hover:bg-emerald-50' => ! $item->is_active,
                                                    ]) title="{{ $item->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}" aria-label="{{ $item->is_active ? 'Nonaktifkan akun '.$item->name : 'Aktifkan akun '.$item->name }}">
                                                        <x-icon name="power" class="h-3.5 w-3.5" />
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.pegawai.reset-password', $item) }}" onsubmit="return confirm('Reset kata sandi {{ addslashes($item->name) }} ke NIP?');">
                                                    @csrf
                                                    <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-700" title="Reset kata sandi ke NIP" aria-label="Reset kata sandi {{ $item->name }} ke NIP">
                                                        <x-icon name="key" class="h-3.5 w-3.5" />
                                                    </button>
                                                </form>

                                                <x-confirm-delete
                                                    :action="route('admin.pegawai.destroy', $item)"
                                                    :title="'Hapus akun '.$item->name.'?'"
                                                    message="Akun pegawai akan dihapus dari daftar aktif menggunakan soft delete. Riwayat data tetap tersimpan."
                                                    label=""
                                                />
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-xs text-slate-500">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $pegawai->firstItem() }}</span>–<span class="font-semibold text-slate-700">{{ $pegawai->lastItem() }}</span>
                        dari <span class="font-semibold text-slate-700">{{ $pegawai->total() }}</span> pegawai
                    </p>
                    {{ $pegawai->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
