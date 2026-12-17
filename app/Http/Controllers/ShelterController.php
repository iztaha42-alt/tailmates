<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\ShelterProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The public Shelters & Rescues directory and each shelter's page. */
class ShelterController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:60'],
            'kind' => ['nullable', Rule::in(array_keys(ShelterProfile::KINDS))],
        ]);

        $shelters = ShelterProfile::query()
            ->withCount(['animals as available_count' => fn ($q) => $q->available()])
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->whereLike('name', "%{$term}%"))
            ->when($filters['city'] ?? null, fn ($q, $v) => $q->whereLike('city', "%{$v}%"))
            ->when($filters['kind'] ?? null, fn ($q, $v) => $q->where('kind', $v))
            ->orderByDesc('available_count')->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('shelters.index', [
            'shelters' => $shelters,
            'filters' => $filters,
            'cities' => ShelterProfile::distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    public function show(ShelterProfile $shelterProfile)
    {
        return view('shelters.show', [
            'shelter' => $shelterProfile,
            'animals' => Animal::available()->with('category')
                ->where('user_id', $shelterProfile->user_id)->latest()->get(),
            'adoptedCount' => Animal::where('user_id', $shelterProfile->user_id)->where('status', 'adopted')->count(),
        ]);
    }
}
