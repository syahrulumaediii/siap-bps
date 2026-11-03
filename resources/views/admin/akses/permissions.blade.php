<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Daftar Permission"
            description="Permission yang tersedia untuk seluruh modul SiKAT."
            eyebrow="Akses / Permission"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.roles.index') }}" class="sikat-btn-secondary">
                    <x-icon name="shield-check" class="h-4 w-4" />
                    Role & Permission
                </a>
            </x-slot>
        </x-page-header>

        @php($daftarPermission = $permissions->keyBy('name'))

        <div class="grid gap-6 xl:grid-cols-2">
            @foreach ($permissionGroups as $modul => $grup)
                <section class="sikat-card overflow-hidden">
                    <div class="sikat-card-header">
                        <div>
                            <h2 class="sikat-section-title">{{ $modul }}</h2>
                            <p class="mt-1 text-xs text-slate-500">{{ count($grup) }} permission pada modul ini.</p>
                        </div>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @foreach ($grup as $name => $metadata)
                            @php($permission = $daftarPermission->get($name))
                            <div class="px-5 py-4">
                                <p class="text-sm font-semibold text-slate-800">{{ $metadata['label'] }}</p>
                                <p class="mt-0.5 font-mono text-[10px] text-slate-400">{{ $name }}</p>
                                <p class="mt-1 text-xs leading-5 text-slate-500">{{ $metadata['description'] }}</p>
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @if ($permission?->roles->isNotEmpty())
                                        @foreach ($permission->roles as $role)
                                            <span class="sikat-badge bg-slate-100 text-slate-600">{{ $role->label }}</span>
                                        @endforeach
                                    @else
                                        <span class="sikat-badge bg-slate-100 text-slate-500">Belum ada role</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
