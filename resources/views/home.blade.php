<x-layout>
    {{-- Intro: the paper's Pets & Animals section front. --}}
    <section class="bg-salmon">
        <div class="tm-wrap py-5">
            <div class="row g-4 g-lg-5 align-items-lg-end py-lg-4">
                <div class="col-lg-6">
                    <h1 class="tm-heading tm-display mb-3">Animals looking<br class="d-none d-sm-inline"> for a home</h1>
                    <p class="fs-5 mb-0" style="max-width: 46ch; opacity: .85">{{ $availableCount }} {{ str('animal')->plural($availableCount) }} listed by people and shelters. Find one, send a request, and book their first vet visit in the same place.</p>
                </div>
                <div class="col-lg-6">
                    <form action="{{ route('animals.index') }}" method="get" class="card border-0 shadow-tm">
                        <div class="card-body p-3 p-sm-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="h-q" class="form-label">What are you looking for?</label>
                                    <input id="h-q" name="q" type="search" placeholder="Name or breed, e.g. beagle" class="form-control">
                                </div>
                                <div class="col-sm-6">
                                    <label for="h-cat" class="form-label">Section</label>
                                    <select id="h-cat" name="category" class="form-select">
                                        <option value="">All animals</option>
                                        @foreach ($categories as $c)<option value="{{ $c->slug }}">{{ $c->name }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="h-city" class="form-label">Town</label>
                                    <input id="h-city" name="city" type="text" placeholder="Any town" class="form-control">
                                </div>
                            </div>
                            <button class="btn btn-dark w-100 mt-3"><x-icon name="search" class="icon-md" />Search animals</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- The section index: classification numbers, like the paper. --}}
    <section aria-labelledby="sections-h" class="tm-wrap pt-5">
        <h2 id="sections-h" class="tm-heading tm-h2 mb-3">Browse by section</h2>
        <ul class="row row-cols-2 row-cols-sm-3 row-cols-lg-6 gx-4 gy-1 list-unstyled mb-0">
            @foreach ($categories as $c)
                <li class="col">
                    <a href="{{ route('animals.index', ['category' => $c->slug]) }}" class="tm-section-link h-100">
                        <span class="tm-lede d-block fs-4"><span class="tm-code text-ink-soft fs-5 me-1">{{ $c->code }}</span>{{ $c->name }}</span>
                        <span class="d-block small text-ink-soft mt-1">{{ $c->animals_count }} available · {{ $c->blurb }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section aria-labelledby="latest-h" class="tm-wrap py-5">
        <div class="d-flex align-items-baseline justify-content-between gap-3 mb-4">
            <h2 id="latest-h" class="tm-heading tm-h2 mb-0">Just listed</h2>
            <a href="{{ route('animals.index') }}" class="d-inline-flex align-items-center gap-1 fw-semibold link-underline-salmon">All {{ $availableCount }} animals <x-icon name="arrow-right" class="icon-sm" /></a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 gx-3 gx-md-4 gy-5">
            @foreach ($latest as $animal)<div class="col"><x-listing :animal="$animal" /></div>@endforeach
        </div>
    </section>

    {{-- Services: Veterinary, its own classified section. --}}
    <section aria-labelledby="vets-h" class="bg-ink">
        <div class="tm-wrap py-5">
            <div class="row g-4 g-lg-5 py-lg-2">
                <div class="col-lg-4">
                    <h2 id="vets-h" class="tm-heading display-6 fw-bold text-white">Vets on Tailmates</h2>
                    <p class="text-white-75 mt-3 mb-0">Clinics list their services and prices. Pick a service, suggest a day, and the clinic confirms.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('vets.index') }}" class="btn btn-light">Find a vet</a>
                        <a href="{{ route('register', ['as' => 'vet']) }}" class="btn btn-outline-light">Offer your services</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <ul class="list-group list-group-flush border-top border-bottom border-white-15" style="--bs-list-group-bg: transparent; --bs-list-group-color: #fff; --bs-list-group-border-color: rgba(255,255,255,.15); --bs-list-group-item-padding-x: 0">
                        @forelse ($vets as $vet)
                            <li class="list-group-item position-relative py-3">
                                <div class="row g-1 g-sm-4 align-items-baseline">
                                    <div class="col-sm">
                                        <h3 class="tm-lede fs-5 mb-1"><a href="{{ route('vets.show', $vet) }}" class="stretched-link link-light text-decoration-none">{{ $vet->clinic_name }} — {{ $vet->city }}.</a></h3>
                                        <p class="small text-white-75 mb-0">{{ $vet->species_treated }} · {{ $vet->services->pluck('name')->take(3)->join(', ') }}</p>
                                    </div>
                                    <p class="col-sm-auto small text-white-75 mb-0">{{ $vet->services_count }} services from <span class="fw-semibold text-white">{{ $vet->services->min('price') !== null ? config('tailmates.currency').$vet->services->min('price') : '—' }}</span></p>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-white-75 py-4">No clinics have joined yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="tm-wrap py-5">
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 py-lg-2">
            <div>
                <h2 class="tm-heading tm-h2 mb-1">Rehoming an animal?</h2>
                <p class="text-ink-soft mb-0">Listing is free. You read every request and choose who adopts.</p>
            </div>
            <a href="{{ route('animals.create') }}" class="btn btn-primary btn-lg"><x-icon name="plus" class="icon-md" />List a pet</a>
        </div>
    </section>
</x-layout>
