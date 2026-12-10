@php
    $active = fn ($key, $value) => ($filters[$key] ?? null) === $value;
    $link = fn (array $change) => route('animals.index', array_filter(array_merge(request()->except('page'), $change), fn ($v) => $v !== null && $v !== ''));
@endphp
<x-layout :title="$category?->name ?? 'Adopt'">
    <div class="mx-auto flex max-w-[1440px] flex-col lg:flex-row">
        {{-- The index rail: numbered sections and filters. --}}
        <aside class="bg-salmon lg:min-h-[calc(100vh-72px)] lg:w-[280px] lg:shrink-0">
            <details class="group" data-open-desktop @if(!empty(array_diff_key($filters, ['q' => 1, 'sort' => 1]))) open @endif>
                <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 font-semibold lg:hidden [&::-webkit-details-marker]:hidden">
                    <span class="flex items-center gap-2"><x-icon name="filter" class="size-4" /> Sections &amp; filters</span>
                    <span class="text-sm text-ink/85 group-open:hidden">Show</span><span class="hidden text-sm text-ink/85 group-open:inline">Hide</span>
                </summary>
                <div class="px-5 pb-6 lg:block lg:px-6 lg:py-7">
                    <h2 class="lede text-[15px]">Pets &amp; animals</h2>
                    <ul class="mt-2">
                        <li><a href="{{ $link(['category' => null]) }}" @class(['-mx-2 flex items-baseline gap-3 border-b border-ink/15 px-2 py-2.5 font-semibold hover:underline decoration-2', 'bg-salmon-deep font-bold' => !$category]) @if(!$category) aria-current="page" @endif>
                            <span class="code-num w-9 text-[13px] text-ink/85">100</span><span class="flex-1">All animals</span><span class="text-sm text-ink/85">{{ $totalAvailable }}</span></a></li>
                        @foreach ($categories as $c)
                            <li><a href="{{ $link(['category' => $c->slug]) }}" @class(['-mx-2 flex items-baseline gap-3 border-b border-ink/15 px-2 py-2.5 font-semibold hover:underline decoration-2', 'bg-salmon-deep font-bold' => $category?->is($c)]) @if($category?->is($c)) aria-current="page" @endif>
                                <span class="code-num w-9 text-[13px] text-ink/85">{{ $c->code }}</span><span class="flex-1">{{ $c->name }}</span><span class="text-sm text-ink/85">{{ $c->animals_count }}</span></a></li>
                        @endforeach
                    </ul>

                    <form method="get" action="{{ route('animals.index') }}" class="mt-7 space-y-6">
                        @foreach (['category', 'q', 'sort'] as $keep)
                            @if (!empty($filters[$keep]))<input type="hidden" name="{{ $keep }}" value="{{ $filters[$keep] }}">@endif
                        @endforeach
                        @foreach ([['size', 'Size', \App\Models\Animal::SIZES], ['sex', 'Sex', \App\Models\Animal::SEXES], ['age', 'Age', collect(\App\Models\Animal::AGES)->map->label->all()]] as [$key, $label, $options])
                            <fieldset>
                                <legend class="lede text-[15px]">{{ $label }}</legend>
                                <div class="mt-2 space-y-1">
                                    <label class="flex cursor-pointer items-center gap-2.5 py-1"><input type="radio" name="{{ $key }}" value="" @checked(empty($filters[$key])) class="size-4"> Any</label>
                                    @foreach ($options as $value => $text)
                                        <label class="flex cursor-pointer items-center gap-2.5 py-1"><input type="radio" name="{{ $key }}" value="{{ $value }}" @checked($active($key, $value)) class="size-4"> {{ $text }}</label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                        <div>
                            <label for="f-city" class="lede text-[15px]">Town</label>
                            <input id="f-city" name="city" value="{{ $filters['city'] ?? '' }}" placeholder="Any town" class="input mt-2 border-ink/30">
                        </div>
                        <div class="flex gap-2">
                            <button class="btn-ink flex-1">Apply filters</button>
                            @if (array_diff_key($filters, ['category' => 1, 'q' => 1, 'sort' => 1]))
                                <a href="{{ $link(['size' => null, 'sex' => null, 'age' => null, 'city' => null]) }}" class="btn border border-ink/30 hover:border-ink">Clear</a>
                            @endif
                        </div>
                    </form>
                </div>
            </details>
        </aside>

        <section class="min-w-0 flex-1 px-5 py-7 lg:px-10" aria-labelledby="results-h">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 id="results-h" class="heading text-[clamp(1.9rem,3vw,2.4rem)]">
                        @if ($category) <span class="code-num text-ink-soft">{{ $category->code }}</span> {{ $category->name }} looking for a home @else Animals looking for a home @endif
                    </h1>
                    <p class="mt-1 text-ink-soft">
                        {{ $animals->total() }} {{ str('result')->plural($animals->total()) }}@if (!empty($filters['q'])) for “{{ $filters['q'] }}”@endif
                    </p>
                </div>
                <form method="get" action="{{ route('animals.index') }}" class="flex items-center gap-2">
                    @foreach (array_diff_key($filters, ['sort' => 1]) as $k => $v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endforeach
                    <label for="sort" class="text-sm font-semibold text-ink-soft">Sort</label>
                    <select id="sort" name="sort" onchange="this.form.requestSubmit()" class="input w-auto py-2">
                        @foreach ($sorts as $k => $label)<option value="{{ $k }}" @selected(($filters['sort'] ?? 'newest') === $k)>{{ $label }}</option>@endforeach
                    </select>
                    <noscript><button class="btn-quiet btn-sm">Sort</button></noscript>
                </form>
            </div>

            @if ($animals->isEmpty())
                <div class="mt-10 max-w-lg border-t-[3px] border-ink pt-5">
                    <h2 class="lede text-2xl">No animals match those filters.</h2>
                    <p class="mt-2 text-ink-soft">Try another town or age, or look in all sections. New animals are listed every week.</p>
                    <a href="{{ route('animals.index') }}" class="btn-ink mt-5">Show all animals</a>
                </div>
            @else
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 md:grid-cols-3 xl:grid-cols-4">
                    @foreach ($animals as $animal)<x-listing :animal="$animal" />@endforeach
                </div>
                <div class="mt-10">{{ $animals->links() }}</div>
            @endif
        </section>
    </div>
</x-layout>
