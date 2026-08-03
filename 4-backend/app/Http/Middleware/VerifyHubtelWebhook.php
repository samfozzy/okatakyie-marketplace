<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * The webhook is the softest money-target: a forged "payment successful" call
 * would hand an attacker free goods. Three gates before the request is even
 * allowed to reach the controller (which then STILL verifies via Hubtel's
 * status API — defence in depth, verify-then-trust):
 *   1. IP allowlist  — only Hubtel's published ranges (env HUBTEL_WEBHOOK_IPS)
 *   2. HMAC signature — X-Hubtel-Signature must equal HMAC-SHA256(body, secret)
 *   3. Timing-safe compare — hash_equals, never ==, to defeat timing attacks
 */
class VerifyHubtelWebhook
{
    public function handle(Request $request, Closure $next)
    {
        // Gate 1 — IP allowlist
        $allowed = array_filter(explode(',', (string) config('services.hubtel.webhook_ips')));
        if (! empty($allowed) && ! in_array($request->ip(), $allowed, true)) {
            Log::warning('Hubtel webhook rejected: IP not allowlisted', ['ip' => $request->ip()]);
            abort(403, 'Origin not permitted.');
        }

        // Gate 2 + 3 — HMAC signature, timing-safe
        $secret = (string) config('services.hubtel.webhook_secret');
        if ($secret !== '') {
            $expected = hash_hmac('sha256', $request->getContent(), $secret);
            $provided = (string) $request->header('X-Hubtel-Signature', '');

            if (! hash_equals($expected, $provided)) {
                Log::warning('Hubtel webhook rejected: bad signature', ['ip' => $request->ip()]);
                abort(403, 'Invalid signature.');
            }
        }

        return $next($request);
    }
}
