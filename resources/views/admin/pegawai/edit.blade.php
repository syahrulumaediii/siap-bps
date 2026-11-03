<x-app-layout>
    <x-page-header
        title="Edit Pegawai"
        description="Perbarui data kepegawaian, penempatan tim, dan hak akses akun pegawai."
        eyebrow="Master Data / Pegawai / Edit"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.pegawai.index') }}" class="sikat-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.pegawai.partials.form', ['pegawai' => $pegawai, 'isSelf' => $isSelf])
    </div>
</x-app-layout>
