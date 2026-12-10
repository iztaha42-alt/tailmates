<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Category;
use App\Models\VetProfile;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home', [
            'categories' => Category::withCount(['animals' => fn ($q) => $q->available()])->orderBy('code')->get(),
            'latest' => Animal::available()->with('category')->latest()->take(8)->get(),
            'availableCount' => Animal::available()->count(),
            'vets' => VetProfile::with('services')->withCount('services')->latest()->take(4)->get(),
        ]);
    }
}
