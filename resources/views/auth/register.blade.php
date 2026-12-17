<x-layout title="Create an account">
    <div class="container py-5" style="max-width: 36rem">
        <h1 class="tm-heading mb-2" style="font-size: clamp(2.25rem, 4vw, 3rem)">Join Tailmates</h1>
        <p class="text-ink-soft mb-0">Free for adopters, people rehoming animals, and vets.</p>
        @if (session('notice'))
            <div class="alert alert-warning d-flex align-items-start gap-2 mt-4 mb-0" role="alert">
                <x-icon name="alert" class="icon-md flex-shrink-0" />
                <span>{{ session('notice') }} <a href="{{ route('login') }}" class="fw-semibold alert-link">Sign in</a></span>
            </div>
        @endif
        <form method="post" action="{{ route('register') }}" class="mt-4 d-grid gap-3">
            @csrf
            <fieldset>
                <legend class="form-label">I'm joining as</legend>
                <div class="row g-2">
                    @foreach (['member' => ['Adopter or lister', 'Find an animal, or rehome one.'], 'vet' => ['Vet or clinic', 'Offer services and take bookings.']] as $value => [$title, $desc])
                        <div class="col-sm-6">
                            <label class="option-card h-100 align-items-start">
                                <input type="radio" name="role" value="{{ $value }}" @checked(old('role', $role) === $value) class="form-check-input mt-1">
                                <span>
                                    <span class="d-block fw-semibold">{{ $title }}</span>
                                    <span class="d-block small text-ink-soft mt-1">{{ $desc }}</span>
                                </span>
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </fieldset>
            <x-field name="name" label="Your name" required autocomplete="name" hint="Shelters and clinics can use their organisation name." />
            <x-field name="email" type="email" label="Email" required autocomplete="email" />
            <x-field name="city" label="Town" required autocomplete="address-level2" />
            <div class="row g-3">
                <x-field name="password" type="password" label="Password" required autocomplete="new-password" hint="At least 8 characters." class="col-sm-6" />
                <x-field name="password_confirmation" type="password" label="Repeat password" required autocomplete="new-password" class="col-sm-6" />
            </div>
            <button class="btn btn-primary btn-lg w-100 mt-2">Create account</button>
        </form>
        <p class="text-ink-soft mt-4 mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-semibold">Sign in</a></p>
    </div>
</x-layout>
