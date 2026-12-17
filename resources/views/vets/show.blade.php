@php $isOwn = auth()->id() === $vet->user_id; @endphp
<x-layout :title="$vet->clinic_name">
    <div class="tm-wrap py-4 py-lg-5">
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('vets.index') }}">Vets</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $vet->city }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5 mt-0">
            <div class="col-lg-7">
                <h1 class="tm-heading tm-title mb-2">{{ $vet->clinic_name }}<span class="d-block fs-4 text-ink-soft fw-bold mt-1">{{ $vet->city }}</span></h1>
                <p class="fs-5 fw-semibold mb-0">{{ $vet->species_treated }}</p>
                @if ($vet->bio)<p class="fs-17 lh-relaxed mt-3 mb-0" style="max-width: 62ch">{{ $vet->bio }}</p>@endif
                <ul class="list-unstyled d-grid gap-2 text-ink-soft mt-4 mb-0">
                    @if ($vet->address)<li class="d-flex align-items-center gap-2"><x-icon name="pin" class="icon-sm" />{{ $vet->address }}</li>@endif
                    @if ($vet->opening_hours)<li class="d-flex align-items-center gap-2"><x-icon name="clock" class="icon-sm" />{{ $vet->opening_hours }}</li>@endif
                    @if ($vet->phone)<li class="d-flex align-items-center gap-2"><x-icon name="phone" class="icon-sm" />{{ $vet->phone }}</li>@endif
                    <li>Vet: {{ $vet->user->name }}</li>
                </ul>

                <h2 class="tm-heading tm-h2 section-rule mt-5">Services &amp; prices</h2>
                <table class="table table-tm table-hover mt-3 mb-0">
                    <thead><tr><th scope="col">Service</th><th scope="col" class="text-end">Time</th><th scope="col" class="text-end">Price</th></tr></thead>
                    <tbody>
                    @forelse ($vet->services as $s)
                        <tr>
                            <td><p class="fw-semibold mb-0">{{ $s->name }}</p>@if ($s->description)<p class="small text-ink-soft mb-0 mt-1">{{ $s->description }}</p>@endif</td>
                            <td class="text-nowrap text-end text-ink-soft">{{ $s->duration_minutes }} min</td>
                            <td class="text-end fw-semibold">{{ $s->priceLabel() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-ink-soft">This clinic hasn't listed services yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <p class="small text-ink-soft mt-3 mb-0">Prices are set by the clinic and paid at the appointment.</p>
            </div>

            <div class="col-lg-5">
                <aside aria-labelledby="book-h" class="card shadow-tm border-0 sticky-lg-top" style="top: 1.5rem">
                    <div class="card-body p-4 p-sm-5">
                        <h2 id="book-h" class="tm-heading tm-h3">Request an appointment</h2>
                        @if ($isOwn)
                            <p class="text-ink-soft mt-2">This is your clinic. Pet owners book here; requests arrive on your dashboard.</p>
                            <a href="{{ route('vet-profile.edit') }}" class="btn btn-primary">Edit clinic &amp; services</a>
                        @elseif ($vet->services->isEmpty())
                            <p class="text-ink-soft mt-2 mb-0">Booking opens once the clinic lists a service.</p>
                        @else
                            @auth
                                <form method="post" action="{{ route('appointments.store', $vet) }}" class="mt-3 d-grid gap-3">
                                    @csrf
                                    <fieldset>
                                        <legend class="form-label">Service</legend>
                                        <div class="d-grid gap-2">
                                            @foreach ($vet->services as $s)
                                                <label class="option-card">
                                                    <input type="radio" name="vet_service_id" value="{{ $s->id }}" @checked(old('vet_service_id') == $s->id) class="form-check-input" required>
                                                    <span class="flex-grow-1 fw-semibold">{{ $s->name }}</span><span class="fw-semibold">{{ $s->priceLabel() }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('vet_service_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </fieldset>
                                    <div class="row g-3">
                                        <x-field name="pet_name" label="Pet's name" required class="col-sm-6" />
                                        <x-field name="pet_species" label="Animal" placeholder="e.g. dog, rabbit" required class="col-sm-6" />
                                        <x-field name="preferred_date" type="date" label="Preferred day" :min="now()->addDay()->toDateString()" required class="col-sm-6" />
                                        <div class="col-sm-6">
                                            <label for="f-time" class="form-label">Time of day</label>
                                            <select id="f-time" name="preferred_time" class="form-select" required>
                                                @foreach (\App\Http\Controllers\AppointmentController::TIMES as $k => $t)<option value="{{ $k }}" @selected(old('preferred_time') === $k)>{{ $t }}</option>@endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <x-field name="notes" type="textarea" label="Anything the vet should know? (optional)" rows="3" />
                                    <button class="btn btn-primary btn-lg w-100"><x-icon name="calendar" class="icon-md" />Send request</button>
                                    <p class="small text-ink-soft mb-0">The clinic accepts or declines; you'll see the answer on your dashboard.</p>
                                </form>
                            @else
                                <p class="text-ink-soft mt-2">Sign in to request an appointment with {{ $vet->clinic_name }}.</p>
                                <div class="d-flex flex-wrap gap-2"><a href="{{ route('login') }}" class="btn btn-primary">Sign in</a><a href="{{ route('register') }}" class="btn btn-outline-dark">Create an account</a></div>
                            @endauth
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-layout>
