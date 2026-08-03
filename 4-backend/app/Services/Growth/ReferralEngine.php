<?php

namespace App\Services\Growth;

use App\Models\User;
use App\Models\Referral;
use App\Models\Order;
use Illuminate\Support\Str;

/**
 * Word-of-mouth, systematised — the highest-trust, lowest-cost growth there is.
 *
 * A real customer sharing a code with a friend converts far better than any ad,
 * because the trust is already there. This engine issues codes, tracks referrals,
 * and releases a reward ONLY when the referred friend completes a real, escrow-
 * released order — so it can't be gamed by self-referral or fake sign-ups.
 *
 * Anti-abuse is the whole game with referrals; the guards are in qualify().
 */
class ReferralEngine
{
    // Reward only after a genuine completed purchase over a floor, to stop gaming.
    private const MIN_QUALIFYING_ORDER_PESEWAS = 10000;   // GH₵100
    private const REFERRER_REWARD_PESEWAS      = 3000;    // GH₵30 store credit
    private const REFEREE_REWARD_PESEWAS       = 3000;    // GH₵30 off first order

    /** Get (or mint) a user's personal referral code. */
    public function codeFor(User $user): string
    {
        return $user->referral_code ?? tap(
            strtoupper(Str::of($user->name)->substr(0,3).Str::random(4)),
            fn ($code) => $user->update(['referral_code' => $code])
        );
    }

    /** Record that someone signed up via a code. No reward yet — that waits for a real purchase. */
    public function register(string $code, User $newUser): ?Referral
    {
        $referrer = User::where('referral_code', $code)->first();

        // Guards: code must exist, and you cannot refer yourself.
        if (! $referrer || $referrer->id === $newUser->id) return null;
        if (Referral::where('referee_id', $newUser->id)->exists()) return null; // one referral per new user

        return Referral::create([
            'referrer_id' => $referrer->id,
            'referee_id'  => $newUser->id,
            'code'        => $code,
            'status'      => 'pending',   // becomes 'qualified' on first real order
        ]);
    }

    /** Called when an order completes. Releases rewards if this unlocks a referral. */
    public function qualify(Order $order): void
    {
        $ref = Referral::where('referee_id', $order->user_id)->where('status','pending')->first();
        if (! $ref) return;

        // Must be a genuine, escrow-released order over the floor.
        if ($order->status !== 'completed') return;
        if ($order->subtotal_pesewas < self::MIN_QUALIFYING_ORDER_PESEWAS) return;

        // Extra anti-abuse: referrer & referee must differ on device/payment fingerprint
        // (enforced at order level; here we trust the completed-order signal).
        $ref->update([
            'status' => 'qualified',
            'qualified_at' => now(),
            'referrer_reward_pesewas' => self::REFERRER_REWARD_PESEWAS,
            'referee_reward_pesewas'  => self::REFEREE_REWARD_PESEWAS,
        ]);

        // Credits are issued as store credit (not cash) — cheaper, and keeps money on-platform.
        app(StoreCreditService::class)->grant($ref->referrer_id, self::REFERRER_REWARD_PESEWAS, "Referral reward: {$ref->code}");
        app(StoreCreditService::class)->grant($ref->referee_id,  self::REFEREE_REWARD_PESEWAS,  "Welcome reward via referral");
    }

    /** A user's referral dashboard numbers. */
    public function stats(User $user): array
    {
        $refs = Referral::where('referrer_id', $user->id)->get();
        return [
            'code'      => $this->codeFor($user),
            'invited'   => $refs->count(),
            'qualified' => $refs->where('status','qualified')->count(),
            'earned_pesewas' => $refs->where('status','qualified')->sum('referrer_reward_pesewas'),
            'share_url' => url('/?ref='.$this->codeFor($user)),
        ];
    }
}
