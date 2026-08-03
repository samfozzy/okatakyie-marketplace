<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Kills the #1 real-world attack: a reused admin password. Privileged roles
 * (admin, finance) cannot touch any privileged route until 2FA is both
 * ENROLLED and CONFIRMED this session. No exceptions, no "remember this device"
 * for the money desk.
 */
class EnsureTwoFactor
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && in_array($user->role, ['admin', 'finance'], true)) {
            if (! $user->two_factor_confirmed_at) {
                return redirect()->route('2fa.setup')
                    ->with('warning', 'Two-factor authentication is mandatory for staff accounts. Enroll to continue.');
            }
            if (! $request->session()->get('2fa_passed')) {
                return redirect()->route('2fa.challenge');
            }
        }

        return $next($request);
    }
}
