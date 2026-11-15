@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih data...',
    'nullable' => false,
    'searchPlaceholder' => 'Cari...',
    'eventName' => null,
    'required' => false,
])

@php
    $opsi = collect($options)
        ->map(function (array $option): array {
            $base = [
                'value' => (string) ($option['value'] ?? ''),
                'label' => (string) ($option['label'] ?? ''),
                'search' => (string) ($option['search'] ?? $option['label'] ?? ''),
                'nip' => (string) ($option['nip'] ?? ''),
                'group' => (string) ($option['group'] ?? ''),
                'badge' => (string) ($option['badge'] ?? ''),
                'sublabel' => (string) ($option['sublabel'] ?? ''),
            ];

            return array_merge($option, $base);
        })
        ->values()
        ->all();

    $nilaiAwal = (string) old($name, $selected ?? '');
    $idTombol = $id ?: 'select-'.str_replace(['[', ']', '_'], '-', $name).'-'.\Illuminate\Support\Str::random(6);
@endphp

<div
    {{ $attributes->merge(['class' => 'relative']) }}
    x-data="{
        open: false,
        query: '',
        selected: @js($nilaiAwal),
        options: @js($opsi),
        eventName: @js($eventName),
        init() {
            const form = this.$el.closest('form');
            if (form) {
                form.addEventListener('reset', () => {
                    this.selected = '';
                    this.query = '';
                });
            }
        },
        get filteredOptions() {
            const kataKunci = this.query.toLowerCase().trim();
            if (kataKunci === '') {
                return this.options;
            }
            return this.options.filter((option) =>
                option.label.toLowerCase().includes(kataKunci) ||
                option.search.toLowerCase().includes(kataKunci) ||
                (option.group && option.group.toLowerCase().includes(kataKunci))
            );
        },
        get selectedOption() {
            return this.options.find((option) => option.value === String(this.selected)) || null;
        },
        get selectedLabel() {
            return this.selectedOption?.label ?? '';
        },
        buka() {
            this.open = ! this.open;
            this.query = '';
            if (this.open) {
                this.$nextTick(() => this.$refs.pencarian?.focus());
            }
        },
        pilih(option) {
            this.selected = option.value;
            this.open = false;
            this.query = '';
            this.dispatchChange(option);
        },
        kosongkan() {
            this.selected = '';
            this.open = false;
            this.query = '';
            this.dispatchChange({ value: '', label: '', nip: '', group: '' });
        },
        dispatchChange(payload) {
            if (this.eventName) {
                this.$dispatch(this.eventName, payload);
            }
            this.$dispatch('selection-changed', payload);
            this.$nextTick(() => {
                const input = this.$el.querySelector('input[type=hidden]');
                if (input) {
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });
        }
    }"
    x-on:click.outside="open = false"
    x-on:keydown.escape.stop="open = false"
>
    <input type="hidden" name="{{ $name }}" x-bind:value="selected" @if($required) required @endif>

    <button
        id="{{ $idTombol }}"
        type="button"
        class="siap-field flex items-center justify-between gap-3 text-left"
        x-bind:aria-expanded="open.toString()"
        aria-haspopup="listbox"
        x-on:click="buka()"
    >
        <span
            class="min-w-0 truncate"
            x-bind:class="selectedLabel ? 'text-slate-900 font-medium' : 'text-slate-400'"
            x-text="selectedLabel || '{{ $placeholder }}'"
        >{{ $placeholder }}</span>
        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-slate-400 transition" x-bind:class="open ? 'rotate-180' : ''" />
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute left-0 z-40 mt-2 min-w-full w-max max-w-[min(28rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10"
    >
        <div class="border-b border-slate-100 p-2.5">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    type="text"
                    class="siap-field py-2 pl-9 text-xs"
                    placeholder="{{ $searchPlaceholder }}"
                    x-ref="pencarian"
                    x-model="query"
                >
            </div>
        </div>

        <div class="max-h-72 overflow-y-auto p-1.5" role="listbox">
            <template x-for="(option, index) in filteredOptions" :key="option.value">
                <div>
                    {{-- Header Group jika opsi memiliki grup (seperti Tim) --}}
                    <template x-if="option.group && (index === 0 || filteredOptions[index - 1]?.group !== option.group)">
                        <div class="sticky top-0 z-10 -mx-1.5 mb-1 mt-2 flex items-center gap-1.5 border-y border-slate-200/80 bg-slate-100/95 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-500 backdrop-blur-sm first:mt-0 first:border-t-0">
                            <x-icon name="layers" class="h-3 w-3 text-slate-400" />
                            <span x-text="option.group"></span>
                        </div>
                    </template>

                    <button
                        type="button"
                        class="flex w-full items-start justify-between gap-3 rounded-xl px-3 py-2 text-left text-xs transition"
                        x-bind:class="selected === option.value ? 'bg-brand-50 font-semibold text-brand-700' : 'text-slate-700 hover:bg-slate-50'"
                        x-on:click="pilih(option)"
                        role="option"
                        x-bind:aria-selected="(selected === option.value).toString()"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="whitespace-normal break-words leading-relaxed" x-bind:class="selected === option.value ? 'font-semibold text-brand-700' : 'text-slate-800'" x-text="option.label"></div>
                            <template x-if="option.sublabel || option.badge">
                                <div class="mt-0.5 flex items-center gap-2 text-[11px] text-slate-400">
                                    <span x-show="option.badge" class="rounded bg-slate-100 px-1.5 py-0.5 font-medium text-slate-600" x-text="option.badge"></span>
                                    <span x-show="option.sublabel" class="truncate" x-text="option.sublabel"></span>
                                </div>
                            </template>
                        </div>
                        <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand-600" x-show="selected === option.value" x-cloak />
                    </button>
                </div>
            </template>

            <div x-show="filteredOptions.length === 0" x-cloak class="px-3 py-6 text-center text-xs text-slate-400">
                Tidak ada data yang sesuai dengan kata kunci pencarian.
            </div>
        </div>

        @if ($nullable)
            <div class="border-t border-slate-100 p-1.5">
                <button
                    type="button"
                    class="w-full rounded-xl px-3 py-2 text-left text-xs font-semibold text-slate-500 transition hover:bg-slate-50 hover:text-red-600"
                    x-on:click="kosongkan()"
                >Hapus pilihan</button>
            </div>
        @endif
    </div>
</div>
