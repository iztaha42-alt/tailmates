@php
    $record = [
        ['Vaccinated', $animal->vaccinated],
        [$animal->sex === 'female' ? 'Spayed' : 'Neutered', $animal->neutered],
        ['Good with children', $animal->good_with_kids],
        ['Good with other pets', $animal->good_with_pets],
    ];
@endphp
<x-layout :title="$animal->name">
    <div class="mx-auto max-w-[1440px] px-5 py-6 lg:px-10 lg:py-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft">
            <a href="{{ route('animals.index') }}" class="hover:text-ink hover:underline">Adopt</a>
            <span aria-hidden="true"> / </span>
            <a href="{{ route('animals.index', ['category' => $animal->category->slug]) }}" class="hover:text-ink hover:underline"><span class="code-num">{{ $animal->category->code }}</span> {{ $animal->category->name }}</a>
        </nav>

        <div class="mt-5 grid gap-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-12">
            <div>
                <x-photo :animal="$animal" class="lg:sticky lg:top-6" sizes="(min-width:1024px) 40vw, 100vw" />
                @if ($animal->photo_credit)
                    <p class="mt-2 text-xs text-ink-soft">Photo: <a href="{{ $animal->photo_credit }}" class="underline" rel="noopener" target="_blank">Wikimedia Commons</a> (demo image)</p>
                @endif
            </div>

            <div class="min-w-0">
                <h1 class="lede text-[clamp(1.9rem,3.4vw,3rem)] leading-[1.02]">{{ $animal->lede() }}</h1>
                <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-ink-soft">
                    <span class="flex items-center gap-1"><x-icon name="pin" class="size-4" />{{ $animal->city }}</span>
                    <span>Listed by {{ $animal->owner->name }}</span>
                    <span>{{ $animal->created_at->diffForHumans() }}</span>
                    @if ($animal->status !== 'available')<x-status :status="$animal->status" :labels="\App\Models\Animal::STATUSES" />@endif
                </p>

                <div class="mt-7 grid gap-8 xl:grid-cols-2">
                    <table class="table-facts w-full">
                        <caption class="sr-only">Details</caption>
                        <tr><th scope="row">Section</th><td>{{ $animal->category->name }}</td></tr>
                        <tr><th scope="row">Breed</th><td>{{ $animal->breed ?: 'Not known' }}</td></tr>
                        <tr><th scope="row">Sex</th><td>{{ \App\Models\Animal::SEXES[$animal->sex] }}</td></tr>
                        <tr><th scope="row">Age</th><td>{{ $animal->ageLabel() }}</td></tr>
                        <tr><th scope="row">Size</th><td>{{ \App\Models\Animal::SIZES[$animal->size] }}</td></tr>
                        <tr><th scope="row">Adoption fee</th><td>{{ $animal->feeLabel() }}</td></tr>
                    </table>
                    <div>
                        <h2 class="lede text-[15px]">Health &amp; home record</h2>
                        <ul class="mt-2">
                            @foreach ($record as [$label, $yes])
                                <li class="flex items-center gap-2.5 border-b border-rule py-2 text-[15px]">
                                    <span @class(['grid size-5 place-items-center rounded-full', 'bg-go text-white' => $yes, 'bg-ink/10 text-ink-soft' => !$yes])>
                                        <x-icon :name="$yes ? 'check' : 'x'" class="size-3.5" />
                                    </span>
                                    <span @class(['font-semibold' => $yes, 'text-ink-soft' => !$yes])>{{ $label }}<span class="sr-only">: {{ $yes ? 'yes' : 'no or not known' }}</span></span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="mt-8 max-w-[68ch]">
                    <h2 class="heading text-2xl">About {{ $animal->name }}</h2>
                    <p class="mt-2 whitespace-pre-line text-[17px] leading-relaxed">{{ $animal->description }}</p>
                </div>

                {{-- The one action on this page. --}}
                <div id="request" class="mt-9 max-w-[68ch] border-t-[3px] border-ink pt-5">
                    @if ($isOwner)
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="heading mr-auto text-2xl">Your listing</h2>
                            <a href="{{ route('animals.edit', $animal) }}" class="btn-quiet"><x-icon name="pencil" class="size-4" />Edit</a>
                            <form method="post" action="{{ route('animals.destroy', $animal) }}" data-confirm="Remove {{ $animal->name }}'s listing? This can't be undone.">
                                @csrf @method('delete')
                                <button class="btn-quiet text-signal"><x-icon name="trash" class="size-4" />Remove</button>
                            </form>
                        </div>
                        <h3 class="lede mt-6 text-[15px]">Adoption requests ({{ $requests->count() }})</h3>
                        @forelse ($requests as $r)
                            <div class="border-b border-rule py-4">
                                <div class="flex flex-wrap items-center gap-3">
                                    <p class="font-semibold">{{ $r->adopter->name }}</p>
                                    <x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" />
                                    <p class="text-sm text-ink-soft">{{ $r->created_at->diffForHumans() }}</p>
                                </div>
                                <p class="mt-2">{{ $r->message }}</p>
                                <p class="mt-1 text-sm text-ink-soft">{{ $r->adopter->email }}@if ($r->phone) · {{ $r->phone }}@endif</p>
                                @if ($r->status === 'pending' && $animal->status !== 'adopted')
                                    <div class="mt-3 flex gap-2">
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}" data-confirm="Approve {{ $r->adopter->name }}? {{ $animal->name }} will be marked adopted and other pending requests declined.">
                                            @csrf @method('patch')<input type="hidden" name="status" value="approved">
                                            <button class="btn-ink btn-sm"><x-icon name="check" class="size-4" />Approve</button>
                                        </form>
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}">
                                            @csrf @method('patch')<input type="hidden" name="status" value="declined">
                                            <button class="btn-quiet btn-sm">Decline</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="mt-2 text-ink-soft">No requests yet. They'll appear here and on your dashboard.</p>
                        @endforelse
                    @elseif ($myRequest)
                        <h2 class="heading text-2xl">You've asked to adopt {{ $animal->name }}</h2>
                        <p class="mt-2 flex items-center gap-2">Status: <x-status :status="$myRequest->status" :labels="\App\Models\AdoptionRequest::STATUSES" /></p>
                        <p class="mt-2 text-ink-soft">
                            @switch($myRequest->status)
                                @case('approved') {{ $animal->owner->name }} approved your request. They'll contact you at {{ auth()->user()->email }} to arrange the handover. @break
                                @case('declined') {{ $animal->owner->name }} chose another home this time. @break
                                @default {{ $animal->owner->name }} hasn't replied yet. You'll see the answer on your dashboard.
                            @endswitch
                        </p>
                    @elseif ($animal->status !== 'available')
                        <h2 class="heading text-2xl">{{ $animal->name }} isn't taking new requests</h2>
                        <p class="mt-2 text-ink-soft">This animal is {{ strtolower(\App\Models\Animal::STATUSES[$animal->status]) }}. <a href="{{ route('animals.index', ['category' => $animal->category->slug]) }}" class="font-semibold text-ink underline">See other {{ strtolower($animal->category->name) }}</a>.</p>
                    @else
                        <h2 class="heading text-2xl">Request to adopt {{ $animal->name }}</h2>
                        @auth
                            <p class="mt-1 text-ink-soft">{{ $animal->owner->name }} reads every request and picks the best home. The fee of {{ $animal->feeLabel() }} is paid in person at handover.</p>
                            <form method="post" action="{{ route('adoption-requests.store', $animal) }}" class="mt-5 space-y-4">
                                @csrf
                                <x-field name="message" type="textarea" label="Tell {{ $animal->owner->name }} about your home" rows="5" required
                                         placeholder="Who lives with you, other pets, garden or flat, how many hours the animal would be alone..." />
                                <x-field name="phone" type="tel" label="Phone (optional)" hint="Shared only with {{ $animal->owner->name }}." class="max-w-xs" autocomplete="tel" />
                                <button class="btn-primary px-6 py-3 text-base">Send adoption request</button>
                            </form>
                        @else
                            <p class="mt-1 text-ink-soft">Sign in to send {{ $animal->owner->name }} a request. It takes a minute to join.</p>
                            <div class="mt-4 flex gap-3">
                                <a href="{{ route('login') }}" class="btn-primary">Sign in to request</a>
                                <a href="{{ route('register') }}" class="btn-quiet">Create an account</a>
                            </div>
                        @endauth
                    @endif
                </div>
            </div>
        </div>

        @if ($similar->isNotEmpty())
            <section aria-labelledby="similar-h" class="mt-16">
                <h2 id="similar-h" class="heading section-rule text-3xl">More {{ strtolower($animal->category->name) }}</h2>
                <div class="mt-6 grid grid-cols-2 gap-x-5 gap-y-9 md:grid-cols-4">
                    @foreach ($similar as $s)<x-listing :animal="$s" />@endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
