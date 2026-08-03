<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\Marketing\RecommendationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * The "AI fusion" digest: browsing behavior -> personalized product picks by email.
 * Strictly consent-gated: skips anyone unsubscribed or over cadence.
 */
class SendPersonalizedDigests extends Command
{
    protected $signature = 'marketing:send-digests';
    protected $description = 'Send personalized product digests to opted-in customers';

    public function handle(RecommendationService $recs): int
    {
        User::where('role', 'customer')
            ->whereHas('marketingPreference', fn ($q) => $q
                ->where('digest_enabled', true)->whereNull('unsubscribed_all_at'))
            ->whereDoesntHave('emailLogs', fn ($q) => $q
                ->where('kind', 'digest')->where('sent_at', '>=', now()->subDays(6)))
            ->chunkById(100, function ($users) use ($recs) {
                foreach ($users as $user) {
                    $picks = $recs->forUser($user);
                    if ($picks->count() < 3) {
                        continue; // nothing worth sending beats sending noise
                    }
                    Mail::to($user)->queue(new \App\Mail\PersonalizedDigest($user, $picks));
                    $user->emailLogs()->create([
                        'kind' => 'digest', 'subject' => 'Picked for you this week ✨', 'sent_at' => now(),
                    ]);
                }
            });

        return self::SUCCESS;
    }
}
