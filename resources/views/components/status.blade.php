@props(['status', 'labels'])
@php
$tone = match ($status) {
    'approved', 'accepted', 'adopted' => 'bg-success-subtle text-success-emphasis',
    'pending', 'reserved' => 'bg-warning-subtle text-warning-emphasis',
    'declined', 'rejected', 'cancelled' => 'bg-danger-subtle text-danger-emphasis',
    default => 'bg-body-secondary text-body-secondary',
};
@endphp
<span {{ $attributes->class(["badge badge-status $tone"]) }}>{{ __($labels[$status] ?? ucfirst($status)) }}</span>
