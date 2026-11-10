@props(['status'])

@php
    $statusEnum = $status instanceof \App\Enums\ApprovalStatus
        ? $status
        : \App\Enums\ApprovalStatus::from((string) $status);
@endphp

@if ($statusEnum === \App\Enums\ApprovalStatus::Diajukan)
    <span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-800 ring-1 ring-inset ring-amber-300 shadow-sm']) }}>
        <span class="relative flex h-2 w-2">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-amber-400 opacity-75"></span>
            <span class="relative inline-flex h-2 w-2 rounded-full bg-amber-500"></span>
        </span>
        <span>Sedang Diajukan</span>
    </span>
@else
    <span {{ $attributes->merge(['class' => 'sikat-badge ring-1 '.$statusEnum->badgeClass()]) }}>
        {{ $statusEnum->label() }}
    </span>
@endif
