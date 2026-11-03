@php
    $tipePesan = session('success') ? 'success' : (session('warning') ? 'warning' : 'error');
@endphp

@if (session('success') || session('warning') || session('error'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 9000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @class([
            'mb-6 flex items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-sm',
            'border-emerald-200 bg-emerald-50 text-emerald-900' => $tipePesan === 'success',
            'border-amber-200 bg-amber-50 text-amber-900' => $tipePesan === 'warning',
            'border-red-200 bg-red-50 text-red-900' => $tipePesan === 'error',
        ])
        role="{{ $tipePesan === 'error' ? 'alert' : 'status' }}"
    >
        <span @class([
            'mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg',
            'bg-emerald-100 text-emerald-700' => $tipePesan === 'success',
            'bg-amber-100 text-amber-700' => $tipePesan === 'warning',
            'bg-red-100 text-red-700' => $tipePesan === 'error',
        ])>
            <x-icon :name="match ($tipePesan) {
                'success' => 'check-circle',
                'warning' => 'alert-triangle',
                default => 'alert-triangle',
            }" class="h-4 w-4" />
        </span>

        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold">
                {{ match ($tipePesan) {
                    'success' => 'Berhasil',
                    'warning' => 'Perhatian',
                    default => 'Terjadi Kesalahan',
                } }}
            </p>
            <p class="mt-0.5 text-sm leading-6">
                {{ session('success') ?? session('warning') ?? session('error') }}
            </p>
        </div>

        <button
            type="button"
            class="grid h-7 w-7 shrink-0 place-items-center rounded-lg opacity-60 transition hover:bg-black/5 hover:opacity-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-current"
            @click="show = false"
            aria-label="Tutup notifikasi"
        >
            <x-icon name="close" class="h-4 w-4" />
        </button>
    </div>
@endif
