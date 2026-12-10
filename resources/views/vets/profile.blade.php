<x-layout title="Your clinic">
    <div class="mx-auto max-w-3xl px-5 py-10">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h1 class="heading text-[clamp(2rem,4vw,2.75rem)]">Your clinic</h1>
            @if ($vet->exists)<a href="{{ route('vets.show', $vet) }}" class="font-semibold underline">View public page</a>@endif
        </div>
        <p class="mt-2 text-ink-soft">Pet owners see this on the Vets page. Your clinic appears there once you've added at least one service.</p>

        <form method="post" action="{{ route('vet-profile.update') }}" class="mt-8 space-y-5">
            @csrf @method('put')
            <h2 class="heading section-rule text-2xl">Clinic details</h2>
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field name="clinic_name" label="Clinic name" :value="$vet->clinic_name" required class="sm:col-span-2" />
                <x-field name="city" label="Town" :value="$vet->city" required />
                <x-field name="phone" type="tel" label="Phone" :value="$vet->phone" />
                <x-field name="address" label="Address" :value="$vet->address" class="sm:col-span-2" />
                <x-field name="opening_hours" label="Opening hours" :value="$vet->opening_hours" placeholder="Mon–Fri 8:00–18:00" />
                <x-field name="species_treated" label="Animals you treat" :value="$vet->species_treated" placeholder="Dogs, cats, rabbits" />
            </div>
            <x-field name="bio" type="textarea" label="About the clinic" :value="$vet->bio" rows="4" />
            <button class="btn-ink">Save clinic details</button>
        </form>

        @if ($vet->exists)
            <section class="mt-12" aria-labelledby="svc-h">
                <h2 id="svc-h" class="heading section-rule text-2xl">Services &amp; prices</h2>
                <table class="data-table mt-4">
                    <thead><tr><th scope="col">Service</th><th scope="col" class="text-right">Time</th><th scope="col" class="text-right">Price</th><th><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody>
                    @forelse ($vet->services as $s)
                        <tr>
                            <td><p class="font-semibold">{{ $s->name }}</p><p class="text-sm text-ink-soft">{{ $s->description }}</p></td>
                            <td class="text-right">{{ $s->duration_minutes }} min</td>
                            <td class="text-right font-semibold">{{ $s->priceLabel() }}</td>
                            <td class="text-right">
                                <form method="post" action="{{ route('vet-services.destroy', $s) }}" data-confirm="Remove “{{ $s->name }}”? Appointments already booked for it are removed too.">
                                    @csrf @method('delete')<button class="text-sm font-semibold text-signal hover:underline">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-ink-soft">No services yet. Add your first one below.</td></tr>
                    @endforelse
                    </tbody>
                </table>

                <form method="post" action="{{ route('vet-services.store') }}" class="mt-6 rounded-md bg-white p-5 shadow-[0_8px_24px_-14px_rgba(28,43,74,.35)]">
                    @csrf
                    <h3 class="lede text-lg">Add a service</h3>
                    <div class="mt-3 grid gap-4 sm:grid-cols-[2fr_1fr_1fr]">
                        <x-field name="name" label="Service" placeholder="e.g. Vaccination" required />
                        <x-field name="price" type="number" min="0" label="Price ({{ config('tailmates.currency') }})" required />
                        <x-field name="duration_minutes" type="number" min="5" step="5" label="Minutes" value="30" required />
                    </div>
                    <x-field name="description" label="Short description (optional)" class="mt-4" />
                    <button class="btn-primary mt-4"><x-icon name="plus" class="size-4" />Add service</button>
                </form>
            </section>
        @endif
    </div>
</x-layout>
