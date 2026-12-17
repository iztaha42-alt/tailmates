<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create(Request $request)
    {
        $role = $request->query('as');

        return view('auth.register', ['role' => array_key_exists($role, User::ROLES) ? $role : User::ROLE_MEMBER]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'city' => ['required', 'string', 'max:60'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        // intended(): if a guest was stopped on the way to listing or adopting a pet,
        // send them back there; otherwise to the usual first page for their role.
        return redirect()->intended(self::firstPage($user))->with('status', match ($user->role) {
            User::ROLE_VET => __('Welcome to Tailmates. Set up your clinic so pet owners can find you.'),
            User::ROLE_SHELTER => __('Welcome to Tailmates. Set up your shelter profile so adopters can find you.'),
            default => __('Welcome to Tailmates.'),
        });
    }

    /** Where a brand-new account goes first: vets and shelters set up their profile. */
    public static function firstPage(User $user): string
    {
        return match ($user->role) {
            User::ROLE_VET => route('vet-profile.edit'),
            User::ROLE_SHELTER => route('shelter-profile.edit'),
            default => route('animals.index'),
        };
    }
}
