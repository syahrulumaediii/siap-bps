<x-app-layout>
    <x-page-header
        title="Edit Kegiatan"
        description="Perbarui informasi kegiatan, periode pelaksanaan, warna kalender, dan status aktifnya."
        eyebrow="Master Data / Kegiatan / Edit"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.kegiatan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.kegiatan.partials.form', ['kegiatan' => $kegiatan])
    </div>
</x-app-layout>
