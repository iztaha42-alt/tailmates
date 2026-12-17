<x-layout>
    {{-- The ring: headline, search, and real entries floating in. --}}
    <section class="bg-ring ring" aria-labelledby="ring-h">
        <div class="tm-wrap pt-5">
            <div class="row g-5 align-items-center pt-lg-4">
                <div class="col-lg-6 ring-copy">
                    <h1 id="ring-h" class="tm-heading tm-display text-white mb-4">{{ __('Find the one who comes home with you') }}</h1>
                    <p class="fs-5 text-on-purple mb-4" style="max-width: 40ch">{{ trans_choice(':count animals waiting, entered by people, shelters and rescues near you.', $availableCount) }}@if($adoptedCount) {{ trans_choice(':count already wear the rosette.', $adoptedCount) }}@endif</p>
                    <form action="{{ route('animals.index') }}" method="get" role="search" class="ring-search" aria-label="{{ __('Find an animal') }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-sm-4">
                                <label for="h-cat" class="visually-hidden">{{ __('Animal') }}</label>
                                <select id="h-cat" name="category" class="form-select">
                                    <option value="">{{ __('Any animal') }}</option>
                                    @foreach ($categories as $c)<option value="{{ $c->slug }}">{{ __($c->name) }}</option>@endforeach
                                </select>
                            </div>
                            <div class="col-sm">
                                <label for="h-city" class="visually-hidden">{{ __('Town') }}</label>
                                <input id="h-city" name="city" type="text" placeholder="{{ __('Town, e.g. Austin') }}" class="form-control" autocomplete="address-level2">
                            </div>
                            <div class="col-sm-auto d-grid">
                                <button class="btn btn-primary"><x-icon name="search" class="icon-md" />{{ __('Search') }}</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 d-none d-md-block">
                    <div class="ring-stage" aria-label="{{ __('Some of the entries') }}">
                        @foreach ($floaters as $animal)
                            <a href="{{ route('animals.show', $animal) }}" class="float-card">
                                @if ($animal->status === 'adopted')<x-rosette />@endif
                                <x-photo :animal="$animal" />
                                <p class="float-name">{{ $animal->name }}</p>
                                <p class="float-no tm-code">{{ $animal->entryNumber() }} · {{ $animal->status === 'adopted' ? __('Adopted') : $animal->city }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Show classes, overlapping the ring. --}}
    <nav class="tm-wrap" aria-label="{{ __('Classes') }}">
        <ul class="class-tiles list-unstyled mb-0">
            @foreach ($categories as $c)
                <li style="--i: {{ $loop->index }}" class="class-tile-wrap d-grid">
                    <a href="{{ route('animals.index', ['category' => $c->slug]) }}" class="class-tile">
                        <span class="tile-icon"><x-icon :name="$c->icon()" class="icon-lg" /></span>
                        <span>
                            <span class="tile-name">{{ __($c->name) }}</span>
                            <span class="tile-meta"><span class="tm-code">{{ $c->code }}</span> · {{ __(':count waiting', ['count' => $c->animals_count]) }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
            <li style="--i: {{ $categories->count() }}" class="d-grid">
                <a href="{{ route('shelters.index') }}" class="class-tile is-exhibitors">
                    <span class="tile-icon"><x-icon name="house-heart" class="icon-lg" /></span>
                    <span>
                        <span class="tile-name">{{ __('Shelters & rescues') }}</span>
                        <span class="tile-meta">{{ __(':count on Tailmates', ['count' => $shelterCount]) }}</span>
                    </span>
                </a>
            </li>
        </ul>
    </nav>

    <section aria-labelledby="latest-h" class="tm-wrap pt-5 pb-5 mt-lg-3">
        <div class="d-flex align-items-end justify-content-between gap-3 mb-4" data-reveal>
            <h2 id="latest-h" class="tm-heading tm-h2 mb-0">{{ __('Just entered') }}</h2>
            <a href="{{ route('animals.index') }}" class="link-arrow">{{ __('All :count animals', ['count' => $availableCount]) }} <x-icon name="arrow-right" class="icon-sm icon-flip" /></a>
        </div>
        @if ($latest->isEmpty())
            <p class="text-ink-soft">{{ __('No animals are waiting right now.') }} <a href="{{ route('animals.create') }}">{{ __('Enter the first one.') }}</a></p>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" data-reveal-group>
                @foreach ($latest as $animal)<div class="col"><x-listing :animal="$animal" :newest="$loop->first" /></div>@endforeach
            </div>
        @endif
    </section>

    {{-- The exhibitors. --}}
    <section aria-labelledby="shelters-h" class="bg-lilac-deep">
        <div class="tm-wrap py-5">
            <div class="row g-4 g-lg-5 py-lg-3 align-items-center">
                <div class="col-lg-4" data-reveal>
                    <h2 id="shelters-h" class="tm-heading tm-h2 mb-3">{{ __('Shelters & rescues') }}</h2>
                    <p class="text-ink-soft lh-relaxed mb-4">{{ __('Shelters and rescues get their own page: who they are, where to find them, opening hours, and every animal they have entered.') }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('shelters.index') }}" class="btn btn-primary">{{ __('Find a shelter') }}</a>
                        <a href="{{ route('register', ['as' => 'shelter']) }}" class="btn btn-outline-dark">{{ __('Join as a shelter') }}</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    @if ($shelters->isEmpty())
                        <p class="text-ink-soft mb-0">{{ __('No shelters have joined yet.') }}</p>
                    @else
                        <ul class="row row-cols-1 row-cols-md-3 g-3 list-unstyled mb-0" data-reveal-group>
                            @foreach ($shelters as $shelter)
                                <li class="col"><x-exhibitor :shelter="$shelter" /></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- The vet tent. --}}
    <section aria-labelledby="vets-h" class="bg-plum">
        <div class="tm-wrap py-5">
            <div class="row g-4 g-lg-5 py-lg-3">
                <div class="col-lg-4" data-reveal>
                    <h2 id="vets-h" class="tm-heading tm-h2 text-white">{{ __('Vets on Tailmates') }}</h2>
                    <p class="text-on-purple lh-relaxed mt-3 mb-0">{{ __('Clinics list their services and prices. Pick a service, suggest a day, and the clinic confirms.') }}</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('vets.index') }}" class="btn btn-light">{{ __('Find a vet') }}</a>
                        <a href="{{ route('register', ['as' => 'vet']) }}" class="btn btn-outline-light">{{ __('Offer your services') }}</a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <ul class="list-group list-group-flush border-top border-bottom border-white-15" style="--bs-list-group-bg: transparent; --bs-list-group-color: #fff; --bs-list-group-border-color: rgba(255,255,255,.15); --bs-list-group-item-padding-x: 0" data-reveal-group>
                        @forelse ($vets as $vet)
                            <li class="list-group-item position-relative py-3">
                                <div class="row g-1 g-sm-4 align-items-baseline">
                                    <div class="col-sm">
                                        <h3 class="tm-lede fs-5 mb-1"><a href="{{ route('vets.show', $vet) }}" class="stretched-link link-light text-decoration-none">{{ $vet->clinic_name }}, {{ $vet->city }}</a></h3>
                                        <p class="small text-on-purple mb-0">{{ $vet->species_treated }} · {{ $vet->services->pluck('name')->take(3)->join(', ') }}</p>
                                    </div>
                                    <p class="col-sm-auto small text-on-purple mb-0">{{ trans_choice(':count services from', $vet->services_count) }} <span class="fw-bold text-white">{{ $vet->services->min('price') !== null ? config('tailmates.currency').$vet->services->min('price') : '—' }}</span></p>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item text-on-purple py-4">{{ __('No clinics have joined yet.') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="tm-wrap py-5">
        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 py-lg-3" data-reveal>
            <div>
                <h2 class="tm-heading tm-h2 mb-1">{{ __('Rehoming an animal?') }}</h2>
                <p class="text-ink-soft mb-0">{{ __('Entering is free. You read every request and choose who adopts.') }}</p>
            </div>
            <a href="{{ route('animals.create') }}" class="btn btn-gold btn-lg"><x-icon name="plus" class="icon-md" />{{ __('List a pet') }}</a>
        </div>
    </section>
</x-layout>
