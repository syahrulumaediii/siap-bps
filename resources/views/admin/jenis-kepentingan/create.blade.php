<x-app-layout>
    <x-page-header
        title="Tambah Jenis Kepentingan"
        description="Tambahkan kategori kepentingan untuk kegiatan dan perjalanan dinas."
        eyebrow="Master Data / Jenis Kepentingan / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.jenis-kepentingan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.jenis-kepentingan.partials.form', ['jenisKepentingan' => null])
    </div>
</x-app-layout>
