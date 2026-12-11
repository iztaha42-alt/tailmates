@props(['animal', 'sizes' => '(min-width: 992px) 25vw, 50vw'])
<div {{ $attributes->class(['ratio tm-photo']) }}>
    @if ($animal->photoUrl())
        <img src="{{ $animal->photoUrl() }}" alt="{{ $animal->name }}, {{ $animal->breed ?: $animal->category->name }}" loading="lazy">
    @else
        {{-- No photo yet: set like a text-only classified. --}}
        <div class="tm-photo-empty">
            <span class="tm-code small">{{ $animal->category->code }} · {{ $animal->category->name }}</span>
            <span class="tm-lede">{{ $animal->name }}</span>
            <span class="small fw-semibold">No photo yet</span>
        </div>
    @endif
    @if ($animal->status !== 'available')
        <span @class(['tm-photo-badge badge badge-photo text-white', 'bg-success' => $animal->status === 'adopted', 'bg-warning' => $animal->status === 'reserved'])>{{ \App\Models\Animal::STATUSES[$animal->status] }}</span>
    @endif
</div>
