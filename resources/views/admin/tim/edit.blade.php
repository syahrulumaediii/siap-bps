<x-app-layout>
    <x-page-header
        title="Edit Tim"
        description="Perbarui identitas tim. Perubahan warna akan menjadi warna default kegiatan baru pada tahap berikutnya."
        eyebrow="Master Data / Tim / Edit"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.tim.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.tim.partials.form', ['tim' => $tim])
    </div>
</x-app-layout>
