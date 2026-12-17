<x-layout :title="__('One last step')">
    <div class="tm-wrap py-5">
        <div class="mx-auto py-lg-3" style="max-width: 36rem">
            <div class="card p-4 p-sm-5">
                <div class="d-flex align-items-center gap-3 mb-4">
                    @if ($pending['avatar'])<img src="{{ $pending['avatar'] }}" alt="" width="56" height="56" class="rounded-circle" referrerpolicy="no-referrer">@endif
                    <div class="min-w-0">
                        <p class="small text-ink-soft mb-0">{{ __('Signed in with Google as') }}</p>
                        <p class="fw-bold mb-0 text-break">{{ $pending['email'] }}</p>
                    </div>
                </div>
                <h1 class="tm-heading tm-title mb-2">{{ __('One last step') }}</h1>
                <p class="text-ink-soft mb-4">{{ __("Tell us how you'll use Tailmates and where you are. You only answer this once.") }}</p>
                <form method="post" action="{{ route('google.store') }}" class="d-grid gap-3">
                    @csrf
                    <x-role-picker :role="$role" />
                    <x-field name="name" :label="__('Your name')" :value="$pending['name']" required autocomplete="name" :hint="__('Shelters and clinics can use their organisation name.')" />
                    <x-field name="city" :label="__('Town')" required autocomplete="address-level2" />
                    <button class="btn btn-primary btn-lg w-100 mt-2">{{ __('Create my account') }}</button>
                </form>
                <p class="small text-ink-soft mt-4 mb-0">{{ __('Not you?') }} <a href="{{ route('login') }}">{{ __('Sign in another way') }}</a>.</p>
            </div>
        </div>
    </div>
</x-layout>
