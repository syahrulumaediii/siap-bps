<x-app-layout>
    <x-page-header
        title="{{ $isAdmin ? 'Tambah Agenda Pegawai' : 'Tambah Agenda' }}"
        description="Catat kegiatan atau perjalanan dinas. Sistem akan memeriksa bentrok agenda dan cuti secara otomatis."
        eyebrow="{{ $isAdmin ? 'Manajemen Agenda / Tambah' : 'Agenda Saya / Tambah' }}"
    >
        <x-slot name="actions">
            <a href="{{ route($isAdmin ? 'admin.agenda.index' : 'agenda.index') }}" class="siap-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('pegawai.agenda.partials.form', ['agenda' => null])
    </div>
</x-app-layout>
