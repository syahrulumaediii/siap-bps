<x-app-layout>
    <x-page-header
        title="Edit Jenis Kepentingan"
        description="Perbarui nama atau status aktif jenis kepentingan."
        eyebrow="Master Data / Jenis Kepentingan / Edit"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.jenis-kepentingan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.jenis-kepentingan.partials.form', ['jenisKepentingan' => $jenisKepentingan])
    </div>
</x-app-layout>
