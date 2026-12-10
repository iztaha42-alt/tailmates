<x-layout>
    {{-- Intro: the paper's Pets & Animals section front. --}}
    <section class="bg-salmon">
        <div class="mx-auto grid max-w-[1440px] gap-8 px-5 py-12 lg:grid-cols-[1.1fr_1fr] lg:items-end lg:px-10 lg:py-16">
            <div>
                <h1 class="heading text-[clamp(2.5rem,6vw,4.75rem)] leading-[0.95]">Animals looking<br class="hidden sm:block"> for a home</h1>
                <p class="mt-4 max-w-[46ch] text-lg text-ink/80">{{ $availableCount }} {{ str('animal')->plural($availableCount) }} listed by people and shelters. Find one, send a request, and book their first vet visit in the same place.</p>
            </div>
            <form action="{{ route('animals.index') }}" method="get" class="rounded-md bg-white p-4 shadow-[0_10px_30px_-12px_rgba(28,43,74,.35)] sm:p-5">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="h-q" class="label">What are you looking for?</label>
                        <input id="h-q" name="q" type="search" placeholder="Name or breed, e.g. beagle" class="input">
                    </div>
                    <div>
                        <label for="h-cat" class="label">Section</label>
                        <select id="h-cat" name="category" class="input">
                            <option value="">All animals</option>
                            @foreach ($categories as $c)<option value="{{ $c->slug }}">{{ $c->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="h-city" class="label">Town</label>
                        <input id="h-city" name="city" type="text" placeholder="Any town" class="input">
                    </div>
                </div>
                <button class="btn-ink mt-4 w-full"><x-icon name="search" class="size-[18px]" />Search animals</button>
            </form>
        </div>
    </section>

    {{-- The section index: classification numbers, like the paper. --}}
    <section aria-labelledby="sections-h" class="mx-auto max-w-[1440px] px-5 pt-12 lg:px-10">
        <h2 id="sections-h" class="heading text-3xl">Browse by section</h2>
        <ul class="mt-5 grid grid-cols-2 gap-x-6 gap-y-1 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $c)
                <li>
                    <a href="{{ route('animals.index', ['category' => $c->slug]) }}" class="group block border-t-[3px] border-ink py-3">
                        <span class="lede block text-2xl decoration-2 group-hover:underline"><span class="code-num mr-1.5 text-lg text-ink-soft">{{ $c->code }}</span>{{ $c->name }}</span>
                        <span class="mt-1 block text-sm text-ink-soft">{{ $c->animals_count }} available · {{ $c->blurb }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

    <section aria-labelledby="latest-h" class="mx-auto max-w-[1440px] px-5 py-14 lg:px-10">
        <div class="flex items-baseline justify-between gap-4">
            <h2 id="latest-h" class="heading text-3xl">Just listed</h2>
            <a href="{{ route('animals.index') }}" class="inline-flex items-center gap-1.5 font-semibold underline decoration-salmon-deep decoration-2 hover:decoration-ink">All {{ $availableCount }} animals <x-icon name="arrow-right" class="size-4" /></a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($latest as $animal)<x-listing :animal="$animal" />@endforeach
        </div>
    </section>

    {{-- Services: Veterinary, its own classified section. --}}
    <section aria-labelledby="vets-h" class="bg-ink text-white">
        <div class="mx-auto grid max-w-[1440px] gap-10 px-5 py-14 lg:grid-cols-[minmax(0,22rem)_1fr] lg:px-10">
            <div>
                <h2 id="vets-h" class="heading text-4xl">Vets on Tailmates</h2>
                <p class="mt-3 text-white/80">Clinics list their services and prices. Pick a service, suggest a day, and the clinic confirms.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('vets.index') }}" class="btn bg-white text-ink hover:bg-salmon">Find a vet</a>
                    <a href="{{ route('register', ['as' => 'vet']) }}" class="btn border border-white/40 text-white hover:border-white">Offer your services</a>
                </div>
            </div>
            <ul class="divide-y divide-white/15 border-y border-white/15">
                @forelse ($vets as $vet)
                    <li class="group relative grid gap-1 py-4 sm:grid-cols-[1fr_auto] sm:items-baseline sm:gap-6">
                        <div>
                            <h3 class="lede text-xl"><a href="{{ route('vets.show', $vet) }}" class="after:absolute after:inset-0 group-hover:text-salmon">{{ $vet->clinic_name }} — {{ $vet->city }}.</a></h3>
                            <p class="mt-1 text-sm text-white/75">{{ $vet->species_treated }} · {{ $vet->services->pluck('name')->take(3)->join(', ') }}</p>
                        </div>
                        <p class="text-sm text-white/75">{{ $vet->services_count }} services from <span class="font-semibold text-white">{{ $vet->services->min('price') !== null ? config('tailmates.currency').$vet->services->min('price') : '—' }}</span></p>
                    </li>
                @empty
                    <li class="py-6 text-white/75">No clinics have joined yet.</li>
                @endforelse
            </ul>
        </div>
    </section>

    <section class="mx-auto flex max-w-[1440px] flex-col items-start gap-4 px-5 py-14 sm:flex-row sm:items-center sm:justify-between lg:px-10">
        <div>
            <h2 class="heading text-3xl">Rehoming an animal?</h2>
            <p class="mt-1 text-ink-soft">Listing is free. You read every request and choose who adopts.</p>
        </div>
        <a href="{{ route('animals.create') }}" class="btn-primary px-6 py-3 text-base"><x-icon name="plus" class="size-[18px]" />List a pet</a>
    </section>
</x-layout>
