<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdoptionRequestController extends Controller
{
    public function store(Request $request, Animal $animal)
    {
        $user = $request->user();
        abort_if($animal->user_id === $user->id, 403, "You can't request to adopt your own listing.");

        if ($animal->status !== 'available') {
            return back()->with('error', "{$animal->name} isn't taking new requests right now.");
        }
        if ($animal->adoptionRequests()->where('user_id', $user->id)->exists()) {
            return back()->with('error', "You've already sent a request for {$animal->name}.");
        }

        $data = $request->validate([
            'message' => ['required', 'string', 'min:20', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:32'],
        ], ['message.min' => 'Write at least 20 characters: your home, routine and why you are a good match.']);

        $animal->adoptionRequests()->create($data + ['user_id' => $user->id]);

        return back()->with('status', "Request sent. {$animal->owner->name} will reply on your dashboard.");
    }

    public function update(Request $request, AdoptionRequest $adoptionRequest)
    {
        $animal = $adoptionRequest->animal;
        abort_unless($animal->user_id === $request->user()->id, 403);

        $status = $request->validate(['status' => ['required', Rule::in(['approved', 'declined'])]])['status'];

        DB::transaction(function () use ($adoptionRequest, $animal, $status) {
            $adoptionRequest->update(['status' => $status]);

            if ($status === 'approved') {
                $animal->update(['status' => 'adopted']);
                $animal->adoptionRequests()->whereKeyNot($adoptionRequest->id)
                    ->where('status', 'pending')->update(['status' => 'declined']);
            }
        });

        return back()->with('status', $status === 'approved'
            ? "Approved. {$animal->name} is now marked adopted and other pending requests were declined."
            : 'Request declined.');
    }

    public function destroy(Request $request, AdoptionRequest $adoptionRequest)
    {
        abort_unless($adoptionRequest->user_id === $request->user()->id, 403);
        abort_unless($adoptionRequest->status === 'pending', 403, 'Only requests still waiting for a reply can be withdrawn.');
        $adoptionRequest->delete();

        return back()->with('status', 'Request withdrawn.');
    }
}
