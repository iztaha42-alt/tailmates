<?php

namespace App\Http\Controllers;

use App\Models\VetProfile;
use Illuminate\Http\Request;

class VetProfileController extends Controller
{
    public function edit(Request $request)
    {
        abort_unless($request->user()->isVet(), 403, __('Only vet accounts have a clinic profile.'));

        return view('vets.profile', ['vet' => $request->user()->vetProfile ?? new VetProfile(['city' => $request->user()->city])]);
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->isVet(), 403);

        $data = $request->validate([
            'clinic_name' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:60'],
            'address' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'species_treated' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->vetProfile()->updateOrCreate([], $data);

        return redirect()->route('vet-profile.edit')->with('status', __('Clinic profile saved.'));
    }
}
