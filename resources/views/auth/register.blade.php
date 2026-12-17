<x-layout title="Create an account">
    <div class="tm-wrap py-5">
        <div class="mx-auto py-lg-3" style="max-width: 36rem">
            <div class="card p-4 p-sm-5">
                <h1 class="tm-heading tm-title mb-2">Join Tailmates</h1>
                <p class="text-ink-soft mb-0">Free for adopters, people rehoming animals, shelters and vets.</p>
                @if (session('notice'))
                    <div class="alert alert-warning d-flex align-items-start gap-2 mt-4 mb-0" role="alert">
                        <x-icon name="alert" class="icon-md flex-shrink-0" />
                        <span>{{ session('notice') }} <a href="{{ route('login') }}" class="fw-bold alert-link">Sign in</a></span>
                    </div>
                @endif
                <div class="d-grid gap-3 mt-4">
                    <x-google-button label="Sign up with Google" />
                    <form method="post" action="{{ route('register') }}" class="d-grid gap-3">
                        @csrf
                        <x-role-picker :role="$role" />
                        <x-field name="name" label="Your name" required autocomplete="name" hint="Shelters and clinics can use their organisation name." />
                        <x-field name="email" type="email" label="Email" required autocomplete="email" />
                        <x-field name="city" label="Town" required autocomplete="address-level2" />
                        <div class="row g-3">
                            <x-field name="password" type="password" label="Password" required autocomplete="new-password" hint="At least 8 characters." class="col-sm-6" />
                            <x-field name="password_confirmation" type="password" label="Repeat password" required autocomplete="new-password" class="col-sm-6" />
                        </div>
                        <button class="btn btn-primary btn-lg w-100 mt-2">Create account</button>
                    </form>
                </div>
                <p class="text-ink-soft mt-4 mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-bold">Sign in</a></p>
            </div>
        </div>
    </div>
</x-layout>
