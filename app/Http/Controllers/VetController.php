<?php

namespace App\Http\Controllers;

use App\Models\VetProfile;
use Illuminate\Http\Request;

class VetController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:60'],
        ]);

        $vets = VetProfile::with('services')
            ->has('services')
            ->when($filters['city'] ?? null, fn ($q, $v) => $q->whereLike('city', "%{$v}%"))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->whereLike('clinic_name', "%{$term}%")
                    ->orWhereHas('services', fn ($s) => $s->whereLike('name', "%{$term}%")));
            })
            ->orderBy('clinic_name')
            ->paginate(10)
            ->withQueryString();

        return view('vets.index', [
            'vets' => $vets,
            'filters' => $filters,
            'cities' => VetProfile::has('services')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    public function show(VetProfile $vetProfile)
    {
        $vetProfile->load('services', 'user');

        return view('vets.show', ['vet' => $vetProfile]);
    }
}
