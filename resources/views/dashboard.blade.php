@php $times = \App\Http\Controllers\AppointmentController::TIMES; @endphp
<x-layout :title="__('Dashboard')">
    <div class="tm-wrap py-5">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div>
                <h1 class="tm-heading tm-title mb-1">{{ __('Hello, :name', ['name' => $user->name]) }}</h1>
                <p class="text-ink-soft mb-0">{{ $user->isVet() ? __('Your clinic, appointments and adoptions in one place.') : ($user->isShelter() ? __('Your shelter page, entries and requests in one place.') : __('Your listings, requests and vet appointments in one place.')) }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if ($user->isVet())<a href="{{ route('vet-profile.edit') }}" class="btn btn-outline-dark">{{ __('Edit clinic & services') }}</a>@endif
                @if ($user->isShelter())<a href="{{ route('shelter-profile.edit') }}" class="btn btn-outline-dark">{{ __('Edit shelter page') }}</a>@endif
                <a href="{{ route('animals.create') }}" class="btn btn-gold"><x-icon name="plus" class="icon-sm" />{{ __('List a pet') }}</a>
            </div>
        </div>

        @if ($user->isShelter())
            <section class="card bg-ring border-0 p-4 p-lg-5 mt-5" aria-labelledby="shelter-h">
                @if ($user->shelterProfile)
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="me-auto">
                            <h2 id="shelter-h" class="tm-heading tm-h3 text-white mb-1">{{ $user->shelterProfile->name }}</h2>
                            <p class="text-on-purple mb-0">{{ __(':kind in :city', ['kind' => $user->shelterProfile->kindLabel(), 'city' => $user->shelterProfile->city]) }}. {{ __('Every animal you list appears on your public page.') }}</p>
                        </div>
                        <a href="{{ route('shelters.show', $user->shelterProfile) }}" class="btn btn-light">{{ __('View your page') }}</a>
                        <a href="{{ route('shelter-profile.edit') }}" class="btn btn-outline-light">{{ __('Edit') }}</a>
                    </div>
                @else
                    <h2 id="shelter-h" class="tm-heading tm-h3 text-white mb-1">{{ __('Set up your shelter page') }}</h2>
                    <p class="text-on-purple mb-3">{{ __('Add your address, visiting hours and a few words about you, so you show in Shelters & rescues.') }}</p>
                    <div><a href="{{ route('shelter-profile.edit') }}" class="btn btn-light">{{ __('Set up shelter page') }}</a></div>
                @endif
            </section>
        @endif

        @if ($user->isVet())
            <section class="mt-5" aria-labelledby="clinic-h">
                <h2 id="clinic-h" class="tm-heading tm-h3 section-rule">@if($vet){{ __('Appointment requests at :clinic', ['clinic' => $vet->clinic_name]) }}@else{{ __('Appointment requests') }}@endif</h2>
                @if (!$vet)
                    <p class="text-ink-soft mt-3">{{ __('Set up your clinic so pet owners can find and book you.') }} <a href="{{ route('vet-profile.edit') }}" class="fw-semibold">{{ __('Set up clinic') }}</a></p>
                @elseif ($clinicAppointments->isEmpty())
                    <p class="text-ink-soft mt-3">{{ __('No appointment requests yet. They appear here as soon as someone books.') }}</p>
                @else
                    <div class="table-responsive mt-3">
                        <table class="table table-tm table-hover" style="min-width: 720px">
                            <thead><tr><th>{{ __('Pet') }}</th><th>{{ __('Service') }}</th><th>{{ __('Requested for') }}</th><th>{{ __('Owner') }}</th><th>{{ __('Status') }}</th><th><span class="visually-hidden">{{ __('Actions') }}</span></th></tr></thead>
                            <tbody>
                            @foreach ($clinicAppointments as $a)
                                <tr>
                                    <td><p class="fw-semibold mb-0">{{ $a->pet_name }}</p><p class="small text-ink-soft mb-0">{{ $a->pet_species }}</p>@if($a->notes)<p class="small mt-1 mb-0" style="max-width: 20rem" dir="auto">{{ $a->notes }}</p>@endif</td>
                                    <td>{{ $a->service->name }}</td>
                                    <td class="text-nowrap">{{ $a->preferred_date->translatedFormat('D j M Y') }}<br><span class="small text-ink-soft">{{ __($times[$a->preferred_time] ?? $a->preferred_time) }}</span></td>
                                    <td>{{ $a->owner->name }}<br><span class="small text-ink-soft">{{ $a->owner->email }}</span></td>
                                    <td><x-status :status="$a->status" :labels="\App\Models\Appointment::STATUSES" /></td>
                                    <td class="text-end">
                                        @if ($a->status === 'pending')
                                            <div class="d-flex justify-content-end gap-2">
                                                <form method="post" action="{{ route('appointments.update', $a) }}">@csrf @method('patch')<input type="hidden" name="status" value="accepted"><button class="btn btn-primary btn-sm">{{ __('Accept') }}</button></form>
                                                <form method="post" action="{{ route('appointments.update', $a) }}">@csrf @method('patch')<input type="hidden" name="status" value="declined"><button class="btn btn-outline-dark btn-sm">{{ __('Decline') }}</button></form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        @endif

        <section class="mt-5" aria-labelledby="incoming-h">
            <h2 id="incoming-h" class="tm-heading tm-h3 section-rule">{{ __('Requests for your animals') }}</h2>
            @if ($incoming->isEmpty())
                <p class="text-ink-soft mt-3">{{ __('No adoption requests yet. When someone asks to adopt one of your animals, it shows here.') }}</p>
            @else
                <div class="table-responsive mt-3">
                    <table class="table table-tm table-hover" style="min-width: 720px">
                        <thead><tr><th>{{ __('Animal') }}</th><th>{{ __('From') }}</th><th>{{ __('Message') }}</th><th>{{ __('Status') }}</th><th><span class="visually-hidden">{{ __('Actions') }}</span></th></tr></thead>
                        <tbody>
                        @foreach ($incoming as $r)
                            <tr>
                                <td class="fw-semibold"><a href="{{ route('animals.show', $r->animal) }}">{{ $r->animal->name }}</a></td>
                                <td>{{ $r->adopter->name }}<br><span class="small text-ink-soft">{{ $r->adopter->email }}@if($r->phone) · {{ $r->phone }}@endif</span></td>
                                <td style="max-width: 28rem" dir="auto">{{ $r->message }}</td>
                                <td><x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" /></td>
                                <td class="text-end">
                                    @if ($r->status === 'pending' && $r->animal->status !== 'adopted')
                                        <div class="d-flex justify-content-end gap-2">
                                            <form method="post" action="{{ route('adoption-requests.update', $r) }}" data-confirm="{{ __('Approve :adopter? :name will be marked adopted and other pending requests declined.', ['adopter' => $r->adopter->name, 'name' => $r->animal->name]) }}">@csrf @method('patch')<input type="hidden" name="status" value="approved"><button class="btn btn-primary btn-sm">{{ __('Approve') }}</button></form>
                                            <form method="post" action="{{ route('adoption-requests.update', $r) }}">@csrf @method('patch')<input type="hidden" name="status" value="declined"><button class="btn btn-outline-dark btn-sm">{{ __('Decline') }}</button></form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="mt-5" aria-labelledby="mine-h">
            <h2 id="mine-h" class="tm-heading tm-h3 section-rule">{{ __('Your listings') }}</h2>
            @if ($myAnimals->isEmpty())
                <p class="text-ink-soft mt-3">{{ __("You haven't listed an animal.") }} <a href="{{ route('animals.create') }}" class="fw-semibold">{{ __('List a pet') }}</a>. {{ __("It's free.") }}</p>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3 mt-0">
                    @foreach ($myAnimals as $a)
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3 p-2 pe-3">
                                    <x-photo :animal="$a" class="tm-thumb" />
                                    <div class="flex-grow-1" style="min-width: 0">
                                        <a href="{{ route('animals.show', $a) }}" class="tm-lede fs-5 d-block text-truncate link-quiet">{{ $a->name }}</a>
                                        <p class="small text-ink-soft mb-0">{{ __($a->category->name) }} · {{ __(\App\Models\Animal::STATUSES[$a->status]) }}@if($a->pending_count) · <span class="badge badge-status bg-warning-subtle text-warning-emphasis">{{ trans_choice(':count requests waiting', $a->pending_count) }}</span>@endif</p>
                                    </div>
                                    <a href="{{ route('animals.edit', $a) }}" class="btn btn-outline-dark btn-sm"><x-icon name="pencil" class="icon-xs" />{{ __('Edit') }}</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="row g-4 g-lg-5 mt-0">
            <section class="col-lg-6" aria-labelledby="sent-h">
                <h2 id="sent-h" class="tm-heading tm-h3 section-rule">{{ __('Your adoption requests') }}</h2>
                <ul class="list-group list-group-flush" style="--bs-list-group-bg: transparent; --bs-list-group-item-padding-x: 0">
                @forelse ($sent as $r)
                    <li class="list-group-item d-flex align-items-center gap-3">
                        <x-photo :animal="$r->animal" class="tm-thumb-sm" />
                        <div class="flex-grow-1" style="min-width: 0">
                            <a href="{{ route('animals.show', $r->animal) }}" class="fw-semibold link-quiet">{{ $r->animal->name }}</a>
                            <p class="small text-ink-soft mb-0">{{ __('Listed by :name', ['name' => $r->animal->owner->name]) }} · {{ __('sent :when', ['when' => $r->created_at->diffForHumans()]) }}</p>
                        </div>
                        <x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" />
                        @if ($r->status === 'pending')
                            <form method="post" action="{{ route('adoption-requests.destroy', $r) }}" data-confirm="{{ __('Withdraw your request for :name?', ['name' => $r->animal->name]) }}">@csrf @method('delete')<button class="btn btn-link btn-sm text-danger p-0">{{ __('Withdraw') }}</button></form>
                        @endif
                    </li>
                @empty
                    <li class="list-group-item text-ink-soft">{{ __("You haven't asked to adopt anyone yet.") }} <a href="{{ route('animals.index') }}" class="fw-semibold">{{ __('Browse animals') }}</a></li>
                @endforelse
                </ul>
            </section>
            <section class="col-lg-6" aria-labelledby="appt-h">
                <h2 id="appt-h" class="tm-heading tm-h3 section-rule">{{ __('Your vet appointments') }}</h2>
                <ul class="list-group list-group-flush" style="--bs-list-group-bg: transparent; --bs-list-group-item-padding-x: 0">
                @forelse ($myAppointments as $a)
                    <li class="list-group-item d-flex align-items-center gap-3">
                        <div class="flex-grow-1" style="min-width: 0">
                            <p class="fw-semibold mb-0">{{ __(':service for :pet', ['service' => $a->service->name, 'pet' => $a->pet_name]) }}</p>
                            <p class="small text-ink-soft mb-0"><a href="{{ route('vets.show', $a->service->vetProfile) }}">{{ $a->service->vetProfile->clinic_name }}</a> · {{ $a->preferred_date->translatedFormat('D j M') }} · {{ __($times[$a->preferred_time] ?? $a->preferred_time) }}</p>
                        </div>
                        <x-status :status="$a->status" :labels="\App\Models\Appointment::STATUSES" />
                    </li>
                @empty
                    <li class="list-group-item text-ink-soft">{{ __('No appointments yet.') }} <a href="{{ route('vets.index') }}" class="fw-semibold">{{ __('Find a vet') }}</a></li>
                @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-layout>
