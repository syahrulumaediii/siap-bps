<x-app-layout>
    <x-page-header
        title="Edit Kecamatan"
        description="Perbarui kode atau nama kecamatan. Kode tetap disimpan sebagai teks tiga digit."
        eyebrow="Master Data / Kecamatan / Edit"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.kecamatan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.kecamatan.partials.form', ['kecamatan' => $kecamatan])
    </div>
</x-app-layout>
