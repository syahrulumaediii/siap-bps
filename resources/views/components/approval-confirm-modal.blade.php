@props([
    'id' => 'approval-modal',
    'action',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin memproses tindakan persetujuan ini?',
    'triggerLabel' => 'Tindakan',
    'triggerClass' => 'sikat-btn-primary',
    'confirmLabel' => 'Konfirmasi',
    'confirmClass' => 'sikat-btn-primary',
    'icon' => 'check',
    'requireNote' => false,
    'noteLabel' => 'Catatan',
    'notePlaceholder' => 'Tuliskan catatan di sini...',
])

<div x-data="{ open: false }">
    <button
        type="button"
        x-on:click="open = true; $nextTick(() => { const input = $refs.catatanInput; if (input) input.focus(); })"
        class="inline-flex w-full items-center justify-center gap-2 {{ $triggerClass }}"
    >
        <x-icon :name="$icon" class="h-4 w-4 shrink-0" />
        <span>{{ $triggerLabel }}</span>
    </button>

    <template x-teleport="body">
        <div
            x-cloak
            x-show="open"
            x-transition.opacity
            class="fixed inset-0 z-[80] flex items-end justify-center bg-slate-950/60 p-4 backdrop-blur-sm sm:items-center"
            x-on:keydown.escape.window="open = false"
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $id }}-title"
        >
            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-3 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-on:click.outside="open = false"
                class="w-full max-w-lg rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-7"
            >
                <form method="POST" action="{{ $action }}">
                    @csrf

                    <div class="flex items-start gap-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 ring-1 ring-brand-100">
                            <x-icon :name="$icon" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <h2 id="{{ $id }}-title" class="text-base font-bold text-slate-950">{{ $title }}</h2>
                            <p class="mt-1 text-xs leading-5 text-slate-500">{{ $message }}</p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="{{ $id }}-catatan" class="block text-xs font-semibold uppercase tracking-wider text-slate-700">
                            {{ $noteLabel }}
                            @if ($requireNote)
                                <span class="text-red-500">*</span>
                            @else
                                <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                            @endif
                        </label>
                        <textarea
                            x-ref="catatanInput"
                            id="{{ $id }}-catatan"
                            name="catatan"
                            rows="3"
                            maxlength="2000"
                            @if ($requireNote) required @endif
                            placeholder="{{ $notePlaceholder }}"
                            class="mt-1.5 block w-full rounded-xl border-slate-200 text-xs shadow-sm transition placeholder:text-slate-400 focus:border-brand-500 focus:ring-4 focus:ring-brand-500/15"
                        ></textarea>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            class="sikat-btn-secondary"
                            x-on:click="open = false"
                        >Batal</button>

                        <button
                            type="submit"
                            class="{{ $confirmClass }}"
                        >
                            <x-icon :name="$icon" class="h-4 w-4" />
                            {{ $confirmLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
