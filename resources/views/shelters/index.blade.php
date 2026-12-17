<x-layout :title="__('Shelters & rescues')">
    <section class="bg-ring">
        <div class="tm-wrap py-5">
            <div class="row g-4 align-items-end py-lg-3">
                <div class="col-lg-6">
                    <h1 class="tm-heading tm-title text-white mb-3">{{ __('Shelters & rescues') }}</h1>
                    <p class="fs-17 text-on-purple mb-0" style="max-width: 46ch">{{ __('The organisations entering animals on Tailmates. Open one to see where they are, when to visit, and every animal they have waiting.') }}</p>
                </div>
                <div class="col-lg-6">
                    <form method="get" action="{{ route('shelters.index') }}" class="ring-search" role="search" aria-label="{{ __('Find a shelter') }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-sm">
                                <label for="s-q" class="visually-hidden">{{ __('Name') }}</label>
                                <input id="s-q" name="q" value="{{ $filters['q'] ?? '' }}" type="search" placeholder="{{ __('Shelter name') }}" class="form-control">
                            </div>
                            <div class="col-sm">
                                <label for="s-city" class="visually-hidden">{{ __('Town') }}</label>
                                <input id="s-city" name="city" value="{{ $filters['city'] ?? '' }}" list="s-cities" placeholder="{{ __('Town') }}" class="form-control" autocomplete="address-level2">
                                <datalist id="s-cities">@foreach ($cities as $c)<option value="{{ $c }}">@endforeach</datalist>
                            </div>
                            <div class="col-sm-auto d-grid"><button class="btn btn-primary"><x-icon name="search" class="icon-md" />{{ __('Search') }}</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="tm-wrap py-5" aria-labelledby="list-h">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <h2 id="list-h" class="tm-heading tm-h3 mb-0">{{ trans_choice(':count organisations', $shelters->total()) }}</h2>
            <nav class="d-flex flex-wrap gap-2" aria-label="{{ __('Filter by kind') }}">
                @foreach (['' => 'All'] + \App\Models\ShelterProfile::KINDS_PLURAL as $value => $label)
                    @php $active = ($filters['kind'] ?? '') === $value; @endphp
                    <a href="{{ route('shelters.index', array_filter(['kind' => $value, 'q' => $filters['q'] ?? null, 'city' => $filters['city'] ?? null])) }}"
                       @class(['btn btn-sm', 'btn-primary' => $active, 'btn-outline-dark' => ! $active]) @if($active) aria-current="true" @endif>{{ __($label) }}</a>
                @endforeach
            </nav>
        </div>

        @if ($shelters->isEmpty())
            <div class="card p-4 p-lg-5 text-center">
                <h3 class="tm-lede fs-4 mb-2">{{ __('No shelters match that search') }}</h3>
                <p class="text-ink-soft mb-3">{{ __('Try another town, or clear the search to see them all.') }}</p>
                <div><a href="{{ route('shelters.index') }}" class="btn btn-outline-dark">{{ __('Show all shelters') }}</a></div>
            </div>
        @else
            <ul class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4 list-unstyled mb-0" data-reveal-group>
                @foreach ($shelters as $shelter)<li class="col"><x-exhibitor :shelter="$shelter" /></li>@endforeach
            </ul>
            <div class="mt-5">{{ $shelters->links() }}</div>
        @endif

        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 mt-5 pt-4 border-top">
            <div>
                <h2 class="tm-heading tm-h3 mb-1">{{ __('Run a shelter or rescue?') }}</h2>
                <p class="text-ink-soft mb-0">{{ __('Join free. Your animals are listed under your organisation, with your own page.') }}</p>
            </div>
            <a href="{{ route('register', ['as' => 'shelter']) }}" class="btn btn-primary btn-lg">{{ __('Join as a shelter') }}</a>
        </div>
    </section>
</x-layout>
