<x-app-layout>
    <x-page-header
        title="Tambah Data Cuti"
        description="Catat cuti pegawai. Sistem akan memeriksa bentrok dengan agenda dan cuti lain."
        eyebrow="Data Cuti / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.cuti.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.cuti.partials.form', ['cuti' => null])
    </div>
</x-app-layout>
