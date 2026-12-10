<x-layout title="Create an account">
    <div class="mx-auto max-w-xl px-5 py-14">
        <h1 class="heading text-[clamp(2.25rem,4vw,3rem)]">Join Tailmates</h1>
        <p class="mt-2 text-ink-soft">Free for adopters, people rehoming animals, and vets.</p>
        <form method="post" action="{{ route('register') }}" class="mt-7 space-y-5">
            @csrf
            <fieldset>
                <legend class="label">I'm joining as</legend>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach (['member' => ['Adopter or lister', 'Find an animal, or rehome one.'], 'vet' => ['Vet or clinic', 'Offer services and take bookings.']] as $value => [$title, $desc])
                        <label class="cursor-pointer rounded-md border border-ink/20 bg-white p-4 has-[:checked]:border-ink has-[:checked]:shadow-[inset_0_0_0_1px_var(--color-ink)]">
                            <span class="flex items-center gap-2 font-semibold"><input type="radio" name="role" value="{{ $value }}" @checked(old('role', $role) === $value) class="size-4"> {{ $title }}</span>
                            <span class="mt-1 block pl-6 text-sm text-ink-soft">{{ $desc }}</span>
                        </label>
                    @endforeach
                </div>
                @error('role')<p class="error">{{ $message }}</p>@enderror
            </fieldset>
            <x-field name="name" label="Your name" required autocomplete="name" hint="Shelters and clinics can use their organisation name." />
            <x-field name="email" type="email" label="Email" required autocomplete="email" />
            <x-field name="city" label="Town" required autocomplete="address-level2" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field name="password" type="password" label="Password" required autocomplete="new-password" hint="At least 8 characters." />
                <x-field name="password_confirmation" type="password" label="Repeat password" required autocomplete="new-password" />
            </div>
            <button class="btn-primary w-full py-3 text-base">Create account</button>
        </form>
        <p class="mt-5 text-ink-soft">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-ink underline">Sign in</a></p>
    </div>
</x-layout>
