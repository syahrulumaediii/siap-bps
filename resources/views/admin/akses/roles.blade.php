<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Role & Permission"
            description="Atur permission untuk setiap role. Administrator utama memiliki akses penuh dan tidak dapat diubah."
            eyebrow="Akses / Role"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.permissions.index') }}" class="sikat-btn-secondary">
                    <x-icon name="key" class="h-4 w-4" />
                    Daftar Permission
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <div class="grid gap-6">
            @foreach ($roles as $role)
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">{{ $role->label }}</h2>
                            <p class="mt-1 text-xs text-slate-500">{{ $role->description }}</p>
                        </div>
                        <span class="sikat-badge bg-slate-100 text-slate-600">{{ $role->permissions->count() }} permission</span>
                    </div>

                    <form method="POST" action="{{ route('admin.roles.permissions.update', $role) }}" class="p-5 sm:p-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-5">
                            @foreach ($permissionGroups as $modul => $permissions)
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">{{ $modul }}</p>
                                    <div class="mt-2 grid gap-2 sm:grid-cols-2 xl:grid-cols-3">
                                        @foreach ($permissions as $name => $metadata)
                                            <label class="flex items-start gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700">
                                                <input
                                                    type="checkbox"
                                                    name="permissions[]"
                                                    value="{{ $name }}"
                                                    class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand-600"
                                                    @checked($role->permissions->contains('name', $name))
                                                    @disabled($role->name === 'admin')
                                                >
                                                <span>
                                                    <span class="block font-semibold">{{ $metadata['label'] }}</span>
                                                    <span class="mt-0.5 block font-mono text-[10px] text-slate-400">{{ $name }}</span>
                                                </span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($role->name !== 'admin')
                            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
                                <button type="submit" class="sikat-btn-primary">
                                    <x-icon name="check" class="h-4 w-4" />
                                    Simpan Permission
                                </button>
                            </div>
                        @else
                            <p class="mt-5 rounded-xl bg-amber-50 px-4 py-3 text-xs leading-5 text-amber-800">
                                Administrator utama selalu memiliki seluruh permission. Role ini tidak dapat diubah dari halaman ini.
                            </p>
                        @endif
                    </form>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
