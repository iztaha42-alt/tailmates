<x-layout :title="__('Privacy policy')">
    <article class="tm-wrap py-5">
        <div class="mw-prose mx-auto py-lg-3">
            <h1 class="tm-heading tm-title mb-4">{{ __('Privacy policy') }}</h1>
            <p class="lh-relaxed">{{ __('Tailmates is a free pet adoption site and a school project. This page explains what we keep about you and why.') }}</p>

            <h2 class="tm-heading tm-h3 mt-5 mb-3">{{ __('What we keep') }}</h2>
            <ul class="lh-relaxed">
                <li>{{ __('Your account: name, email address, town and account type. Your password is stored only as a secure hash.') }}</li>
                <li>{{ __('If you sign in with Google: your Google account ID, name, email address and profile picture. We never see your Google password.') }}</li>
                <li>{{ __('What you add: animals you list and their photos, adoption requests, shelter and clinic profiles, and vet appointments.') }}</li>
            </ul>

            <h2 class="tm-heading tm-h3 mt-5 mb-3">{{ __('Who can see it') }}</h2>
            <p class="lh-relaxed">{{ __('Animal listings and shelter and clinic pages are public. When you ask to adopt an animal, the person who listed it sees your name, email, phone (if you give it) and message. When you book a vet, the clinic sees your booking. We do not sell or share your information with anyone else, and we do not show ads.') }}</p>

            <h2 class="tm-heading tm-h3 mt-5 mb-3">{{ __('Cookies') }}</h2>
            <p class="lh-relaxed">{{ __('We use one cookie to keep you signed in and remember your language. There are no tracking or advertising cookies.') }}</p>

            <h2 class="tm-heading tm-h3 mt-5 mb-3">{{ __('Your choices') }}</h2>
            <p class="lh-relaxed">{{ __('You can edit or remove your listings at any time. To delete your account and everything in it, contact us and we will do it.') }}</p>

            @if (config('tailmates.contact_email'))
                <h2 class="tm-heading tm-h3 mt-5 mb-3">{{ __('Contact') }}</h2>
                <p class="lh-relaxed mb-0">{{ __('Questions about your data: :email', ['email' => config('tailmates.contact_email')]) }}</p>
            @endif
        </div>
    </article>
</x-layout>
