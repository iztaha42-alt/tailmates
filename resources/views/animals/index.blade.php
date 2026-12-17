@php
    $active = fn ($key, $value) => ($filters[$key] ?? null) === $value;
    $link = fn (array $change) => route('animals.index', array_filter(array_merge(request()->except('page'), $change), fn ($v) => $v !== null && $v !== ''));
    $rulesActive = !empty(array_diff_key($filters, ['q' => 1, 'sort' => 1]));
@endphp
<x-layout :title="$category ? __($category->name) : __('Adopt')">
    <div class="d-flex flex-column flex-lg-row mx-auto" style="max-width: 1440px">
        {{-- The index rail: numbered sections and filters. Collapsible on phones, always open on desktop. --}}
        <aside class="tm-rail">
            <button class="tm-rail-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="{{ $rulesActive ? 'true' : 'false' }}" aria-controls="filters">
                <span class="d-flex align-items-center gap-2"><x-icon name="filter" class="icon-sm" /> {{ __('Classes & filters') }}</span>
                <span class="small"><span class="when-closed">{{ __('Show') }}</span><span class="when-open">{{ __('Hide') }}</span></span>
            </button>
            <div id="filters" @class(['collapse d-lg-block', 'show' => $rulesActive])>
                <div class="px-4 pb-4 pt-lg-4">
                    <h2 class="rail-head">{{ __('Classes') }}</h2>
                    <div class="list-group mx-n2">
                        <a href="{{ $link(['category' => null]) }}" @class(['list-group-item list-group-item-action', 'active' => !$category]) @if(!$category) aria-current="page" @endif>
                            <span class="tm-code small">100</span><span class="flex-grow-1">{{ __('All animals') }}</span><span class="small">{{ $totalAvailable }}</span></a>
                        @foreach ($categories as $c)
                            <a href="{{ $link(['category' => $c->slug]) }}" @class(['list-group-item list-group-item-action', 'active' => $category?->is($c)]) @if($category?->is($c)) aria-current="page" @endif>
                                <span class="tm-code small">{{ $c->code }}</span><x-icon :name="$c->icon()" class="icon-sm" /><span class="flex-grow-1">{{ __($c->name) }}</span><span class="small">{{ $c->animals_count }}</span></a>
                        @endforeach
                    </div>

                    <form method="get" action="{{ route('animals.index') }}" class="mt-4 d-grid gap-4">
                        @foreach (['category', 'q', 'sort'] as $keep)
                            @if (!empty($filters[$keep]))<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endif
                        @endforeach
                        @foreach ([['size', __('Size'), \App\Models\Animal::SIZES], ['sex', __('Sex'), \App\Models\Animal::SEXES], ['age', __('Age'), collect(\App\Models\Animal::AGES)->map->label->all()]] as [$key, $label, $options])
                            <fieldset>
                                <legend class="rail-head">{{ $label }}</legend>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="{{ $key }}" id="r-{{ $key }}-any" value="" @checked(empty($filters[$key]))>
                                    <label class="form-check-label" for="r-{{ $key }}-any">{{ __('Any') }}</label>
                                </div>
                                @foreach ($options as $value => $text)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="{{ $key }}" id="r-{{ $key }}-{{ $value }}" value="{{ $value }}" @checked($active($key, $value))>
                                        <label class="form-check-label" for="r-{{ $key }}-{{ $value }}">{{ __($text) }}</label>
                                    </div>
                                @endforeach
                            </fieldset>
                        @endforeach
                        <div>
                            <label for="f-city" class="rail-head d-block">{{ __('Town') }}</label>
                            <input id="f-city" name="city" value="{{ $filters['city'] ?? '' }}" placeholder="{{ __('Any town') }}" class="form-control">
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-light flex-grow-1">{{ __('Apply filters') }}</button>
                            @if (array_diff_key($filters, ['category' => 1, 'q' => 1, 'sort' => 1]))
                                <a href="{{ $link(['size' => null, 'sex' => null, 'age' => null, 'city' => null]) }}" class="btn btn-outline-light">{{ __('Clear') }}</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </aside>

        <section class="flex-grow-1 px-3 px-lg-5 py-4" style="min-width: 0" aria-labelledby="results-h">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div>
                    <h1 id="results-h" class="tm-heading tm-title mb-1">
                        @if ($category) <span class="tm-code" style="color: var(--tm-purple)">{{ $category->code }}</span> {{ __($category->name) }} @else {{ __('All entries') }} @endif
                    </h1>
                    <p class="text-ink-soft mb-0">
                        @if (!empty($filters['q'])){{ trans_choice(':count results for “:query”', $animals->total(), ['query' => $filters['q']]) }}@else{{ trans_choice(':count results', $animals->total()) }}@endif
                    </p>
                </div>
                <form method="get" action="{{ route('animals.index') }}" class="d-flex align-items-center gap-2">
                    @foreach (array_diff_key($filters, ['sort' => 1]) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <label for="sort" class="small fw-semibold text-ink-soft">{{ __('Sort') }}</label>
                    <select id="sort" name="sort" onchange="this.form.requestSubmit()" class="form-select w-auto py-2">
                        @foreach ($sorts as $k => $label)<option value="{{ $k }}" @selected(($filters['sort'] ?? 'newest') === $k)>{{ __($label) }}</option>@endforeach
                    </select>
                    <noscript><button class="btn btn-outline-dark btn-sm">{{ __('Sort') }}</button></noscript>
                </form>
            </div>

            @if ($animals->isEmpty())
                <div class="card p-4 p-lg-5 mt-5" style="max-width: 34rem">
                    <h2 class="tm-lede fs-4">{{ __('No animals match those filters') }}</h2>
                    <p class="text-ink-soft">{{ __('Try another town or age, or look in every class. New animals are entered every week.') }}</p>
                    <div><a href="{{ route('animals.index') }}" class="btn btn-primary mt-2">{{ __('Show all animals') }}</a></div>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-4 mt-2" data-reveal-group>
                    @foreach ($animals as $animal)<div class="col"><x-listing :animal="$animal" :newest="$loop->first && $animals->onFirstPage() && ($filters['sort'] ?? 'newest') === 'newest'" /></div>@endforeach
                </div>
                <div class="mt-5">{{ $animals->links() }}</div>
            @endif
        </section>
    </div>
</x-layout>
