<x-layout title="Find a vet">
    <section class="bg-ring">
        <div class="tm-wrap py-5">
            <h1 class="tm-heading tm-title text-white mb-2">Find a vet</h1>
            <p class="fs-17 text-on-purple mb-0" style="max-width: 56ch">Clinics publish their services and prices here. Choose one, suggest a day, and the clinic confirms your appointment.</p>
            <form method="get" class="ring-search row g-2 mt-4 mx-0 align-items-center" style="max-width: 48rem" role="search" aria-label="Find a vet">
                <div class="col-sm"><label for="v-q" class="visually-hidden">Service or clinic</label>
                    <input id="v-q" name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="Service or clinic, e.g. vaccination" class="form-control"></div>
                <div class="col-sm-4"><label for="v-city" class="visually-hidden">Town</label>
                    <select id="v-city" name="city" class="form-select">
                        <option value="">All towns</option>
                        @foreach ($cities as $city)<option @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>@endforeach
                    </select></div>
                <div class="col-sm-auto d-grid"><button class="btn btn-primary"><x-icon name="search" class="icon-md" />Search</button></div>
            </form>
        </div>
    </section>

    <div class="tm-wrap py-5">
        <p class="text-ink-soft mb-3">{{ $vets->total() }} {{ str('clinic')->plural($vets->total()) }}</p>
        <div class="d-grid gap-4">
            @forelse ($vets as $vet)
                <article class="card border-0" data-reveal>
                    <div class="card-body p-4">
                        <div class="row g-4 g-lg-5">
                            <div class="col-lg-5">
                                <h2 class="tm-lede fs-4 mb-1"><a href="{{ route('vets.show', $vet) }}" class="link-quiet">{{ $vet->clinic_name }}, {{ $vet->city }}</a></h2>
                                <p class="fw-semibold mb-2">{{ $vet->species_treated }}</p>
                                <p class="text-ink-soft mb-3" style="max-width: 60ch">{{ $vet->bio }}</p>
                                <p class="d-flex flex-wrap column-gap-4 row-gap-1 small text-ink-soft mb-0">
                                    @if ($vet->address)<span class="d-inline-flex align-items-center gap-1"><x-icon name="pin" class="icon-sm" />{{ $vet->address }}</span>@endif
                                    @if ($vet->opening_hours)<span class="d-inline-flex align-items-center gap-1"><x-icon name="clock" class="icon-sm" />{{ $vet->opening_hours }}</span>@endif
                                </p>
                            </div>
                            <div class="col-lg-7">
                                <table class="table table-tm mb-0">
                                    <thead><tr><th scope="col">Service</th><th scope="col" class="text-end">Time</th><th scope="col" class="text-end">Price</th></tr></thead>
                                    <tbody>
                                    @foreach ($vet->services->take(4) as $s)
                                        <tr><td class="fw-semibold">{{ $s->name }}</td><td class="text-end text-ink-soft">{{ $s->duration_minutes }} min</td><td class="text-end fw-semibold">{{ $s->priceLabel() }}</td></tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <a href="{{ route('vets.show', $vet) }}" class="btn btn-primary mt-3">View clinic &amp; book <x-icon name="arrow-right" class="icon-sm" /></a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="section-rule py-3">
                    <h2 class="tm-lede fs-4">No clinics match that search.</h2>
                    <p class="text-ink-soft">Try a different service or town.</p>
                    <a href="{{ route('vets.index') }}" class="btn btn-outline-dark">Show all clinics</a>
                </div>
            @endforelse
        </div>
        <div class="mt-5">{{ $vets->links() }}</div>
    </div>
</x-layout>
