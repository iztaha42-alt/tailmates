<x-layout title="Your clinic">
    <div class="container py-5" style="max-width: 48rem">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
            <h1 class="tm-heading tm-title mb-0">Your clinic</h1>
            @if ($vet->exists)<a href="{{ route('vets.show', $vet) }}" class="fw-semibold">View public page</a>@endif
        </div>
        <p class="text-ink-soft mt-2 mb-0">Pet owners see this on the Vets page. Your clinic appears there once you've added at least one service.</p>

        <form method="post" action="{{ route('vet-profile.update') }}" class="mt-5">
            @csrf @method('put')
            <h2 class="tm-heading tm-h3 section-rule mb-3">Clinic details</h2>
            <div class="row g-3">
                <x-field name="clinic_name" label="Clinic name" :value="$vet->clinic_name" required class="col-12" />
                <x-field name="city" label="Town" :value="$vet->city" required class="col-sm-6" />
                <x-field name="phone" type="tel" label="Phone" :value="$vet->phone" class="col-sm-6" />
                <x-field name="address" label="Address" :value="$vet->address" class="col-12" />
                <x-field name="opening_hours" label="Opening hours" :value="$vet->opening_hours" placeholder="Mon–Fri 8:00–18:00" class="col-sm-6" />
                <x-field name="species_treated" label="Animals you treat" :value="$vet->species_treated" placeholder="Dogs, cats, rabbits" class="col-sm-6" />
                <x-field name="bio" type="textarea" label="About the clinic" :value="$vet->bio" rows="4" class="col-12" />
            </div>
            <button class="btn btn-primary mt-4">Save clinic details</button>
        </form>

        @if ($vet->exists)
            <section class="mt-5 pt-3" aria-labelledby="svc-h">
                <h2 id="svc-h" class="tm-heading tm-h3 section-rule">Services &amp; prices</h2>
                <div class="table-responsive mt-3">
                    <table class="table table-tm table-hover">
                        <thead><tr><th scope="col">Service</th><th scope="col" class="text-end">Time</th><th scope="col" class="text-end">Price</th><th><span class="visually-hidden">Actions</span></th></tr></thead>
                        <tbody>
                        @forelse ($vet->services as $s)
                            <tr>
                                <td><p class="fw-semibold mb-0">{{ $s->name }}</p><p class="small text-ink-soft mb-0">{{ $s->description }}</p></td>
                                <td class="text-end text-nowrap">{{ $s->duration_minutes }} min</td>
                                <td class="text-end fw-semibold">{{ $s->priceLabel() }}</td>
                                <td class="text-end">
                                    <form method="post" action="{{ route('vet-services.destroy', $s) }}" data-confirm="Remove “{{ $s->name }}”? Appointments already booked for it are removed too.">
                                        @csrf @method('delete')<button class="btn btn-link btn-sm text-danger p-0"><x-icon name="trash" class="icon-xs" />Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-ink-soft">No services yet. Add your first one below.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <form method="post" action="{{ route('vet-services.store') }}" class="card shadow-tm border-0 mt-4">
                    <div class="card-body p-4">
                        @csrf
                        <h3 class="tm-lede fs-5 mb-3">Add a service</h3>
                        <div class="row g-3">
                            <x-field name="name" label="Service" placeholder="e.g. Vaccination" required class="col-sm-6" />
                            <x-field name="price" type="number" min="0" label="Price ({{ config('tailmates.currency') }})" required class="col-6 col-sm-3" />
                            <x-field name="duration_minutes" type="number" min="5" step="5" label="Minutes" value="30" required class="col-6 col-sm-3" />
                            <x-field name="description" label="Short description (optional)" class="col-12" />
                        </div>
                        <button class="btn btn-primary mt-4"><x-icon name="plus" class="icon-sm" />Add service</button>
                    </div>
                </form>
            </section>
        @endif
    </div>
</x-layout>
