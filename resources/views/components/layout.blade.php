@props(['title' => null])
<!DOCTYPE html>
@php($rtl = in_array(app()->getLocale(), config('tailmates.rtl'), true))
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $rtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · Tailmates' : __('Tailmates · Adopt an animal, find a vet') }}</title>
    <meta name="description" content="{{ __('Tailmates: animals waiting for a home, listed by people, shelters and rescues. Find one by class and town, ask to adopt, and find a vet.') }}">
    <meta name="theme-color" content="#2a1247">
    <script>if (!matchMedia('(prefers-reduced-motion: reduce)').matches) document.documentElement.classList.add('motion-ok');</script>
    @fonts
    @vite([$rtl ? 'resources/css/bootstrap-rtl.css' : 'resources/css/bootstrap-ltr.css', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
<a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-3 px-3 py-2 bg-white rounded" style="z-index: 1080">{{ __('Skip to content') }}</a>

<nav class="navbar navbar-expand-lg navbar-tm" aria-label="{{ __('Main') }}">
    <div class="tm-wrap w-100 d-flex flex-wrap align-items-center gap-3 gap-lg-4">
        <a href="{{ route('home') }}" class="navbar-brand me-0"><x-rosette class="brand-mark position-static" label="" style="filter:none; width:1.6rem; height:2.1rem" />Tailmates</a>

        <form action="{{ route('animals.index') }}" method="get" role="search" class="d-none d-md-block flex-grow-1" style="max-width: 560px">
            <label for="site-search" class="visually-hidden">{{ __('Search animals') }}</label>
            <div class="search-wrap">
                <x-icon name="search" />
                <input id="site-search" name="q" value="{{ request()->routeIs('animals.index') ? request('q') : '' }}" type="search"
                       placeholder="{{ __('Search names, breeds or towns') }}" class="form-control search-input">
            </div>
        </form>

        <a href="{{ route('animals.create') }}" class="btn btn-gold btn-sm ms-auto d-lg-none"><x-icon name="plus" class="icon-sm" />{{ __('List a pet') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <x-icon name="menu" /> {{ __('Menu') }}
        </button>

        <div class="collapse navbar-collapse flex-grow-0 ms-lg-auto" id="main-nav">
            <form action="{{ route('animals.index') }}" method="get" role="search" class="d-md-none mb-2">
                <label for="m-search" class="visually-hidden">{{ __('Search animals') }}</label>
                <input id="m-search" name="q" type="search" placeholder="{{ __('Search animals') }}" class="form-control">
            </form>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><a href="{{ route('animals.index') }}" @class(['nav-link', 'active' => request()->routeIs('animals.*')]) @if(request()->routeIs('animals.*')) aria-current="page" @endif>{{ __('Adopt') }}</a></li>
                <li class="nav-item"><a href="{{ route('shelters.index') }}" @class(['nav-link', 'active' => request()->routeIs('shelters.*')]) @if(request()->routeIs('shelters.*')) aria-current="page" @endif>{{ __('Shelters & rescues') }}</a></li>
                <li class="nav-item"><a href="{{ route('vets.index') }}" @class(['nav-link', 'active' => request()->routeIs('vets.*')]) @if(request()->routeIs('vets.*')) aria-current="page" @endif>{{ __('Vets') }}</a></li>
                @auth
                    <li class="nav-item"><a href="{{ route('dashboard') }}" @class(['nav-link d-inline-flex align-items-center gap-2', 'active' => request()->routeIs('dashboard', 'vet-profile.*', 'shelter-profile.*')])>@if(auth()->user()->avatar)<img src="{{ auth()->user()->avatar }}" alt="" class="avatar" referrerpolicy="no-referrer">@endif {{ __('Dashboard') }}</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="post">@csrf<button class="nav-link">{{ __('Sign out') }}</button></form>
                    </li>
                @else
                    <li class="nav-item"><a href="{{ route('login') }}" @class(['nav-link', 'active' => request()->routeIs('login')])>{{ __('Sign in') }}</a></li>
                @endauth
                @foreach (config('tailmates.locales') as $code => $language)
                    @continue($code === app()->getLocale())
                    <li class="nav-item"><a href="{{ route('locale', $code) }}" class="nav-link d-inline-flex align-items-center gap-1" lang="{{ $code }}" hreflang="{{ $code }}"><x-icon name="globe" class="icon-sm" />{{ $language }}</a></li>
                @endforeach
                <li class="nav-item d-none d-lg-block ms-lg-2">
                    <a href="{{ route('animals.create') }}" class="btn btn-gold"><x-icon name="plus" class="icon-sm" />{{ __('List a pet') }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

@if (session('status') || session('error'))
    <div role="status" @class(['alert alert-band alert-dismissible fade show', 'alert-success' => session('status'), 'alert-danger' => session('error')])>
        <div class="tm-wrap d-flex align-items-center gap-2">
            <x-icon :name="session('error') ? 'alert' : 'check'" class="icon-md" />
            {{ session('status') ?? session('error') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('Dismiss') }}"></button>
    </div>
@endif

<main id="main" class="flex-grow-1">
    {{ $slot }}
</main>

<footer class="bg-plum footer-tm">
    <div class="tm-wrap py-5">
        <div class="row g-5 py-lg-3">
            <section class="col-lg-5" aria-labelledby="about-h">
                <h2 id="about-h" class="tm-heading text-white fs-2 mb-3">{{ __('About Tailmates') }}</h2>
                <p class="mb-3 lh-relaxed">{{ __('Tailmates is a show where the prize is a home. People, shelters and rescues enter animals that need one; each entry gets a number and a class. When an animal is adopted, its entry wears the gold rosette.') }}</p>
                <p class="mb-0 lh-relaxed">{{ __('Adoption is always free: no animal on Tailmates has a price. Listing and asking to adopt need an account, so every request comes from a real person. Vet prices are shown for information; you pay the clinic directly.') }}</p>
            </section>
            <nav class="col-lg-7" aria-label="{{ __('Footer') }}">
                <div class="row g-4">
                    <div class="col-6 col-md-4">
                        <p class="footer-head">{{ __('Adopt') }}</p>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li><a href="{{ route('animals.index') }}">{{ __('All animals') }}</a></li>
                            <li><a href="{{ route('animals.index', ['category' => 'dogs']) }}">{{ __('Dogs') }}</a></li>
                            <li><a href="{{ route('animals.index', ['category' => 'cats']) }}">{{ __('Cats') }}</a></li>
                            <li><a href="{{ route('animals.create') }}">{{ __('List a pet') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4">
                        <p class="footer-head">{{ __('Shelters & rescues') }}</p>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li><a href="{{ route('shelters.index') }}">{{ __('Find a shelter') }}</a></li>
                            <li><a href="{{ route('register', ['as' => 'shelter']) }}">{{ __('Join as a shelter') }}</a></li>
                        </ul>
                    </div>
                    <div class="col-6 col-md-4">
                        <p class="footer-head">{{ __('Vets') }}</p>
                        <ul class="list-unstyled d-grid gap-2 mb-0">
                            <li><a href="{{ route('vets.index') }}">{{ __('Find a vet') }}</a></li>
                            <li><a href="{{ route('register', ['as' => 'vet']) }}">{{ __('Join as a vet') }}</a></li>
                        </ul>
                        <ul class="list-unstyled d-grid gap-2 mt-4 mb-0">
                            <li><a href="{{ route('privacy') }}">{{ __('Privacy policy') }}</a></li>
                            <li><a href="{{ route('terms') }}">{{ __('Terms of use') }}</a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <div class="border-top border-white-15">
        <p class="tm-wrap py-3 mb-0 text-white-50" style="font-size: .8125rem">{{ __('School project with demo data: people, animals, shelters and clinics are invented. Animal photos from Wikimedia Commons; each listing links its source.') }}</p>
    </div>
</footer>

{{-- Shared confirmation dialog for forms with data-confirm (see resources/js/app.js). --}}
<div class="modal fade" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-tm">
            <div class="modal-header">
                <h2 class="modal-title tm-heading fs-4" id="confirm-modal-title">{{ __('Are you sure?') }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <div class="modal-body"><p class="mb-0" data-confirm-message></p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                <button type="button" class="btn btn-primary" data-confirm-ok>{{ __('Confirm') }}</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
