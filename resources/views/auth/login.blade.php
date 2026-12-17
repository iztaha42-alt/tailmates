<x-layout :title="__('Sign in')">
    <div class="tm-wrap py-5">
        <div class="row g-4 g-lg-5 justify-content-center align-items-start py-lg-4">
            <div class="col-md-8 col-lg-5">
                <div class="card p-4 p-sm-5">
                    <h1 class="tm-heading tm-title mb-2">{{ __('Sign in') }}</h1>
                    <p class="text-ink-soft mb-4">{{ __('To ask to adopt, list animals and book vets.') }}</p>
                    <div class="d-grid gap-3">
                        <x-google-button />
                        <form method="post" action="{{ route('login') }}" class="d-grid gap-3">
                            @csrf
                            <x-field name="email" type="email" :label="__('Email')" required autofocus autocomplete="email" />
                            <x-field name="password" type="password" :label="__('Password')" required autocomplete="current-password" />
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label" for="remember">{{ __('Keep me signed in') }}</label>
                            </div>
                            <button class="btn btn-primary btn-lg w-100">{{ __('Sign in') }}</button>
                        </form>
                    </div>
                    <p class="text-ink-soft mt-4 mb-0">{{ __('New here?') }} <a href="{{ route('register') }}" class="fw-bold">{{ __('Create an account') }}</a></p>
                </div>
            </div>
            @if (app()->environment('local'))
                <div class="col-md-8 col-lg-5">
                    <div class="card bg-ring border-0 p-4">
                        <h2 class="tm-lede fs-5 text-white mb-1">{{ __('Demo accounts') }}</h2>
                        <p class="small text-on-purple mb-3">{{ __('Seeded for testing. All use the password') }} <strong class="text-white">password</strong>.</p>
                        <table class="table table-on-purple mb-0 small">
                            <tr><td class="fw-bold ps-0">adopter@tailmates.test</td><td class="pe-0 text-on-purple">{{ __('Adopter with a pending request') }}</td></tr>
                            <tr><td class="fw-bold ps-0">maya@tailmates.test</td><td class="pe-0 text-on-purple">{{ __('Lists :animal; has a request to answer', ['animal' => 'Biscuit']) }}</td></tr>
                            <tr><td class="fw-bold ps-0">rescue@tailmates.test</td><td class="pe-0 text-on-purple">{{ __(':name (shelter)', ['name' => 'Second Chance Rescue']) }}</td></tr>
                            <tr><td class="fw-bold ps-0 border-0">lena@tailmates.test</td><td class="pe-0 border-0 text-on-purple">{{ __('Vet at :clinic', ['clinic' => 'Riverside Veterinary Clinic']) }}</td></tr>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>
