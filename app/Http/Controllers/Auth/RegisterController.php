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
        return view('auth.register', ['role' => $request->query('as') === 'vet' ? 'vet' : 'member']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'city' => ['required', 'string', 'max:60'],
            'role' => ['required', Rule::in([User::ROLE_MEMBER, User::ROLE_VET])],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();

        // intended(): if a guest was stopped on the way to listing or adopting a pet,
        // send them back there; otherwise to the usual first page for their role.
        return $user->isVet()
            ? redirect()->intended(route('vet-profile.edit'))->with('status', 'Welcome to Tailmates. Set up your clinic so pet owners can find you.')
            : redirect()->intended(route('animals.index'))->with('status', 'Welcome to Tailmates.');
    }
}
