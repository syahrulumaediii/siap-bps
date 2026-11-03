<x-app-layout>
    <x-page-header
        title="Tambah Kegiatan"
        description="Tambahkan kegiatan baru, tentukan tim dan ketua pelaksana, serta atur periode pelaksanaannya."
        eyebrow="Master Data / Kegiatan / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.kegiatan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.kegiatan.partials.form', ['kegiatan' => null])
    </div>
</x-app-layout>
