<x-app-layout>
    <x-page-header
        title="Ubah Agenda"
        description="Perbarui data agenda. Perubahan akan divalidasi terhadap agenda dan cuti pegawai."
        eyebrow="{{ $isAdmin ? 'Manajemen Agenda / Ubah' : 'Agenda Saya / Ubah' }}"
    >
        <x-slot name="actions">
            <a href="{{ route($isAdmin ? 'admin.agenda.show' : 'agenda.show', $agenda) }}" class="siap-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali ke Detail
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('pegawai.agenda.partials.form', ['agenda' => $agenda])
    </div>

    <div class="mt-6">
        @include('pegawai.agenda.partials.dokumentasi', ['agenda' => $agenda])
    </div>
</x-app-layout>
