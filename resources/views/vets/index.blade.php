<x-layout title="Find a vet">
    <section class="bg-salmon">
        <div class="mx-auto max-w-[1440px] px-5 py-10 lg:px-10">
            <h1 class="heading text-[clamp(2.25rem,5vw,3.75rem)]">Services: Veterinary</h1>
            <p class="mt-2 max-w-[56ch] text-lg text-ink/80">Clinics publish their services and prices here. Choose one, suggest a day, and the clinic confirms your appointment.</p>
            <form method="get" class="mt-6 flex max-w-3xl flex-col gap-3 sm:flex-row">
                <div class="flex-1"><label for="v-q" class="sr-only">Service or clinic</label>
                    <input id="v-q" name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="Service or clinic, e.g. vaccination" class="input"></div>
                <div class="sm:w-56"><label for="v-city" class="sr-only">Town</label>
                    <select id="v-city" name="city" class="input">
                        <option value="">All towns</option>
                        @foreach ($cities as $city)<option @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>@endforeach
                    </select></div>
                <button class="btn-ink"><x-icon name="search" class="size-[18px]" />Search</button>
            </form>
        </div>
    </section>

    <div class="mx-auto max-w-[1440px] px-5 py-10 lg:px-10">
        <p class="text-ink-soft">{{ $vets->total() }} {{ str('clinic')->plural($vets->total()) }}</p>
        <ul class="mt-3 border-t-[3px] border-ink">
            @forelse ($vets as $vet)
                <li class="grid gap-5 border-b border-rule py-7 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.3fr)] lg:gap-12">
                    <div>
                        <h2 class="lede text-2xl"><a href="{{ route('vets.show', $vet) }}" class="hover:underline decoration-2">{{ $vet->clinic_name }} — {{ $vet->city }}.</a></h2>
                        <p class="mt-1 font-semibold">{{ $vet->species_treated }}</p>
                        <p class="mt-2 max-w-[60ch] text-ink-soft">{{ $vet->bio }}</p>
                        <p class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-ink-soft">
                            @if ($vet->address)<span class="flex items-center gap-1.5"><x-icon name="pin" class="size-4" />{{ $vet->address }}</span>@endif
                            @if ($vet->opening_hours)<span class="flex items-center gap-1.5"><x-icon name="clock" class="size-4" />{{ $vet->opening_hours }}</span>@endif
                        </p>
                    </div>
                    <div>
                        <table class="data-table">
                            <thead><tr><th scope="col">Service</th><th scope="col" class="text-right">Time</th><th scope="col" class="text-right">Price</th></tr></thead>
                            <tbody>
                            @foreach ($vet->services->take(4) as $s)
                                <tr><td class="font-semibold">{{ $s->name }}</td><td class="text-right text-ink-soft">{{ $s->duration_minutes }} min</td><td class="text-right font-semibold">{{ $s->priceLabel() }}</td></tr>
                            @endforeach
                            </tbody>
                        </table>
                        <a href="{{ route('vets.show', $vet) }}" class="btn-ink mt-4">View clinic &amp; book <x-icon name="arrow-right" class="size-4" /></a>
                    </div>
                </li>
            @empty
                <li class="py-8">
                    <h2 class="lede text-2xl">No clinics match that search.</h2>
                    <p class="mt-2 text-ink-soft">Try a different service or town.</p>
                    <a href="{{ route('vets.index') }}" class="btn-quiet mt-4">Show all clinics</a>
                </li>
            @endforelse
        </ul>
        <div class="mt-8">{{ $vets->links() }}</div>
    </div>
</x-layout>
