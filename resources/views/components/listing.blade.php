@props(['animal'])
<article class="group relative">
    <x-photo :animal="$animal" />
    <h3 class="lede mt-3 text-[17px] text-ink">
        <a href="{{ route('animals.show', $animal) }}" class="after:absolute after:inset-0 group-hover:underline decoration-2">{{ $animal->lede() }}</a>
    </h3>
    <dl class="mt-1.5 flex items-center gap-3 text-sm text-ink-soft">
        <div class="flex items-center gap-1"><dt class="sr-only">Town</dt><x-icon name="pin" class="size-3.5" /><dd>{{ $animal->city }}</dd></div>
        <div><dt class="sr-only">Size</dt><dd>{{ \App\Models\Animal::SIZES[$animal->size] }}</dd></div>
        <div class="ml-auto"><dt class="sr-only">Adoption fee</dt><dd class="font-semibold text-ink">{{ $animal->feeLabel() }}</dd></div>
    </dl>
</article>
