@props(['animal'])
<article class="tm-listing position-relative">
    <x-photo :animal="$animal" />
    <h3 class="tm-listing-title tm-lede fs-17 mt-3 mb-0">
        <a href="{{ route('animals.show', $animal) }}" class="stretched-link">{{ $animal->lede() }}</a>
    </h3>
    <dl class="d-flex align-items-center gap-3 small text-ink-soft mt-2 mb-0">
        <div class="d-flex align-items-center gap-1"><dt class="visually-hidden">Town</dt><x-icon name="pin" class="icon-xs" /><dd class="mb-0">{{ $animal->city }}</dd></div>
        <div><dt class="visually-hidden">Size</dt><dd class="mb-0">{{ \App\Models\Animal::SIZES[$animal->size] }}</dd></div>
        <div class="ms-auto"><dt class="visually-hidden">Adoption fee</dt><dd class="mb-0 fw-semibold text-body">{{ $animal->feeLabel() }}</dd></div>
    </dl>
</article>
