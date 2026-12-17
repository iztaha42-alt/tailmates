<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\VetProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public const TIMES = ['morning' => 'Morning (8–12)', 'afternoon' => 'Afternoon (12–17)', 'evening' => 'Evening (17–20)'];

    public function store(Request $request, VetProfile $vetProfile)
    {
        abort_if($vetProfile->user_id === $request->user()->id, 403, __("You can't book your own clinic."));

        $data = $request->validate([
            'vet_service_id' => ['required', Rule::exists('vet_services', 'id')->where('vet_profile_id', $vetProfile->id)],
            'pet_name' => ['required', 'string', 'max:40'],
            'pet_species' => ['required', 'string', 'max:40'],
            'preferred_date' => ['required', 'date', 'after:today'],
            'preferred_time' => ['required', Rule::in(array_keys(self::TIMES))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'vet_service_id.required' => __('Choose the service you need.'),
            'preferred_date.after' => __('Pick a date from tomorrow onwards.'),
        ]);

        $request->user()->appointments()->create($data);

        return redirect()->route('vets.show', $vetProfile)
            ->with('status', __("Appointment requested for :pet. The clinic will accept or decline it; you'll see the answer on your dashboard.", ['pet' => $data['pet_name']]));
    }

    public function update(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->service->vetProfile->user_id === $request->user()->id, 403);
        $status = $request->validate(['status' => ['required', Rule::in(['accepted', 'declined'])]])['status'];
        $appointment->update(['status' => $status]);

        return back()->with('status', $status === 'accepted' ? __('Appointment accepted.') : __('Appointment declined.'));
    }
}
