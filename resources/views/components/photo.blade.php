@props(['animal', 'sizes' => '(min-width: 1024px) 25vw, 50vw'])
<div {{ $attributes->merge(['class' => 'relative aspect-[4/5] overflow-hidden rounded-md bg-salmon']) }}>
    @if ($animal->photoUrl())
        <img src="{{ $animal->photoUrl() }}" alt="{{ $animal->name }}, {{ $animal->breed ?: $animal->category->name }}" loading="lazy"
             class="absolute inset-0 size-full object-cover transition-transform duration-500 ease-out group-hover:scale-[1.03]">
    @else
        {{-- No photo yet: set like a text-only classified. --}}
        <div class="absolute inset-0 flex flex-col justify-between p-4 text-ink">
            <span class="code-num text-sm">{{ $animal->category->code }} · {{ $animal->category->name }}</span>
            <span class="lede text-[clamp(1.75rem,4vw,2.75rem)] leading-[0.95] break-words">{{ $animal->name }}</span>
            <span class="text-sm font-semibold">No photo yet</span>
        </div>
    @endif
    @if ($animal->status !== 'available')
        <span @class(['absolute left-3 top-3 rounded px-2 py-1 text-xs font-bold uppercase tracking-wide text-white', 'bg-go' => $animal->status === 'adopted', 'bg-wait' => $animal->status === 'reserved'])>{{ \App\Models\Animal::STATUSES[$animal->status] }}</span>
    @endif
</div>
