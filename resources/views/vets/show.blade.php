@php $isOwn = auth()->id() === $vet->user_id; @endphp
<x-layout :title="$vet->clinic_name">
    <div class="mx-auto max-w-[1440px] px-5 py-6 lg:px-10 lg:py-8">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft"><a href="{{ route('vets.index') }}" class="hover:text-ink hover:underline">Vets</a> <span aria-hidden="true">/</span> {{ $vet->city }}</nav>

        <div class="mt-5 grid gap-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] lg:gap-14">
            <div>
                <h1 class="lede text-[clamp(2rem,3.6vw,3rem)] leading-[1.02]">{{ $vet->clinic_name }} — {{ $vet->city }}.</h1>
                <p class="mt-2 text-lg font-semibold">{{ $vet->species_treated }}</p>
                @if ($vet->bio)<p class="mt-3 max-w-[62ch] text-[17px] leading-relaxed">{{ $vet->bio }}</p>@endif
                <ul class="mt-5 space-y-2 text-ink-soft">
                    @if ($vet->address)<li class="flex items-center gap-2"><x-icon name="pin" class="size-4" />{{ $vet->address }}</li>@endif
                    @if ($vet->opening_hours)<li class="flex items-center gap-2"><x-icon name="clock" class="size-4" />{{ $vet->opening_hours }}</li>@endif
                    @if ($vet->phone)<li class="flex items-center gap-2"><x-icon name="phone" class="size-4" />{{ $vet->phone }}</li>@endif
                    <li>Vet: {{ $vet->user->name }}</li>
                </ul>

                <h2 class="heading section-rule mt-10 text-3xl">Services &amp; prices</h2>
                <table class="data-table mt-4">
                    <thead><tr><th scope="col">Service</th><th scope="col" class="text-right">Time</th><th scope="col" class="text-right">Price</th></tr></thead>
                    <tbody>
                    @forelse ($vet->services as $s)
                        <tr>
                            <td><p class="font-semibold">{{ $s->name }}</p>@if ($s->description)<p class="mt-0.5 text-sm text-ink-soft">{{ $s->description }}</p>@endif</td>
                            <td class="whitespace-nowrap text-right text-ink-soft">{{ $s->duration_minutes }} min</td>
                            <td class="text-right font-semibold">{{ $s->priceLabel() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-ink-soft">This clinic hasn't listed services yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <p class="mt-3 text-sm text-ink-soft">Prices are set by the clinic and paid at the appointment.</p>
            </div>

            <aside aria-labelledby="book-h" class="self-start rounded-md bg-white p-5 shadow-[0_10px_30px_-14px_rgba(28,43,74,.35)] sm:p-7 lg:sticky lg:top-6">
                <h2 id="book-h" class="heading text-2xl">Request an appointment</h2>
                @if ($isOwn)
                    <p class="mt-2 text-ink-soft">This is your clinic. Pet owners book here; requests arrive on your dashboard.</p>
                    <a href="{{ route('vet-profile.edit') }}" class="btn-ink mt-4">Edit clinic &amp; services</a>
                @elseif ($vet->services->isEmpty())
                    <p class="mt-2 text-ink-soft">Booking opens once the clinic lists a service.</p>
                @else
                    @auth
                        <form method="post" action="{{ route('appointments.store', $vet) }}" class="mt-4 space-y-4">
                            @csrf
                            <fieldset>
                                <legend class="label">Service</legend>
                                <div class="space-y-2">
                                    @foreach ($vet->services as $s)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-md border border-ink/20 px-3.5 py-2.5 has-[:checked]:border-ink has-[:checked]:bg-paper">
                                            <input type="radio" name="vet_service_id" value="{{ $s->id }}" @checked(old('vet_service_id') == $s->id) class="size-4" required>
                                            <span class="flex-1 font-semibold">{{ $s->name }}</span><span class="font-semibold">{{ $s->priceLabel() }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('vet_service_id')<p class="error">{{ $message }}</p>@enderror
                            </fieldset>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <x-field name="pet_name" label="Pet's name" required />
                                <x-field name="pet_species" label="Animal" placeholder="e.g. dog, rabbit" required />
                                <x-field name="preferred_date" type="date" label="Preferred day" :min="now()->addDay()->toDateString()" required />
                                <div>
                                    <label for="f-time" class="label">Time of day</label>
                                    <select id="f-time" name="preferred_time" class="input" required>
                                        @foreach (\App\Http\Controllers\AppointmentController::TIMES as $k => $t)<option value="{{ $k }}" @selected(old('preferred_time') === $k)>{{ $t }}</option>@endforeach
                                    </select>
                                </div>
                            </div>
                            <x-field name="notes" type="textarea" label="Anything the vet should know? (optional)" rows="3" />
                            <button class="btn-primary w-full py-3 text-base"><x-icon name="calendar" class="size-[18px]" />Send request</button>
                            <p class="text-sm text-ink-soft">The clinic accepts or declines; you'll see the answer on your dashboard.</p>
                        </form>
                    @else
                        <p class="mt-2 text-ink-soft">Sign in to request an appointment with {{ $vet->clinic_name }}.</p>
                        <div class="mt-4 flex gap-3"><a href="{{ route('login') }}" class="btn-primary">Sign in</a><a href="{{ route('register') }}" class="btn-quiet">Create an account</a></div>
                    @endauth
                @endif
            </aside>
        </div>
    </div>
</x-layout>
