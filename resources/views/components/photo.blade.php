@props(['animal', 'travel' => false, 'sizes' => null])
{{-- An entry's photo at the one fixed 4:5 ratio. With travel, the photo carries a view-transition name so it glides into the animal's page. --}}
<div {{ $attributes->class(['ratio tm-photo'])->merge(['style' => $travel ? 'view-transition-name: entry-'.$animal->id : null]) }}>
    @if ($animal->photoUrl())
        <img src="{{ $animal->photoUrl() }}" alt="{{ __(':name, :breed', ['name' => $animal->name, 'breed' => $animal->breed ?: __($animal->category->name)]) }}" loading="lazy">
    @else
        {{-- No photo yet: the class and name, set large. --}}
        <div class="tm-photo-empty">
            <x-icon :name="$animal->category->icon()" />
            <span class="tm-lede">{{ $animal->name }}</span>
            <span class="small fw-bold">{{ __('No photo yet') }}</span>
        </div>
    @endif
    @if ($animal->status !== 'available')
        <span class="ribbon is-{{ $animal->status }}">{{ __(\App\Models\Animal::STATUSES[$animal->status]) }}</span>
    @endif
</div>
