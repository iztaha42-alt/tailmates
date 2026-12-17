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

        // English or Arabic for every page (see app/Http/Middleware/SetLocale.php).
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);

        // Listing a pet, asking to adopt one and booking a vet all need an account.
        // A guest who tries is sent to sign up (with a note saying why); after joining,
        // RegisterController sends them back to the page they were on.
        $middleware->redirectGuestsTo(function (Request $request) {
            $notice = match (true) {
                $request->routeIs('animals.create', 'animals.store') => __('You need a free Tailmates account to list a pet for adoption. Create one below, or sign in if you already have one.'),
                $request->routeIs('adoption-requests.store') => __('You need a free Tailmates account to ask to adopt a pet. Create one below, or sign in if you already have one.'),
                $request->routeIs('appointments.store') => __('You need a free Tailmates account to book a vet. Create one below, or sign in if you already have one.'),
                default => null,
            };

            if ($notice === null) {
                return route('login');
            }

            $request->session()->flash('notice', $notice);

            return route('register');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Vercel cuts long log lines from the front, which hides the message of a stack trace.
        // Log every error as one short line instead: class, message, file and line.
        $exceptions->report(function (Throwable $e) {
            error_log('[tailmates] '.get_class($e).': '.$e->getMessage().' @ '.$e->getFile().':'.$e->getLine());
        })->stop();
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
