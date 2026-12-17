<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Support\Photos;
use Illuminate\Validation\Rule;

class AnimalController extends Controller
{
    public const SORTS = ['newest' => 'Newest first', 'fee_low' => 'Lowest fee', 'youngest' => 'Youngest first', 'oldest' => 'Oldest first'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
            'sex' => ['nullable', Rule::in(array_keys(Animal::SEXES))],
            'size' => ['nullable', Rule::in(array_keys(Animal::SIZES))],
            'age' => ['nullable', Rule::in(array_keys(Animal::AGES))],
            'city' => ['nullable', 'string', 'max:60'],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
        ]);

        $category = isset($filters['category']) ? Category::where('slug', $filters['category'])->first() : null;

        $animals = Animal::available()
            ->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $q->where(fn ($w) => $w->whereLike('name', "%{$term}%")
                    ->orWhereLike('breed', "%{$term}%")
                    ->orWhereLike('city', "%{$term}%"));
            })
            ->when($filters['sex'] ?? null, fn ($q, $v) => $q->where('sex', $v))
            ->when($filters['size'] ?? null, fn ($q, $v) => $q->where('size', $v))
            ->when($filters['age'] ?? null, fn ($q, $v) => $q->whereBetween('age_months', [Animal::AGES[$v]['min'], Animal::AGES[$v]['max']]))
            ->when($filters['city'] ?? null, fn ($q, $v) => $q->whereLike('city', "%{$v}%"))
            ->when($filters['sort'] ?? 'newest', fn ($q, $sort) => match ($sort) {
                'fee_low' => $q->orderBy('fee')->latest(),
                'youngest' => $q->orderBy('age_months'),
                'oldest' => $q->orderByDesc('age_months'),
                default => $q->latest(),
            })
            ->paginate(12)
            ->withQueryString();

        return view('animals.index', [
            'animals' => $animals,
            'filters' => $filters,
            'category' => $category,
            'categories' => Category::withCount(['animals' => fn ($q) => $q->available()])->orderBy('code')->get(),
            'totalAvailable' => Animal::available()->count(),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Animal $animal)
    {
        $animal->load('category', 'owner');
        $user = auth()->user();

        // A guest has to join before asking to adopt; remember this animal so that
        // signing up or signing in brings them straight back to its request form.
        if (! $user && $animal->status === 'available') {
            redirect()->setIntendedUrl(route('animals.show', $animal).'#request');
        }

        return view('animals.show', [
            'animal' => $animal,
            'isOwner' => $user?->id === $animal->user_id,
            'myRequest' => $user ? $animal->adoptionRequests()->where('user_id', $user->id)->first() : null,
            'requests' => $user?->id === $animal->user_id ? $animal->adoptionRequests()->with('adopter')->latest()->get() : collect(),
            'similar' => Animal::available()->with('category')
                ->where('category_id', $animal->category_id)->whereKeyNot($animal->id)
                ->latest()->take(4)->get(),
        ]);
    }

    public function create()
    {
        return view('animals.form', ['animal' => new Animal(['sex' => 'female', 'size' => 'medium']), 'categories' => Category::orderBy('code')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo_path'] = $request->hasFile('photo') ? Photos::storeUpload($request->file('photo')) : null;

        $animal = $request->user()->animals()->create($data);

        return redirect()->route('animals.show', $animal)->with('status', "{$animal->name} is listed. You'll see adoption requests on your dashboard.");
    }

    public function edit(Animal $animal)
    {
        $this->authorizeOwner($animal);

        return view('animals.form', ['animal' => $animal, 'categories' => Category::orderBy('code')->get()]);
    }

    public function update(Request $request, Animal $animal)
    {
        $this->authorizeOwner($animal);
        $data = $this->validated($request, true);

        if ($request->hasFile('photo')) {
            Photos::delete($animal->photo_path);
            $data['photo_path'] = Photos::storeUpload($request->file('photo'));
        }

        $animal->update($data);

        return redirect()->route('animals.show', $animal)->with('status', 'Listing updated.');
    }

    public function destroy(Animal $animal)
    {
        $this->authorizeOwner($animal);
        Photos::delete($animal->photo_path);
        $animal->delete();

        return redirect()->route('dashboard')->with('status', "{$animal->name}'s listing was removed.");
    }

    private function validated(Request $request, bool $editing = false): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'category_id' => ['required', 'exists:categories,id'],
            'breed' => ['nullable', 'string', 'max:60'],
            'sex' => ['required', Rule::in(array_keys(Animal::SEXES))],
            'age_years' => ['required', 'integer', 'min:0', 'max:40'],
            'age_extra_months' => ['required', 'integer', 'min:0', 'max:11'],
            'size' => ['required', Rule::in(array_keys(Animal::SIZES))],
            'city' => ['required', 'string', 'max:60'],
            'fee' => ['required', 'integer', 'min:0', 'max:100000'],
            'description' => ['required', 'string', 'min:30', 'max:3000'],
            'photo' => ['nullable', 'image', 'max:5120'],
            'status' => [$editing ? 'required' : 'nullable', Rule::in(array_keys(Animal::STATUSES))],
        ], [
            'description.min' => 'Tell adopters a bit more: at least 30 characters about personality, routine and needs.',
        ]);

        $data['age_months'] = $data['age_years'] * 12 + $data['age_extra_months'];
        foreach (['vaccinated', 'neutered', 'good_with_kids', 'good_with_pets'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }
        unset($data['age_years'], $data['age_extra_months'], $data['photo']);
        $data['status'] ??= 'available';

        return $data;
    }

    private function authorizeOwner(Animal $animal): void
    {
        abort_unless(auth()->id() === $animal->user_id, 403, 'Only the person who listed this animal can change it.');
    }
}
