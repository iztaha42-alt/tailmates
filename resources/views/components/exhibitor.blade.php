@props(['shelter', 'headingLevel' => 3])
{{-- A shelter or rescue in the exhibitors' list: name, kind, town, and how many animals are waiting. --}}
<article class="exhibitor">
    <div class="d-flex align-items-center gap-3">
        <span class="exhibitor-mark" aria-hidden="true">{{ str($shelter->name)->substr(0, 1)->upper() }}</span>
        <div class="min-w-0">
            <p class="kind mb-1"><x-icon name="house-heart" class="icon-xs" />{{ \App\Models\ShelterProfile::KINDS[$shelter->kind] ?? 'Shelter' }}</p>
            <h{{ $headingLevel }} class="tm-lede fs-5 mb-0"><a href="{{ route('shelters.show', $shelter) }}" class="stretched-link link-quiet">{{ $shelter->name }}</a></h{{ $headingLevel }}>
        </div>
    </div>
    <p class="small text-ink-soft d-flex align-items-center gap-1 mb-0"><x-icon name="pin" class="icon-xs" />{{ $shelter->city }}</p>
    <p class="d-flex align-items-baseline gap-2 mt-auto mb-0"><span class="count">{{ $shelter->available_count ?? 0 }}</span><span class="small fw-bold">{{ str('animal')->plural($shelter->available_count ?? 0) }} waiting</span></p>
</article>
