<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Vercel terminates HTTPS at its proxy; trust it so generated URLs use https.
        $middleware->trustProxies(at: '*');

        // Listing a pet, asking to adopt one and booking a vet all need an account.
        // A guest who tries is sent to sign up (with a note saying why); after joining,
        // RegisterController sends them back to the page they were on.
        $middleware->redirectGuestsTo(function (Request $request) {
            $action = match (true) {
                $request->routeIs('animals.create', 'animals.store') => 'list a pet for adoption',
                $request->routeIs('adoption-requests.store') => 'ask to adopt a pet',
                $request->routeIs('appointments.store') => 'book a vet',
                default => null,
            };

            if ($action === null) {
                return route('login');
            }

            $request->session()->flash('notice', "You need a free Tailmates account to {$action}. Create one below, or sign in if you already have one.");

            return route('register');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
