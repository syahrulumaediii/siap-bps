@props([
    'action',
    'title' => 'Hapus data ini?',
    'message' => 'Tindakan ini tidak dapat dibatalkan.',
    'disabled' => false,
    'reason' => null,
    'label' => 'Hapus',
])

<div x-data="{ open: false }">
    @if ($disabled)
        <span
            @class([
                'inline-flex h-8 cursor-not-allowed items-center justify-center rounded-lg text-xs font-semibold text-slate-300',
                'w-8 border border-slate-200 bg-slate-50' => $label === '',
                'gap-1.5 border border-slate-200 bg-slate-50 px-2.5 text-slate-400' => $label !== '',
            ])
            title="{{ $reason ?? 'Data ini tidak dapat dihapus.' }}"
            aria-disabled="true"
        >
            <x-icon name="trash" class="h-3.5 w-3.5" />
            {{ $label }}
        </span>
    @else
        <button
            type="button"
            x-on:click="open = true; $nextTick(() => $refs.confirmButton.focus())"
            @class([
                'inline-flex h-8 items-center justify-center rounded-lg text-xs font-semibold transition focus:outline-none focus-visible:ring-4 focus-visible:ring-red-500/15',
                'w-8 border border-slate-200 bg-white text-slate-500 hover:border-red-200 hover:bg-red-50 hover:text-red-600' => $label === '',
                'gap-1.5 border border-red-200 bg-white px-2.5 text-red-600 hover:border-red-300 hover:bg-red-50' => $label !== '',
            ])
            title="{{ $title }}"
            aria-label="{{ $title }}"
        >
            <x-icon name="trash" class="h-3.5 w-3.5" />
            @if ($label !== '')
                {{ $label }}
            @endif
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
                aria-label="{{ $title }}"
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
                    class="w-full max-w-md rounded-3xl border border-slate-200 bg-white p-6 shadow-2xl shadow-slate-950/20 sm:p-7"
                >
                    <div class="flex items-start gap-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-red-50 text-red-600 ring-1 ring-red-100">
                            <x-icon name="trash" class="h-5 w-5" />
                        </span>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-slate-950">{{ $title }}</h2>
                            <p class="mt-1.5 text-sm leading-6 text-slate-500">{{ $message }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            class="sikat-btn-secondary"
                            x-on:click="open = false"
                        >Batal</button>

                        <form method="POST" action="{{ $action }}">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                x-ref="confirmButton"
                                class="sikat-btn w-full bg-red-600 text-white shadow-sm shadow-red-600/20 hover:bg-red-700 focus-visible:ring-red-500/20 sm:w-auto"
                            >
                                <x-icon name="trash" class="h-4 w-4" />
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    @endif
</div>
