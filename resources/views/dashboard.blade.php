@php $times = \App\Http\Controllers\AppointmentController::TIMES; @endphp
<x-layout title="Dashboard">
    <div class="mx-auto max-w-[1440px] px-5 py-8 lg:px-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="heading text-[clamp(2rem,4vw,2.75rem)]">Hello, {{ $user->name }}</h1>
                <p class="mt-1 text-ink-soft">{{ $user->isVet() ? 'Your clinic, appointments and adoptions in one place.' : 'Your listings, requests and vet appointments in one place.' }}</p>
            </div>
            <div class="flex gap-3">
                @if ($user->isVet())<a href="{{ route('vet-profile.edit') }}" class="btn-quiet">Edit clinic &amp; services</a>@endif
                <a href="{{ route('animals.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" />List a pet</a>
            </div>
        </div>

        @if ($user->isVet())
            <section class="mt-10" aria-labelledby="clinic-h">
                <h2 id="clinic-h" class="heading section-rule text-2xl">Appointment requests @if($vet)— {{ $vet->clinic_name }}@endif</h2>
                @if (!$vet)
                    <p class="mt-3 text-ink-soft">Set up your clinic so pet owners can find and book you. <a href="{{ route('vet-profile.edit') }}" class="font-semibold text-ink underline">Set up clinic</a></p>
                @elseif ($clinicAppointments->isEmpty())
                    <p class="mt-3 text-ink-soft">No appointment requests yet. They appear here as soon as someone books.</p>
                @else
                    <div class="overflow-x-auto"><table class="data-table mt-4 min-w-[720px]">
                        <thead><tr><th>Pet</th><th>Service</th><th>Requested for</th><th>Owner</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
                        <tbody>
                        @foreach ($clinicAppointments as $a)
                            <tr>
                                <td><p class="font-semibold">{{ $a->pet_name }}</p><p class="text-sm text-ink-soft">{{ $a->pet_species }}</p>@if($a->notes)<p class="mt-1 max-w-xs text-sm">{{ $a->notes }}</p>@endif</td>
                                <td>{{ $a->service->name }}</td>
                                <td class="whitespace-nowrap">{{ $a->preferred_date->format('D j M Y') }}<br><span class="text-sm text-ink-soft">{{ $times[$a->preferred_time] ?? $a->preferred_time }}</span></td>
                                <td>{{ $a->owner->name }}<br><span class="text-sm text-ink-soft">{{ $a->owner->email }}</span></td>
                                <td><x-status :status="$a->status" :labels="\App\Models\Appointment::STATUSES" /></td>
                                <td class="text-right">
                                    @if ($a->status === 'pending')
                                        <div class="flex justify-end gap-2">
                                            <form method="post" action="{{ route('appointments.update', $a) }}">@csrf @method('patch')<input type="hidden" name="status" value="accepted"><button class="btn-ink btn-sm">Accept</button></form>
                                            <form method="post" action="{{ route('appointments.update', $a) }}">@csrf @method('patch')<input type="hidden" name="status" value="declined"><button class="btn-quiet btn-sm">Decline</button></form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </section>
        @endif

        <section class="mt-10" aria-labelledby="incoming-h">
            <h2 id="incoming-h" class="heading section-rule text-2xl">Requests for your animals</h2>
            @if ($incoming->isEmpty())
                <p class="mt-3 text-ink-soft">No adoption requests yet. When someone asks to adopt one of your animals, it shows here.</p>
            @else
                <div class="overflow-x-auto"><table class="data-table mt-4 min-w-[720px]">
                    <thead><tr><th>Animal</th><th>From</th><th>Message</th><th>Status</th><th><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>
                    @foreach ($incoming as $r)
                        <tr>
                            <td class="font-semibold"><a href="{{ route('animals.show', $r->animal) }}" class="underline">{{ $r->animal->name }}</a></td>
                            <td>{{ $r->adopter->name }}<br><span class="text-sm text-ink-soft">{{ $r->adopter->email }}@if($r->phone) · {{ $r->phone }}@endif</span></td>
                            <td class="max-w-md">{{ $r->message }}</td>
                            <td><x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" /></td>
                            <td class="text-right">
                                @if ($r->status === 'pending' && $r->animal->status !== 'adopted')
                                    <div class="flex justify-end gap-2">
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}" data-confirm="Approve {{ $r->adopter->name }}? {{ $r->animal->name }} will be marked adopted and other pending requests declined.">@csrf @method('patch')<input type="hidden" name="status" value="approved"><button class="btn-ink btn-sm">Approve</button></form>
                                        <form method="post" action="{{ route('adoption-requests.update', $r) }}">@csrf @method('patch')<input type="hidden" name="status" value="declined"><button class="btn-quiet btn-sm">Decline</button></form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
        </section>

        <section class="mt-10" aria-labelledby="mine-h">
            <h2 id="mine-h" class="heading section-rule text-2xl">Your listings</h2>
            @if ($myAnimals->isEmpty())
                <p class="mt-3 text-ink-soft">You haven't listed an animal. <a href="{{ route('animals.create') }}" class="font-semibold text-ink underline">List a pet</a> — it's free.</p>
            @else
                <ul class="mt-4 grid gap-x-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($myAnimals as $a)
                        <li class="flex items-center gap-4 border-b border-rule py-3">
                            <x-photo :animal="$a" class="w-16 shrink-0 rounded" />
                            <div class="min-w-0 flex-1">
                                <a href="{{ route('animals.show', $a) }}" class="lede block truncate text-lg hover:underline">{{ $a->name }}</a>
                                <p class="text-sm text-ink-soft">{{ $a->category->name }} · {{ \App\Models\Animal::STATUSES[$a->status] }}@if($a->pending_count) · <span class="font-semibold text-wait">{{ $a->pending_count }} waiting</span>@endif</p>
                            </div>
                            <a href="{{ route('animals.edit', $a) }}" class="text-sm font-semibold underline">Edit</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <div class="mt-10 grid gap-10 lg:grid-cols-2">
            <section aria-labelledby="sent-h">
                <h2 id="sent-h" class="heading section-rule text-2xl">Your adoption requests</h2>
                @forelse ($sent as $r)
                    <div class="flex items-center gap-4 border-b border-rule py-3">
                        <x-photo :animal="$r->animal" class="w-14 shrink-0 rounded" />
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('animals.show', $r->animal) }}" class="font-semibold hover:underline">{{ $r->animal->name }}</a>
                            <p class="text-sm text-ink-soft">Listed by {{ $r->animal->owner->name }} · sent {{ $r->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status :status="$r->status" :labels="\App\Models\AdoptionRequest::STATUSES" />
                        @if ($r->status === 'pending')
                            <form method="post" action="{{ route('adoption-requests.destroy', $r) }}" data-confirm="Withdraw your request for {{ $r->animal->name }}?">@csrf @method('delete')<button class="text-sm font-semibold text-ink-soft underline hover:text-signal">Withdraw</button></form>
                        @endif
                    </div>
                @empty
                    <p class="mt-3 text-ink-soft">You haven't asked to adopt anyone yet. <a href="{{ route('animals.index') }}" class="font-semibold text-ink underline">Browse animals</a></p>
                @endforelse
            </section>
            <section aria-labelledby="appt-h">
                <h2 id="appt-h" class="heading section-rule text-2xl">Your vet appointments</h2>
                @forelse ($myAppointments as $a)
                    <div class="flex items-center gap-4 border-b border-rule py-3">
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold">{{ $a->service->name }} for {{ $a->pet_name }}</p>
                            <p class="text-sm text-ink-soft"><a href="{{ route('vets.show', $a->service->vetProfile) }}" class="underline">{{ $a->service->vetProfile->clinic_name }}</a> · {{ $a->preferred_date->format('D j M') }} · {{ $times[$a->preferred_time] ?? $a->preferred_time }}</p>
                        </div>
                        <x-status :status="$a->status" :labels="\App\Models\Appointment::STATUSES" />
                    </div>
                @empty
                    <p class="mt-3 text-ink-soft">No appointments yet. <a href="{{ route('vets.index') }}" class="font-semibold text-ink underline">Find a vet</a></p>
                @endforelse
            </section>
        </div>
    </div>
</x-layout>
