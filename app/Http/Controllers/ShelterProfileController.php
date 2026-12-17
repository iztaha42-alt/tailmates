<?php

namespace App\Http\Controllers;

use App\Models\ShelterProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** A shelter or rescue editing its own public profile. */
class ShelterProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isShelter(), 403, __('Only shelter and rescue accounts have a shelter profile.'));

        return view('shelters.profile', [
            'shelter' => $user->shelterProfile ?? new ShelterProfile(['name' => $user->name, 'city' => $user->city, 'kind' => 'shelter']),
        ]);
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->isShelter(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'kind' => ['required', Rule::in(array_keys(ShelterProfile::KINDS))],
            'city' => ['required', 'string', 'max:60'],
            'address' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'website' => ['nullable', 'url:http,https', 'max:160'],
            'opening_hours' => ['nullable', 'string', 'max:120'],
            'about' => ['nullable', 'string', 'max:2000'],
        ]);

        $request->user()->shelterProfile()->updateOrCreate([], $data);

        return redirect()->route('shelter-profile.edit')->with('status', __('Shelter profile saved. It now shows in Shelters & rescues.'));
    }
}
