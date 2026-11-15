<x-app-layout>
    <x-page-header
        title="Ubah Agenda Pegawai"
        description="Perbarui data agenda. Perubahan akan divalidasi terhadap agenda dan cuti pegawai."
        eyebrow="Manajemen Agenda / Ubah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.agenda.show', $agenda) }}" class="siap-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke Detail
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('agenda.partials.form', ['agenda' => $agenda, 'isAdmin' => true])
    </div>

    <div class="mt-6">
        @include('agenda.partials.dokumentasi', ['agenda' => $agenda, 'isAdmin' => true])
    </div>
</x-app-layout>

