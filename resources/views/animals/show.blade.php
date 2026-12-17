@php
    $record = [
        [__('Vaccinated'), $animal->vaccinated],
        [$animal->sex === 'female' ? __('Spayed') : __('Neutered'), $animal->neutered],
        [__('Good with children'), $animal->good_with_kids],
        [__('Good with other pets'), $animal->good_with_pets],
    ];
@endphp
<x-layout :title="$animal->name">
    <div class="tm-wrap py-4 py-lg-5">
        <nav aria-label="{{ __('Breadcrumb') }}">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('animals.index') }}">{{ __('Adopt') }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('animals.index', ['category' => $animal->category->slug]) }}">{{ $animal->category->code }} {{ __($animal->category->name) }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $animal->name }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 mt-0">
            <div class="col-lg-5">
                <div class="sticky-lg-top position-relative" style="top: 1.5rem">
                    @if ($animal->status === 'adopted')<x-rosette class="rosette-lg lands" />@endif
                    <x-photo :animal="$animal" travel class="shadow-tm" style="border-radius: var(--tm-radius)" />
                    @if ($animal->photo_credit)
                        <p class="mt-2 mb-0 text-ink-soft" style="font-size: .75rem">{{ __('Photo:') }} <a href="{{ $animal->photo_credit }}" rel="noopener" target="_blank">Wikimedia Commons</a> {{ __('(demo image)') }}</p>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <p class="entry-no tm-code fs-6 mb-1">{{ $animal->entryNumber() }} · {{ $animal->category->code }} {{ __($animal->category->name) }}</p>
                <h1 class="tm-heading tm-display mb-2" style="font-size: clamp(2.6rem, 5vw, 4.5rem)">{{ $animal->name }}</h1>
                <p class="fs-5 fw-semibold mb-3">{{ $animal->recordLine() }}</p>
                <p class="d-flex flex-wrap align-items-center column-gap-3 row-gap-1 text-ink-soft mb-0">
                    <span class="d-inline-flex align-items-center gap-1"><x-icon name="pin" class="icon-sm" />{{ $animal->city }}</span>
                    @if ($animal->owner->isShelter() && $animal->owner->shelterProfile)
                        <span class="d-inline-flex align-items-center gap-1"><x-icon name="house-heart" class="icon-sm" />{{ __('Entered by') }} <a href="{{ route('shelters.show', $animal->owner->shelterProfile) }}" class="fw-bold">{{ $animal->owner->shelterProfile->name }}</a></span>
                    @else
                        <span>{{ __('Entered by :name', ['name' => $animal->owner->name]) }}</span>
                    @endif
                    <span>{{ $animal->created_at->diffForHumans() }}</span>
                    @if ($animal->status !== 'available')<x-status :status="$animal->status" :labels="\App\Models\Animal::STATUSES" />@endif
                </p>

                <div class="row g-4 mt-2">
                    <div class="col-xl-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <table class="table table-facts mb-0">
                                    <caption class="visually-hidden">{{ __('Details') }}</caption>
                                    <tr><th scope="row">{{ __('Class') }}</th><td>{{ __($animal->category->name) }}</td></tr>
                                    <tr><th scope="row">{{ __('Breed') }}</th><td>{{ $animal->breed ?: __('Not known') }}</td></tr>
                                    <tr><th scope="row">{{ __('Sex') }}</th><td>{{ __(\App\Models\Animal::SEXES[$animal->sex]) }}</td></tr>
                                    <tr><th scope="row">{{ __('Age') }}</th><td>{{ $animal->ageLabel() }}</td></tr>
                                    <tr><th scope="row">{{ __('Size') }}</th><td>{{ __(\App\Models\Animal::SIZES[$animal->size]) }}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="card h-100">
                            <div class="card-body">
                                <h2 class="tm-lede fs-5 mb-2">{{ __('Health & home record') }}</h2>
                                <ul class="list-group list-group-flush" style="--bs-list-group-bg: transparent; --bs-list-group-item-padding-x: 0">
                                    @foreach ($record as [$label, $yes])
                                        <li class="list-group-item d-flex align-items-center gap-2">
                                            <span @class(['d-inline-flex align-items-center justify-content-center rounded-circle', 'bg-success text-white' => $yes, 'bg-body-secondary text-ink-soft' => !$yes]) style="width: 1.25rem; height: 1.25rem">
                                                <x-icon :name="$yes ? 'check' : 'x'" class="icon-xs" />
                                            </span>
                                            <span @class(['fw-semibold' => $yes, 'text-ink-soft' => !$yes])>{{ $label }}<span class="visually-hidden">: {{ $yes ? __('yes') : __('no or not known') }}</span></span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 mw-prose">
                    <h2 class="tm-heading tm-h3 mb-2">{{ __('About :name', ['name' => $animal->name]) }}</h2>
                    <p class="fs-17 lh-relaxed mb-0" style="white-space: pre-line" dir="auto">{{ $animal->description }}</p>
                </div>

                {{-- The one action on this page. --}}
                <div id="request" class="card border-0 mt-5 mw-prose" style="scroll-margin-top: 1.5rem">
                    <div class="card-body p-4">
                    @if ($isOwner)
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <h2 class="tm-heading tm-h3 me-auto mb-0">{{ __('Your listing') }}</h2>
                            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-outline-dark"><x-icon name="pencil" class="icon-sm" />{{ __('Edit') }}</a>
                            <form method="post" action="{{ route('animals.destroy', $animal) }}" data-confirm="{{ __("Remove :name's listing? This can't be undone.", ['name' => $animal->name]) }}">
                                @csrf @method('delete')
                                <button class="btn btn-outline-dark text-danger"><x-icon name="trash" class="icon-sm" />{{ __('Remove') }}</button>
                            </form>
                        </div>
                        <h3 class="tm-lede fs-5 mt-4 mb-0">{{ __('Adoption requests') }} <span class="badge rounded-pill text-bg-primary align-text-top">{{ $requests->count() }}</span></h3>
                        <div class="list-group list-group-flush" style="--bs-list-group-bg: transparent; --bs-list-group-item-padding-x: 0">
                        @forelse ($requests as $r)
                            <div class="list-group-item py-3">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <p class="fw-semibold mb-0">{{ $r->adopter->name }}</p>
                                    <x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" />
                                    <p class="small text-ink-soft mb-0">{{ $r->created_at->diffForHumans() }}</p>
                                </div>
                                <p class="mt-2 mb-1" dir="auto">{{ $r->message }}</p>
                                <p class="small text-ink-soft mb-0">{{ $r->adopter->email }}@if ($r->phone) · {{ $r->phone }}@endif</p>
                                @if ($r->status === 'pending' && $animal->status !== 'adopted')
                                    <div class="d-flex gap-2 mt-3">
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}" data-confirm="{{ __('Approve :adopter? :name will be marked adopted and other pending requests declined.', ['adopter' => $r->adopter->name, 'name' => $animal->name]) }}">
                                            @csrf @method('patch')<input type="hidden" name="status" value="approved">
                                            <button class="btn btn-primary btn-sm"><x-icon name="check" class="icon-sm" />{{ __('Approve and award the rosette') }}</button>
                                        </form>
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}">
                                            @csrf @method('patch')<input type="hidden" name="status" value="declined">
                                            <button class="btn btn-outline-dark btn-sm">{{ __('Decline') }}</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="mt-2 mb-0 text-ink-soft">{{ __("No requests yet. They'll appear here and on your dashboard.") }}</p>
                        @endforelse
                        </div>
                    @elseif ($myRequest)
                        <h2 class="tm-heading tm-h3">{{ __("You've asked to adopt :name", ['name' => $animal->name]) }}</h2>
                        <p class="d-flex align-items-center gap-2 mt-2">{{ __('Status:') }} <x-status :status="$myRequest->status" :labels="\App\Models\AdoptionRequest::STATUSES" /></p>
                        <p class="text-ink-soft mb-0">
                            @switch($myRequest->status)
                                @case('approved') {{ __(":name approved your request. They'll contact you at :email to arrange the handover.", ['name' => $animal->owner->name, 'email' => auth()->user()->email]) }} @break
                                @case('declined') {{ __(':name chose another home this time.', ['name' => $animal->owner->name]) }} @break
                                @default {{ __(":name hasn't replied yet. You'll see the answer on your dashboard.", ['name' => $animal->owner->name]) }}
                            @endswitch
                        </p>
                    @elseif ($animal->status !== 'available')
                        <h2 class="tm-heading tm-h3">{{ __(":name isn't taking new requests", ['name' => $animal->name]) }}</h2>
                        <p class="text-ink-soft mt-2 mb-0">{{ $animal->status === 'reserved' ? __('This animal is reserved.') : __('This animal is adopted.') }} <a href="{{ route('animals.index', ['category' => $animal->category->slug]) }}" class="fw-semibold">{{ __('See other :class', ['class' => str(__($animal->category->name))->lower()]) }}</a>.</p>
                    @else
                        <h2 class="tm-heading tm-h3">{{ __('Ask to adopt :name', ['name' => $animal->name]) }}</h2>
                        @auth
                            <p class="text-ink-soft mb-0">{{ __(':name reads every request and picks the best home. Adoption on Tailmates is always free.', ['name' => $animal->owner->name]) }}</p>
                            <form method="post" action="{{ route('adoption-requests.store', $animal) }}" class="mt-4 d-grid gap-3">
                                @csrf
                                <x-field name="message" type="textarea" :label="__('Tell :name about your home', ['name' => $animal->owner->name])" rows="5" required
                                         :placeholder="__('Who lives with you, other pets, garden or flat, how many hours the animal would be alone...')" />
                                <x-field name="phone" type="tel" :label="__('Phone (optional)')" :hint="__('Shared only with :name.', ['name' => $animal->owner->name])" style="max-width: 20rem" autocomplete="tel" />
                                <div><button class="btn btn-primary btn-lg">{{ __('Send adoption request') }}</button></div>
                            </form>
                        @else
                            <p class="text-ink-soft mb-0">{{ __("Only registered members can ask to adopt. Create a free account (it takes a minute) and you'll come straight back here to send :name your request.", ['name' => $animal->owner->name]) }}</p>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Create an account to adopt') }}</a>
                                <a href="{{ route('login') }}" class="btn btn-outline-dark">{{ __('I already have an account') }}</a>
                            </div>
                        @endauth
                    @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($similar->isNotEmpty())
            <section aria-labelledby="similar-h" class="mt-5 pt-4">
                <h2 id="similar-h" class="tm-heading tm-h2 mb-4" data-reveal>{{ __('More in :class', ['class' => $animal->category->code.' '.__($animal->category->name)]) }}</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4" data-reveal-group>
                    @foreach ($similar as $s)<div class="col"><x-listing :animal="$s" /></div>@endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
