@props(['title', 'description' => null, 'icon' => 'inbox'])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-14 text-center']) }}>
    <span class="grid h-14 w-14 place-items-center rounded-2xl bg-slate-100 text-slate-400 ring-1 ring-slate-200/70">
        <x-icon :name="$icon" class="h-7 w-7" />
    </span>

    <h3 class="mt-4 text-sm font-bold text-slate-800">{{ $title }}</h3>

    @if ($description)
        <p class="mt-1.5 max-w-md text-xs leading-5 text-slate-500">{{ $description }}</p>
    @endif

    @if (! $slot->isEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
