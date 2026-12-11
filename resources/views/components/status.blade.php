@props(['status', 'labels'])
@php
$tone = match ($status) {
    'approved', 'accepted', 'adopted' => 'bg-success-subtle text-success-emphasis',
    'pending', 'reserved' => 'bg-warning-subtle text-warning-emphasis',
    default => 'bg-body-secondary text-body-secondary',
};
@endphp
<span {{ $attributes->class(["badge badge-status $tone"]) }}>{{ $labels[$status] ?? ucfirst($status) }}</span>
