<x-app-layout>
    <x-page-header
        title="Tambah Pegawai"
        description="Buat akun pegawai baru. Kata sandi awal akan otomatis menggunakan &quot;password&quot; dan disimpan dalam bentuk hash."
        eyebrow="Master Data / Pegawai / Tambah"
    >
        <x-slot name="actions">
            <a href="{{ route('admin.pegawai.index') }}" class="siap-btn-secondary">
                <x-icon name="arrow-left" class="h-4 w-4" />
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="mt-6">
        @include('admin.pegawai.partials.form', ['pegawai' => null, 'isSelf' => false])
    </div>
</x-app-layout>
