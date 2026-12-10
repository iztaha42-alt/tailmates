<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $vet = $user->vetProfile;

        return view('dashboard', [
            'user' => $user,
            'myAnimals' => $user->animals()->with('category')->withCount(['adoptionRequests as pending_count' => fn ($q) => $q->where('status', 'pending')])->latest()->get(),
            'incoming' => AdoptionRequest::with('animal', 'adopter')
                ->whereHas('animal', fn ($q) => $q->where('user_id', $user->id))
                ->orderByRaw("status = 'pending' desc")->latest()->get(),
            'sent' => $user->adoptionRequests()->with('animal.category', 'animal.owner')->latest()->get(),
            'myAppointments' => $user->appointments()->with('service.vetProfile')->latest()->get(),
            'vet' => $vet,
            'clinicAppointments' => $vet
                ? Appointment::with('service', 'owner')->whereIn('vet_service_id', $vet->services()->pluck('id'))
                    ->orderByRaw("status = 'pending' desc")->orderBy('preferred_date')->get()
                : collect(),
        ]);
    }
}
