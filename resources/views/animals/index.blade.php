@php
    $active = fn ($key, $value) => ($filters[$key] ?? null) === $value;
    $link = fn (array $change) => route('animals.index', array_filter(array_merge(request()->except('page'), $change), fn ($v) => $v !== null && $v !== ''));
    $rulesActive = !empty(array_diff_key($filters, ['q' => 1, 'sort' => 1]));
@endphp
<x-layout :title="$category?->name ?? 'Adopt'">
    <div class="d-flex flex-column flex-lg-row mx-auto" style="max-width: 1440px">
        {{-- The index rail: numbered sections and filters. Collapsible on phones, always open on desktop. --}}
        <aside class="tm-rail">
            <button class="tm-rail-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#filters" aria-expanded="{{ $rulesActive ? 'true' : 'false' }}" aria-controls="filters">
                <span class="d-flex align-items-center gap-2"><x-icon name="filter" class="icon-sm" /> Sections &amp; filters</span>
                <span class="small"><span class="when-closed">Show</span><span class="when-open">Hide</span></span>
            </button>
            <div id="filters" @class(['collapse d-lg-block', 'show' => $rulesActive])>
                <div class="px-4 pb-4 pt-lg-4">
                    <h2 class="tm-lede tm-small-lede mb-2">Pets &amp; animals</h2>
                    <div class="list-group list-group-flush mx-n2">
                        <a href="{{ $link(['category' => null]) }}" @class(['list-group-item list-group-item-action', 'active' => !$category]) @if(!$category) aria-current="page" @endif>
                            <span class="tm-code small" style="width: 2.25rem">100</span><span class="flex-grow-1">All animals</span><span class="small">{{ $totalAvailable }}</span></a>
                        @foreach ($categories as $c)
                            <a href="{{ $link(['category' => $c->slug]) }}" @class(['list-group-item list-group-item-action', 'active' => $category?->is($c)]) @if($category?->is($c)) aria-current="page" @endif>
                                <span class="tm-code small" style="width: 2.25rem">{{ $c->code }}</span><span class="flex-grow-1">{{ $c->name }}</span><span class="small">{{ $c->animals_count }}</span></a>
                        @endforeach
                    </div>

                    <form method="get" action="{{ route('animals.index') }}" class="mt-4 d-grid gap-4">
                        @foreach (['category', 'q', 'sort'] as $keep)
                            @if (!empty($filters[$keep]))<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endif
                        @endforeach
                        @foreach ([['size', 'Size', \App\Models\Animal::SIZES], ['sex', 'Sex', \App\Models\Animal::SEXES], ['age', 'Age', collect(\App\Models\Animal::AGES)->map->label->all()]] as [$key, $label, $options])
                            <fieldset>
                                <legend class="tm-lede tm-small-lede mb-2">{{ $label }}</legend>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="{{ $key }}" id="r-{{ $key }}-any" value="" @checked(empty($filters[$key]))>
                                    <label class="form-check-label" for="r-{{ $key }}-any">Any</label>
                                </div>
                                @foreach ($options as $value => $text)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="{{ $key }}" id="r-{{ $key }}-{{ $value }}" value="{{ $value }}" @checked($active($key, $value))>
                                        <label class="form-check-label" for="r-{{ $key }}-{{ $value }}">{{ $text }}</label>
                                    </div>
                                @endforeach
                            </fieldset>
                        @endforeach
                        <div>
                            <label for="f-city" class="tm-lede tm-small-lede mb-2">Town</label>
                            <input id="f-city" name="city" value="{{ $filters['city'] ?? '' }}" placeholder="Any town" class="form-control">
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-dark flex-grow-1">Apply filters</button>
                            @if (array_diff_key($filters, ['category' => 1, 'q' => 1, 'sort' => 1]))
                                <a href="{{ $link(['size' => null, 'sex' => null, 'age' => null, 'city' => null]) }}" class="btn btn-outline-dark">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </aside>

        <section class="flex-grow-1 px-3 px-lg-5 py-4" style="min-width: 0" aria-labelledby="results-h">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                <div>
                    <h1 id="results-h" class="tm-heading mb-1" style="font-size: clamp(1.9rem, 3vw, 2.4rem)">
                        @if ($category) <span class="tm-code text-ink-soft">{{ $category->code }}</span> {{ $category->name }} looking for a home @else Animals looking for a home @endif
                    </h1>
                    <p class="text-ink-soft mb-0">
                        {{ $animals->total() }} {{ str('result')->plural($animals->total()) }}@if (!empty($filters['q'])) for “{{ $filters['q'] }}”@endif
                    </p>
                </div>
                <form method="get" action="{{ route('animals.index') }}" class="d-flex align-items-center gap-2">
                    @foreach (array_diff_key($filters, ['sort' => 1]) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <label for="sort" class="small fw-semibold text-ink-soft">Sort</label>
                    <select id="sort" name="sort" onchange="this.form.requestSubmit()" class="form-select w-auto py-2">
                        @foreach ($sorts as $k => $label)<option value="{{ $k }}" @selected(($filters['sort'] ?? 'newest') === $k)>{{ $label }}</option>@endforeach
                    </select>
                    <noscript><button class="btn btn-outline-dark btn-sm">Sort</button></noscript>
                </form>
            </div>

            @if ($animals->isEmpty())
                <div class="section-rule mt-5" style="max-width: 32rem">
                    <h2 class="tm-lede fs-4">No animals match those filters.</h2>
                    <p class="text-ink-soft">Try another town or age, or look in all sections. New animals are listed every week.</p>
                    <a href="{{ route('animals.index') }}" class="btn btn-dark mt-2">Show all animals</a>
                </div>
            @else
                <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 gx-3 gx-md-4 gy-5 mt-0">
                    @foreach ($animals as $animal)<div class="col"><x-listing :animal="$animal" /></div>@endforeach
                </div>
                <div class="mt-5">{{ $animals->links() }}</div>
            @endif
        </section>
    </div>
</x-layout>
