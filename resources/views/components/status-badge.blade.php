@props(['status'])

@php
    $statusEnum = $status instanceof \App\Enums\ApprovalStatus
        ? $status
        : \App\Enums\ApprovalStatus::from((string) $status);
@endphp

<span {{ $attributes->merge(['class' => 'sikat-badge ring-1 '.$statusEnum->badgeClass()]) }}>
    {{ $statusEnum->label() }}
</span>
