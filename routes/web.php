<?php

use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShelterController;
use App\Http\Controllers\ShelterProfileController;
use App\Http\Controllers\VetController;
use App\Http\Controllers\VetProfileController;
use App\Http\Controllers\VetServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');

// The language switch: remember the choice and go back to the same page.
Route::get('/language/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back(fallback: route('home'));
})->whereIn('locale', array_keys(config('tailmates.locales')))->name('locale');

Route::get('/animals', [AnimalController::class, 'index'])->name('animals.index');
Route::get('/vets', [VetController::class, 'index'])->name('vets.index');
Route::get('/vets/{vetProfile}', [VetController::class, 'show'])->name('vets.show');
Route::get('/shelters', [ShelterController::class, 'index'])->name('shelters.index');
Route::get('/shelters/{shelterProfile}', [ShelterController::class, 'show'])->name('shelters.show');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    // Sign in with Google: out to Google, back to the callback, and (first time only) a short finish step.
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
    Route::get('/join/google', [GoogleController::class, 'finish'])->name('google.finish');
    Route::post('/join/google', [GoogleController::class, 'store'])->name('google.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/animals/create', [AnimalController::class, 'create'])->name('animals.create');
    Route::post('/animals', [AnimalController::class, 'store'])->name('animals.store');
    Route::get('/animals/{animal}/edit', [AnimalController::class, 'edit'])->name('animals.edit');
    Route::put('/animals/{animal}', [AnimalController::class, 'update'])->name('animals.update');
    Route::delete('/animals/{animal}', [AnimalController::class, 'destroy'])->name('animals.destroy');

    Route::post('/animals/{animal}/requests', [AdoptionRequestController::class, 'store'])->name('adoption-requests.store');
    Route::patch('/adoption-requests/{adoptionRequest}', [AdoptionRequestController::class, 'update'])->name('adoption-requests.update');
    Route::delete('/adoption-requests/{adoptionRequest}', [AdoptionRequestController::class, 'destroy'])->name('adoption-requests.destroy');

    Route::post('/vets/{vetProfile}/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');

    Route::get('/vet-profile', [VetProfileController::class, 'edit'])->name('vet-profile.edit');
    Route::put('/vet-profile', [VetProfileController::class, 'update'])->name('vet-profile.update');
    Route::post('/vet-services', [VetServiceController::class, 'store'])->name('vet-services.store');
    Route::delete('/vet-services/{vetService}', [VetServiceController::class, 'destroy'])->name('vet-services.destroy');

    Route::get('/shelter-profile', [ShelterProfileController::class, 'edit'])->name('shelter-profile.edit');
    Route::put('/shelter-profile', [ShelterProfileController::class, 'update'])->name('shelter-profile.update');
});

Route::get('/animals/{animal}', [AnimalController::class, 'show'])->name('animals.show');
