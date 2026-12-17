<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Category;
use App\Models\ShelterProfile;
use App\Models\VetProfile;

class HomeController extends Controller
{
    public function __invoke()
    {
        // The hero's floating entries: two waiting animals with photos and, when there is one,
        // an adopted animal wearing its rosette.
        $withPhoto = fn ($q) => $q->whereNotNull('photo_path')->with('category')->latest();
        $floaters = $withPhoto(Animal::available())->take(2)->get();
        if ($adopted = $withPhoto(Animal::where('status', 'adopted'))->first()) {
            $floaters->push($adopted);
        } elseif ($third = $withPhoto(Animal::available())->skip(2)->first()) {
            $floaters->push($third);
        }

        return view('home', [
            'categories' => Category::withCount(['animals' => fn ($q) => $q->available()])->orderBy('code')->get(),
            'latest' => Animal::available()->with('category')->latest()->take(8)->get(),
            'floaters' => $floaters,
            'availableCount' => Animal::available()->count(),
            'adoptedCount' => Animal::where('status', 'adopted')->count(),
            'shelters' => ShelterProfile::withCount(['animals as available_count' => fn ($q) => $q->available()])
                ->orderByDesc('available_count')->take(3)->get(),
            'shelterCount' => ShelterProfile::count(),
            'vets' => VetProfile::with('services')->withCount('services')->latest()->take(4)->get(),
        ]);
    }
}
