<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * "Sign in with Google".
 *
 * 1. redirect(): send the visitor to Google's sign-in screen.
 * 2. callback(): Google sends them back with their Google profile. A returning user
 *    (matched by Google id, or by the same email) is signed in straight away.
 * 3. A first-time visitor is not created yet: their Google profile waits in the session
 *    while finish() asks once for their role and town, then the account is created.
 */
class GoogleController extends Controller
{
    private const PENDING = 'google_signup';

    public static function enabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function redirect()
    {
        if (! self::enabled()) {
            return redirect()->route('login')->with('error', __("Google sign-in isn't set up on this site yet. Use your email and password."));
        }

        return $this->google()->redirect();
    }

    public function callback(Request $request)
    {
        if (! self::enabled()) {
            return redirect()->route('login');
        }

        try {
            $google = $this->google()->user();
        } catch (Throwable) {
            return redirect()->route('login')->with('error', __("Google sign-in didn't complete. Please try again."));
        }

        if (! $google->getEmail()) {
            return redirect()->route('login')->with('error', __("Your Google account didn't share an email address, so we can't sign you in with it."));
        }

        $user = User::where('google_id', $google->getId())->first()
            ?? User::where('email', $google->getEmail())->first();

        if ($user) {
            // Link Google to an account that first joined with email and password.
            $user->forceFill([
                'google_id' => $google->getId(),
                'avatar' => $user->avatar ?: $google->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return $this->signIn($request, $user, route('dashboard'));
        }

        $request->session()->put(self::PENDING, [
            'id' => $google->getId(),
            'name' => $google->getName() ?: str($google->getEmail())->before('@')->toString(),
            'email' => $google->getEmail(),
            'avatar' => $google->getAvatar(),
        ]);

        return redirect()->route('google.finish');
    }

    public function finish(Request $request)
    {
        $pending = $request->session()->get(self::PENDING);
        if (! $pending) {
            return redirect()->route('register');
        }

        return view('auth.google-finish', [
            'pending' => $pending,
            'role' => $request->query('as', User::ROLE_MEMBER),
        ]);
    }

    public function store(Request $request)
    {
        $pending = $request->session()->get(self::PENDING);
        if (! $pending) {
            return redirect()->route('register');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'city' => ['required', 'string', 'max:60'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        // Someone may have registered this email with a password in the meantime.
        if (User::where('email', $pending['email'])->exists()) {
            $request->session()->forget(self::PENDING);

            return redirect()->route('login')->with('error', __('An account with that email already exists. Sign in, then use Google next time.'));
        }

        $user = new User($data + ['email' => $pending['email']]);
        $user->forceFill([
            'google_id' => $pending['id'],
            'avatar' => $pending['avatar'],
            'email_verified_at' => now(),
        ])->save();

        $request->session()->forget(self::PENDING);

        return $this->signIn($request, $user, RegisterController::firstPage($user), __('Welcome to Tailmates.'));
    }

    /**
     * The Google driver, told to send people back to this site's own callback address.
     * Built from the current request, so it is the live https address on Vercel and
     * http://localhost on Sail, whatever APP_URL says. GOOGLE_REDIRECT_URI still wins if set.
     */
    private function google()
    {
        return Socialite::driver('google')->redirectUrl(
            config('services.google.redirect') ?: route('google.callback')
        );
    }

    private function signIn(Request $request, User $user, string $default, ?string $status = null)
    {
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended($default)->with('status', $status ?? __('Signed in with Google. Welcome back, :name.', ['name' => $user->name]));
    }
}
