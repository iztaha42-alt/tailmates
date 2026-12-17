<x-layout :title="$shelter->name">
    <section class="bg-ring">
        <div class="tm-wrap py-5">
            <nav aria-label="{{ __('Breadcrumb') }}" class="mb-4">
                <ol class="breadcrumb" style="--bs-breadcrumb-divider-color: var(--tm-on-purple); --bs-breadcrumb-item-active-color: var(--tm-on-purple)">
                    <li class="breadcrumb-item"><a href="{{ route('shelters.index') }}" class="text-white">{{ __('Shelters & rescues') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $shelter->name }}</li>
                </ol>
            </nav>
            <div class="row g-4 align-items-end">
                <div class="col-lg-7 d-flex align-items-center gap-4">
                    <span class="exhibitor-mark bg-white" style="width:5rem;height:5rem;font-size:2rem;color:var(--tm-purple)" aria-hidden="true">{{ str($shelter->name)->substr(0, 1)->upper() }}</span>
                    <div>
                        <h1 class="tm-heading tm-title text-white mb-2">{{ $shelter->name }}</h1>
                        <p class="fs-17 fw-semibold text-on-purple mb-0">{{ __(':kind in :city', ['kind' => $shelter->kindLabel(), 'city' => $shelter->city]) }}</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <dl class="row g-3 mb-0 text-white">
                        <div class="col-6"><dt class="small text-on-purple fw-semibold">{{ __('Waiting now') }}</dt><dd class="tm-heading fs-1 mb-0">{{ $animals->count() }}</dd></div>
                        <div class="col-6"><dt class="small text-on-purple fw-semibold">{{ __('Rosettes won') }}</dt><dd class="tm-heading fs-1 mb-0">{{ $adoptedCount }}</dd></div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    <div class="tm-wrap py-5">
        <div class="row g-5">
            <aside class="col-lg-4 order-lg-2">
                <div class="card p-4">
                    <h2 class="tm-lede fs-5 mb-3">{{ __('Visit') }}</h2>
                    <table class="table table-facts mb-0">
                        @if ($shelter->address)<tr><th scope="row">{{ __('Address') }}</th><td>{{ $shelter->address }}, {{ $shelter->city }}</td></tr>@else<tr><th scope="row">{{ __('Town') }}</th><td>{{ $shelter->city }}</td></tr>@endif
                        @if ($shelter->opening_hours)<tr><th scope="row">{{ __('Hours') }}</th><td>{{ $shelter->opening_hours }}</td></tr>@endif
                        @if ($shelter->phone)<tr><th scope="row">{{ __('Phone') }}</th><td><a href="tel:{{ preg_replace('/[^0-9+]/', '', $shelter->phone) }}">{{ $shelter->phone }}</a></td></tr>@endif
                        @if ($shelter->website)<tr><th scope="row">{{ __('Website') }}</th><td class="text-break"><a href="{{ $shelter->website }}" rel="noopener nofollow" target="_blank">{{ str($shelter->website)->after('://')->rtrim('/') }}</a></td></tr>@endif
                    </table>
                </div>
            </aside>
            <div class="col-lg-8">
                @if ($shelter->about)
                    <section aria-labelledby="about-shelter-h" class="mb-5">
                        <h2 id="about-shelter-h" class="tm-heading tm-h3 mb-3">{{ __('About :name', ['name' => $shelter->name]) }}</h2>
                        <div class="mw-prose lh-relaxed fs-17" dir="auto">{!! nl2br(e($shelter->about)) !!}</div>
                    </section>
                @endif
                <section aria-labelledby="entries-h">
                    <h2 id="entries-h" class="tm-heading tm-h3 mb-4">{{ __('Their entries') }}</h2>
                    @if ($animals->isEmpty())
                        <p class="text-ink-soft">{{ __('No animals waiting right now. Check back soon.') }}</p>
                    @else
                        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4" data-reveal-group>
                            @foreach ($animals as $animal)<div class="col"><x-listing :animal="$animal" /></div>@endforeach
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</x-layout>
