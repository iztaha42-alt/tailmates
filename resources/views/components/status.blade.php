@props(['status', 'labels'])
@php
$tone = match ($status) {
    'approved', 'accepted', 'adopted' => 'bg-[#e3f0ea] text-[#1d5540]',
    'pending', 'reserved' => 'bg-[#f6ead2] text-wait',
    default => 'bg-ink/8 text-ink-soft',
};
@endphp
<span {{ $attributes->merge(['class' => "inline-block whitespace-nowrap rounded px-2 py-0.5 text-[13px] font-semibold $tone"]) }}>{{ $labels[$status] ?? ucfirst($status) }}</span>
