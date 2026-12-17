<x-layout :title="__('Terms of use')">
    <article class="tm-wrap py-5">
        <div class="mw-prose mx-auto py-lg-3">
            <h1 class="tm-heading tm-title mb-4">{{ __('Terms of use') }}</h1>
            <p class="lh-relaxed">{{ __('By using Tailmates you agree to these simple rules.') }}</p>
            <ul class="lh-relaxed">
                <li>{{ __('Adoption on Tailmates is always free. Do not ask for or offer money for an animal.') }}</li>
                <li>{{ __('Only list animals you are responsible for, and describe them honestly, including health and behaviour.') }}</li>
                <li>{{ __('Be respectful in requests and messages. Meet in a safe place when you hand over an animal.') }}</li>
                <li>{{ __('Vet prices are set by each clinic; you pay the clinic directly.') }}</li>
                <li>{{ __('We may remove listings or accounts that break these rules.') }}</li>
            </ul>
            <p class="lh-relaxed">{{ __('Tailmates is a school project. We connect people and animals but are not part of the adoption itself, and we cannot guarantee any animal, person or clinic.') }}</p>
            @if (config('tailmates.contact_email'))<p class="lh-relaxed mb-0">{{ __('Questions: :email', ['email' => config('tailmates.contact_email')]) }}</p>@endif
        </div>
    </article>
</x-layout>
