<x-app-layout>
    <x-page-header
        title="Ubah Data Cuti"
        description="Perbarui data cuti pegawai. Perubahan tetap melewati pemeriksaan bentrok jadwal."
        eyebrow="Data Cuti / Ubah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.cuti.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.cuti.partials.form', ['cuti' => $cuti])
    </div>
</x-app-layout>
