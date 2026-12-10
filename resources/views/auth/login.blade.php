<x-layout title="Sign in">
    <div class="mx-auto grid max-w-[1100px] gap-10 px-5 py-14 md:grid-cols-2 md:items-start">
        <div>
            <h1 class="heading text-[clamp(2.25rem,4vw,3rem)]">Sign in</h1>
            <p class="mt-2 text-ink-soft">To send adoption requests, list animals and book vets.</p>
            <form method="post" action="{{ route('login') }}" class="mt-7 max-w-md space-y-4">
                @csrf
                <x-field name="email" type="email" label="Email" required autofocus autocomplete="email" />
                <x-field name="password" type="password" label="Password" required autocomplete="current-password" />
                <label class="flex items-center gap-2"><input type="checkbox" name="remember" class="size-4"> Keep me signed in</label>
                <button class="btn-primary w-full py-3 text-base">Sign in</button>
            </form>
            <p class="mt-5 text-ink-soft">New here? <a href="{{ route('register') }}" class="font-semibold text-ink underline">Create an account</a></p>
        </div>
        @if (app()->environment('local'))
            <div class="rounded-md bg-salmon p-6">
                <h2 class="lede text-lg">Demo accounts</h2>
                <p class="mt-1 text-sm text-ink/80">Seeded for testing. All use the password <strong>password</strong>.</p>
                <table class="mt-3 w-full text-[15px]">
                    <tr class="border-b border-ink/15"><td class="py-2 pr-3 font-semibold">adopter@tailmates.test</td><td class="py-2 text-ink/80">Adopter with a pending request</td></tr>
                    <tr class="border-b border-ink/15"><td class="py-2 pr-3 font-semibold">maya@tailmates.test</td><td class="py-2 text-ink/80">Lists Biscuit; has a request to answer</td></tr>
                    <tr><td class="py-2 pr-3 font-semibold">lena@tailmates.test</td><td class="py-2 text-ink/80">Vet at Riverside Veterinary Clinic</td></tr>
                </table>
            </div>
        @endif
    </div>
</x-layout>
