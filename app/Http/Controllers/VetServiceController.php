<?php

namespace App\Http\Controllers;

use App\Models\VetService;
use Illuminate\Http\Request;

class VetServiceController extends Controller
{
    public function store(Request $request)
    {
        $profile = $request->user()->vetProfile;
        if (! $profile) {
            return redirect()->route('vet-profile.edit')->with('error', __('Save your clinic profile before adding services.'));
        }

        $profile->services()->create($request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:200'],
            'price' => ['required', 'integer', 'min:0', 'max:100000'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'],
        ]));

        return redirect()->route('vet-profile.edit')->with('status', __('Service added. It now shows on your public profile.'));
    }

    public function destroy(Request $request, VetService $vetService)
    {
        abort_unless($vetService->vetProfile->user_id === $request->user()->id, 403);
        $vetService->delete();

        return back()->with('status', __('Service removed.'));
    }
}
