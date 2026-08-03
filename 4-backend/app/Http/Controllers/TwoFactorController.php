<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

/**
 * TOTP two-factor for staff. Uses google2fa (composer require pragmarx/google2fa).
 * Setup -> confirm enrollment -> per-session challenge. Recovery codes stored
 * encrypted. The EnsureTwoFactor middleware blocks privileged routes until passed.
 */
class TwoFactorController extends Controller
{
    public function setup(Request $request)
    {
        $g = new Google2FA();
        $secret = $request->user()->two_factor_secret
            ? Crypt::decryptString($request->user()->two_factor_secret)
            : $g->generateSecretKey();

        $request->user()->update(['two_factor_secret' => Crypt::encryptString($secret)]);

        $qr = $g->getQRCodeUrl('Okatakyie', $request->user()->email, $secret);

        return view('auth.2fa-setup', ['secret' => $secret, 'qrUrl' => $qr]);
    }

    public function confirm(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);
        $g = new Google2FA();
        $secret = Crypt::decryptString($request->user()->two_factor_secret);

        if (! $g->verifyKey($secret, $request->code)) {
            return back()->withErrors(['code' => 'Invalid code. Try again.']);
        }

        $codes = collect(range(1, 8))->map(fn () => \Illuminate\Support\Str::random(10))->all();
        $request->user()->update([
            'two_factor_confirmed_at'   => now(),
            'two_factor_recovery_codes' => Crypt::encryptString(json_encode($codes)),
        ]);
        $request->session()->put('2fa_passed', true);

        return redirect()->route('admin.dashboard')
            ->with('recovery_codes', $codes)
            ->with('status', 'Two-factor enabled. Save your recovery codes now — they will not be shown again.');
    }

    public function challenge()
    {
        return view('auth.2fa-challenge');
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $g = new Google2FA();
        $secret = Crypt::decryptString($request->user()->two_factor_secret);

        if ($g->verifyKey($secret, $request->code)) {
            $request->session()->put('2fa_passed', true);
            return redirect()->intended(route('admin.dashboard'));
        }

        // recovery-code fallback
        $codes = json_decode(Crypt::decryptString($request->user()->two_factor_recovery_codes ?? Crypt::encryptString('[]')), true);
        if (in_array($request->code, $codes, true)) {
            $request->session()->put('2fa_passed', true);
            $request->user()->update(['two_factor_recovery_codes' =>
                Crypt::encryptString(json_encode(array_values(array_diff($codes, [$request->code]))))]);
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['code' => 'Invalid code.']);
    }
}
