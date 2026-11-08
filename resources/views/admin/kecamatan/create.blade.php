<x-app-layout>
    <x-page-header
        title="Tambah Kecamatan"
        description="Tambahkan kecamatan tujuan perjalanan dinas beserta kode tiga digit dan standar rate transport PP."
        eyebrow="Master Data / Kecamatan / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.kecamatan.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.kecamatan.partials.form', ['kecamatan' => null])
    </div>
</x-app-layout>
