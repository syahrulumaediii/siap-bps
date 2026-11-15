<x-app-layout>
    <x-page-header
        title="Tambah Agenda Pegawai"
        description="Catat kegiatan atau perjalanan dinas. Sistem akan memeriksa bentrok agenda dan cuti secara otomatis."
        eyebrow="Manajemen Agenda / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.agenda.index') }}" class="siap-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('agenda.partials.form', ['agenda' => null, 'isAdmin' => true])
    </div>
</x-app-layout>

