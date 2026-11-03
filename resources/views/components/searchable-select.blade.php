@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih data...',
    'nullable' => false,
    'searchPlaceholder' => 'Cari...',
])

@php
    $opsi = collect($options)
        ->map(fn (array $option): array => [
            'value' => (string) ($option['value'] ?? ''),
            'label' => (string) ($option['label'] ?? ''),
            'search' => (string) ($option['search'] ?? $option['label'] ?? ''),
            'nip' => (string) ($option['nip'] ?? ''),
        ])
        ->values()
        ->all();

    $nilaiAwal = (string) old($name, $selected ?? '');
@endphp

<div
    {{ $attributes->merge(['class' => 'relative']) }}
    x-data="{
        open: false,
        query: '',
        selected: @js($nilaiAwal),
        options: @js($opsi),
        get filteredOptions() {
            const kataKunci = this.query.toLowerCase().trim();
            if (kataKunci === '') {
                return this.options;
            }
            return this.options.filter((option) =>
                option.label.toLowerCase().includes(kataKunci) ||
                option.search.toLowerCase().includes(kataKunci)
            );
        },
        get selectedLabel() {
            return this.options.find((option) => option.value === String(this.selected))?.label ?? '';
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
            this.$dispatch('selection-changed', option);
        },
        kosongkan() {
            this.selected = '';
            this.open = false;
            this.query = '';
            this.$dispatch('selection-changed', { value: '', label: '', nip: '' });
        },
    }"
    x-on:click.outside="open = false"
    x-on:keydown.escape.stop="open = false"
>
    <input type="hidden" name="{{ $name }}" x-bind:value="selected">

    <button
        id="{{ $id }}"
        type="button"
        class="sikat-field flex items-center justify-between gap-3 text-left"
        x-bind:aria-expanded="open.toString()"
        aria-haspopup="listbox"
        x-on:click="buka()"
    >
        <span
            class="min-w-0 truncate"
            x-bind:class="selectedLabel ? 'text-slate-900' : 'text-slate-400'"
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
        class="absolute left-0 right-0 z-40 mt-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10"
    >
        <div class="border-b border-slate-100 p-2.5">
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input
                    type="text"
                    class="sikat-field py-2 pl-9 text-xs"
                    placeholder="{{ $searchPlaceholder }}"
                    x-ref="pencarian"
                    x-model="query"
                >
            </div>
        </div>

        <div class="max-h-60 overflow-y-auto p-1.5" role="listbox">
            <template x-for="option in filteredOptions" :key="option.value">
                <button
                    type="button"
                    class="flex w-full items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-left text-xs transition"
                    x-bind:class="selected === option.value ? 'bg-brand-50 font-semibold text-brand-700' : 'text-slate-600 hover:bg-slate-50'"
                    x-on:click="pilih(option)"
                    role="option"
                    x-bind:aria-selected="(selected === option.value).toString()"
                >
                    <span class="min-w-0 truncate" x-text="option.label"></span>
                    <x-icon name="check" class="h-3.5 w-3.5 shrink-0" x-show="selected === option.value" x-cloak />
                </button>
            </template>

            <div x-show="filteredOptions.length === 0" x-cloak class="px-3 py-6 text-center text-xs text-slate-400">
                Tidak ada data yang sesuai.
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
