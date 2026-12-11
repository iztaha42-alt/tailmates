@props(['title' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · Tailmates' : 'Tailmates · Adopt an animal, find a vet' }}</title>
    <meta name="description" content="Tailmates: browse animals looking for a home by category, list a pet for adoption, and find vets offering services.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
<a href="#main" class="visually-hidden-focusable position-absolute top-0 start-0 m-3 px-3 py-2 bg-white rounded" style="z-index: 1080">Skip to content</a>

<nav class="navbar navbar-expand-lg navbar-tm" aria-label="Main">
    <div class="tm-wrap w-100 d-flex flex-wrap align-items-center gap-3 gap-lg-4">
        <a href="{{ route('home') }}" class="navbar-brand me-0">Tailmates</a>

        <form action="{{ route('animals.index') }}" method="get" role="search" class="d-none d-md-block flex-grow-1" style="max-width: 560px">
            <label for="site-search" class="visually-hidden">Search animals</label>
            <div class="search-wrap">
                <x-icon name="search" />
                <input id="site-search" name="q" value="{{ request()->routeIs('animals.index') ? request('q') : '' }}" type="search"
                       placeholder="Search names, breeds or towns" class="form-control search-input">
            </div>
        </form>

        <a href="{{ route('animals.create') }}" class="btn btn-primary btn-sm ms-auto d-lg-none"><x-icon name="plus" class="icon-sm" />List a pet</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-controls="main-nav" aria-expanded="false" aria-label="Toggle navigation">
            <x-icon name="menu" /> Menu
        </button>

        <div class="collapse navbar-collapse flex-grow-0 ms-lg-auto" id="main-nav">
            <form action="{{ route('animals.index') }}" method="get" role="search" class="d-md-none mb-2">
                <label for="m-search" class="visually-hidden">Search animals</label>
                <input id="m-search" name="q" type="search" placeholder="Search animals" class="form-control">
            </form>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                <li class="nav-item"><a href="{{ route('animals.index') }}" @class(['nav-link', 'active' => request()->routeIs('animals.*')]) @if(request()->routeIs('animals.*')) aria-current="page" @endif>Adopt</a></li>
                <li class="nav-item"><a href="{{ route('vets.index') }}" @class(['nav-link', 'active' => request()->routeIs('vets.*')]) @if(request()->routeIs('vets.*')) aria-current="page" @endif>Vets</a></li>
                @auth
                    <li class="nav-item"><a href="{{ route('dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('dashboard', 'vet-profile.*')])>Dashboard</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="post">@csrf<button class="nav-link">Sign out</button></form>
                    </li>
                @else
                    <li class="nav-item"><a href="{{ route('login') }}" @class(['nav-link', 'active' => request()->routeIs('login')])>Sign in</a></li>
                @endauth
                <li class="nav-item d-none d-lg-block ms-lg-2">
                    <a href="{{ route('animals.create') }}" class="btn btn-primary"><x-icon name="plus" class="icon-sm" />List a pet</a>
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
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
    </div>
@endif

<main id="main" class="flex-grow-1">
    {{ $slot }}
</main>

<footer class="bg-ink footer-tm">
    <div class="tm-wrap py-5 small">
        <div class="row g-4 justify-content-between">
            <div class="col-lg-6">
                <p class="tm-heading fs-3 text-white mb-2">Tailmates</p>
                <p class="mb-0">Adopt an animal, rehome one, and find a vet to look after it. Fees and prices are shown for information; payment is arranged directly with the lister or clinic.</p>
            </div>
            <div class="col-lg-auto d-flex gap-5">
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('animals.index') }}">Browse animals</a></li>
                    <li><a href="{{ route('animals.create') }}">List a pet</a></li>
                </ul>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('vets.index') }}">Find a vet</a></li>
                    <li><a href="{{ route('register', ['as' => 'vet']) }}">Join as a vet</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-top border-white-15">
        <p class="tm-wrap py-3 mb-0 text-white-50" style="font-size: .75rem">School project with demo data: people, animals and clinics are invented. Animal photos from Wikimedia Commons; each listing links its source.</p>
    </div>
</footer>

{{-- Shared confirmation dialog for forms with data-confirm (see resources/js/app.js). --}}
<div class="modal fade" id="confirm-modal" tabindex="-1" aria-labelledby="confirm-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-tm">
            <div class="modal-header">
                <h2 class="modal-title tm-heading fs-4" id="confirm-modal-title">Are you sure?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body"><p class="mb-0" data-confirm-message></p></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" data-confirm-ok>Confirm</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>
