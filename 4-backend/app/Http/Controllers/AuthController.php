<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

/**
 * Identity model: EVERYONE registers as a customer. "Vendor" and "Rider" are
 * earned states, not sign-up checkboxes — the registration form's role picker
 * simply routes the new account onward (/sell for vendor onboarding + KYC,
 * /ride for rider onboarding + vehicle docs). Roles flip only on admin approval.
 * This keeps one clean account system and puts verification before privilege.
 */
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:120',
            'email'    => 'required|email|max:190|unique:users,email',
            'phone'    => 'required|string|max:20|unique:users,phone',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
            'intent'   => 'required|in:customer,vendor,rider',
            'terms'    => 'accepted',   // timestamped consent to T&Cs + privacy policy
        ]);

        $user = User::create([
            'name' => $data['name'], 'email' => $data['email'],
            'phone' => $data['phone'], 'password' => $data['password'],
            'role' => 'customer',
        ]);

        Auth::login($user, remember: true);
        // event(new Registered($user)) -> email verification + Akwaaba email

        return match ($data['intent']) {
            'vendor' => redirect()->route('vendor.onboarding.start')
                ->with('status', 'Account created! Now set up your shop — founding vendors register free.'),
            'rider'  => redirect()->route('rider.onboarding.start')
                ->with('status', 'Account created! Add your vehicle and documents to start earning.'),
            default  => redirect()->route('home')
                ->with('status', 'Akwaaba to Okatakyie! Your account is ready.'),
        };
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'These credentials do not match our records.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // Land each role on its own panel.
        return redirect()->intended(match (Auth::user()->role) {
            'admin'  => route('admin.dashboard'),
            'vendor' => route('vendor.dashboard'),
            'rider'  => route('rider.dashboard'),
            default  => route('home'),
        });
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));

        // Same response either way — never confirm whether an email exists.
        return back()->with('status', 'If that email is registered, a reset link is on its way.');
    }

    /**
     * Show the reset form. Route::view() cannot pass the {token} route parameter
     * into a Blade view, so the form would have no way to submit it back - the
     * standard Laravel reset link also appends ?email=, passed through here too.
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email', '')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'),
            fn (User $user, string $password) => $user->forceFill(['password' => $password])->save());

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Password updated — sign in with your new password.')
            : back()->withErrors(['email' => __($status)]);
    }
}
