<x-layout title="Sign in">
    <div class="container py-5" style="max-width: 1100px">
        <div class="row g-4 g-md-5 align-items-start py-lg-3">
            <div class="col-md-6">
                <h1 class="tm-heading mb-2" style="font-size: clamp(2.25rem, 4vw, 3rem)">Sign in</h1>
                <p class="text-ink-soft mb-0">To send adoption requests, list animals and book vets.</p>
                <form method="post" action="{{ route('login') }}" class="mt-4 d-grid gap-3" style="max-width: 28rem">
                    @csrf
                    <x-field name="email" type="email" label="Email" required autofocus autocomplete="email" />
                    <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Keep me signed in</label>
                    </div>
                    <button class="btn btn-primary btn-lg w-100">Sign in</button>
                </form>
                <p class="text-ink-soft mt-4 mb-0">New here? <a href="{{ route('register') }}" class="fw-semibold">Create an account</a></p>
            </div>
            @if (app()->environment('local'))
                <div class="col-md-6">
                    <div class="card bg-salmon border-0">
                        <div class="card-body p-4">
                            <h2 class="tm-lede fs-5 mb-1">Demo accounts</h2>
                            <p class="small mb-3" style="opacity: .85">Seeded for testing. All use the password <strong>password</strong>.</p>
                            <table class="table table-on-salmon mb-0">
                                <tr><td class="fw-semibold ps-0">adopter@tailmates.test</td><td class="pe-0" style="opacity: .85">Adopter with a pending request</td></tr>
                                <tr><td class="fw-semibold ps-0">maya@tailmates.test</td><td class="pe-0" style="opacity: .85">Lists Biscuit; has a request to answer</td></tr>
                                <tr><td class="fw-semibold ps-0 border-0">lena@tailmates.test</td><td class="pe-0 border-0" style="opacity: .85">Vet at Riverside Veterinary Clinic</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-layout>
