<x-app-layout>
    <x-page-header
        title="Tambah Tim"
        description="Tambahkan tim baru beserta warna identitas yang akan dipakai pada kalender kegiatan."
        eyebrow="Master Data / Tim / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.tim.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.tim.partials.form', ['tim' => null])
    </div>
</x-app-layout>
