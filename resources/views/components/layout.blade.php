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
<body class="flex min-h-screen flex-col">
<a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Skip to content</a>

<header class="bg-ink text-white">
    <div class="mx-auto flex h-[72px] max-w-[1440px] items-center gap-4 px-5 lg:gap-8 lg:px-10">
        <a href="{{ route('home') }}" class="heading shrink-0 text-[30px] text-white no-underline">Tailmates</a>

        <form action="{{ route('animals.index') }}" method="get" role="search" class="hidden max-w-[560px] flex-1 md:block">
            <label for="site-search" class="sr-only">Search animals</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 size-[18px] -translate-y-1/2 text-ink-soft" />
                <input id="site-search" name="q" value="{{ request()->routeIs('animals.index') ? request('q') : '' }}" type="search"
                       placeholder="Search names, breeds or towns" class="h-11 w-full rounded-md border-0 bg-white pl-10 pr-3 text-[15px] text-ink placeholder:text-ink-soft focus:outline-none focus:ring-2 focus:ring-salmon">
            </div>
        </form>

        <nav aria-label="Main" class="ml-auto hidden items-center gap-6 text-[15px] font-semibold lg:flex">
            <a href="{{ route('animals.index') }}" @class(['hover:text-salmon', 'text-salmon' => request()->routeIs('animals.*')])>Adopt</a>
            <a href="{{ route('vets.index') }}" @class(['hover:text-salmon', 'text-salmon' => request()->routeIs('vets.*')])>Vets</a>
            @auth
                <a href="{{ route('dashboard') }}" @class(['hover:text-salmon', 'text-salmon' => request()->routeIs('dashboard', 'vet-profile.*')])>Dashboard</a>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="font-semibold hover:text-salmon">Sign out</button></form>
            @else
                <a href="{{ route('login') }}" class="hover:text-salmon">Sign in</a>
            @endauth
            <a href="{{ route('animals.create') }}" class="btn-primary"><x-icon name="plus" class="size-4" />List a pet</a>
        </nav>

        <a href="{{ route('animals.create') }}" class="btn-primary btn-sm ml-auto lg:hidden"><x-icon name="plus" class="size-4" />List a pet</a>
        <details class="group relative lg:hidden">
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-md px-3 py-2 font-semibold hover:bg-white/10 [&::-webkit-details-marker]:hidden">
                <x-icon name="menu" class="size-5" /> Menu
            </summary>
            <div class="absolute right-0 z-30 mt-2 w-64 rounded-md bg-white p-2 text-ink shadow-[0_12px_32px_-8px_rgba(28,43,74,.35)]">
                <form action="{{ route('animals.index') }}" method="get" class="p-2 md:hidden">
                    <label for="m-search" class="sr-only">Search animals</label>
                    <input id="m-search" name="q" type="search" placeholder="Search animals" class="input">
                </form>
                <a href="{{ route('animals.index') }}" class="block rounded px-3 py-2.5 font-semibold hover:bg-paper">Adopt</a>
                <a href="{{ route('vets.index') }}" class="block rounded px-3 py-2.5 font-semibold hover:bg-paper">Vets</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="block rounded px-3 py-2.5 font-semibold hover:bg-paper">Dashboard</a>
                    <form action="{{ route('logout') }}" method="post">@csrf<button class="block w-full rounded px-3 py-2.5 text-left font-semibold hover:bg-paper">Sign out</button></form>
                @else
                    <a href="{{ route('login') }}" class="block rounded px-3 py-2.5 font-semibold hover:bg-paper">Sign in</a>
                @endauth
                <a href="{{ route('animals.create') }}" class="btn-primary mt-2 w-full">List a pet</a>
            </div>
        </details>
    </div>
</header>

@if (session('status') || session('error'))
    <div role="status" @class(['border-b', 'bg-[#e3f0ea] border-go/30 text-[#1d5540]' => session('status'), 'bg-[#fbe4dd] border-signal/30 text-signal-deep' => session('error')])>
        <p class="mx-auto flex max-w-[1440px] items-center gap-2 px-5 py-3 text-[15px] font-semibold lg:px-10">
            <x-icon :name="session('error') ? 'alert' : 'check'" class="size-[18px] shrink-0" />
            {{ session('status') ?? session('error') }}
        </p>
    </div>
@endif

<main id="main" class="flex-1">
    {{ $slot }}
</main>

<footer class="bg-ink text-white/80">
    <div class="mx-auto flex max-w-[1440px] flex-col gap-4 px-5 py-10 text-sm lg:flex-row lg:items-start lg:justify-between lg:px-10">
        <div class="max-w-xl">
            <p class="heading text-2xl text-white">Tailmates</p>
            <p class="mt-2">Adopt an animal, rehome one, and find a vet to look after it. Fees and prices are shown for information; payment is arranged directly with the lister or clinic.</p>
        </div>
        <div class="flex gap-10">
            <ul class="space-y-2">
                <li><a href="{{ route('animals.index') }}" class="hover:text-white">Browse animals</a></li>
                <li><a href="{{ route('animals.create') }}" class="hover:text-white">List a pet</a></li>
            </ul>
            <ul class="space-y-2">
                <li><a href="{{ route('vets.index') }}" class="hover:text-white">Find a vet</a></li>
                <li><a href="{{ route('register', ['as' => 'vet']) }}" class="hover:text-white">Join as a vet</a></li>
            </ul>
        </div>
    </div>
    <p class="mx-auto max-w-[1440px] border-t border-white/15 px-5 py-4 text-xs text-white/60 lg:px-10">School project with demo data: people, animals and clinics are invented. Animal photos from Wikimedia Commons; each listing links its source.</p>
</footer>
</body>
</html>
