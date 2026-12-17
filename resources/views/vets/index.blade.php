<x-layout :title="__('Find a vet')">
    <section class="bg-ring">
        <div class="tm-wrap py-5">
            <h1 class="tm-heading tm-title text-white mb-2">{{ __('Find a vet') }}</h1>
            <p class="fs-17 text-on-purple mb-0" style="max-width: 56ch">{{ __('Clinics publish their services and prices here. Choose one, suggest a day, and the clinic confirms your appointment.') }}</p>
            <form method="get" class="ring-search row g-2 mt-4 mx-0 align-items-center" style="max-width: 48rem" role="search" aria-label="{{ __('Find a vet') }}">
                <div class="col-sm"><label for="v-q" class="visually-hidden">{{ __('Service or clinic') }}</label>
                    <input id="v-q" name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="{{ __('Service or clinic, e.g. vaccination') }}" class="form-control"></div>
                <div class="col-sm-4"><label for="v-city" class="visually-hidden">{{ __('Town') }}</label>
                    <select id="v-city" name="city" class="form-select">
                        <option value="">{{ __('All towns') }}</option>
                        @foreach ($cities as $city)<option @selected(($filters['city'] ?? '') === $city)>{{ $city }}</option>@endforeach
                    </select></div>
                <div class="col-sm-auto d-grid"><button class="btn btn-primary"><x-icon name="search" class="icon-md" />{{ __('Search') }}</button></div>
            </form>
        </div>
    </section>

    <div class="tm-wrap py-5">
        <p class="text-ink-soft mb-3">{{ trans_choice(':count clinics', $vets->total()) }}</p>
        <div class="d-grid gap-4">
            @forelse ($vets as $vet)
                <article class="card border-0" data-reveal>
                    <div class="card-body p-4">
                        <div class="row g-4 g-lg-5">
                            <div class="col-lg-5">
                                <h2 class="tm-lede fs-4 mb-1"><a href="{{ route('vets.show', $vet) }}" class="link-quiet">{{ $vet->clinic_name }}, {{ $vet->city }}</a></h2>
                                <p class="fw-semibold mb-2">{{ $vet->species_treated }}</p>
                                <p class="text-ink-soft mb-3" style="max-width: 60ch" dir="auto">{{ $vet->bio }}</p>
                                <p class="d-flex flex-wrap column-gap-4 row-gap-1 small text-ink-soft mb-0">
                                    @if ($vet->address)<span class="d-inline-flex align-items-center gap-1"><x-icon name="pin" class="icon-sm" />{{ $vet->address }}</span>@endif
                                    @if ($vet->opening_hours)<span class="d-inline-flex align-items-center gap-1"><x-icon name="clock" class="icon-sm" />{{ $vet->opening_hours }}</span>@endif
                                </p>
                            </div>
                            <div class="col-lg-7">
                                <table class="table table-tm mb-0">
                                    <thead><tr><th scope="col">{{ __('Service') }}</th><th scope="col" class="text-end">{{ __('Time') }}</th><th scope="col" class="text-end">{{ __('Price') }}</th></tr></thead>
                                    <tbody>
                                    @foreach ($vet->services->take(4) as $s)
                                        <tr><td class="fw-semibold">{{ $s->name }}</td><td class="text-end text-ink-soft">{{ trans_choice(':count min', $s->duration_minutes) }}</td><td class="text-end fw-semibold">{{ $s->priceLabel() }}</td></tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <a href="{{ route('vets.show', $vet) }}" class="btn btn-primary mt-3">{{ __('View clinic & book') }} <x-icon name="arrow-right" class="icon-sm icon-flip" /></a>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="section-rule py-3">
                    <h2 class="tm-lede fs-4">{{ __('No clinics match that search.') }}</h2>
                    <p class="text-ink-soft">{{ __('Try a different service or town.') }}</p>
                    <a href="{{ route('vets.index') }}" class="btn btn-outline-dark">{{ __('Show all clinics') }}</a>
                </div>
            @endforelse
        </div>
        <div class="mt-5">{{ $vets->links() }}</div>
    </div>
</x-layout>
