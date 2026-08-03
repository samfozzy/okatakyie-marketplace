<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * A rate cliff you can see coming is a policy; one you can't is a betrayal.
 * Emails every active vendor when the platform passes 400 and 480 released
 * purchases: "the introductory 10% ends soon — standard 20% begins at 500."
 */
class IntroRateAlerts extends Command
{
    protected $signature = 'marketing:intro-rate-alerts';
    protected $description = 'Notify vendors as the introductory commission threshold approaches';

    public function handle(): int
    {
        $released  = Order::where('status', 'released')->whereNotNull('parent_id')->count();
        $threshold = (int) config('marketplace.intro_purchase_threshold');

        foreach ([400, 480] as $milestone) {
            if ($released < $milestone || $released >= $threshold) {
                continue;
            }

            User::where('role', 'vendor')->whereHas('vendorProfile', fn ($q) => $q->where('status', 'approved'))
                ->whereDoesntHave('emailLogs', fn ($q) => $q->where('kind', "intro_rate_{$milestone}"))
                ->chunkById(100, function ($vendors) use ($milestone, $released, $threshold) {
                    foreach ($vendors as $vendor) {
                        Mail::to($vendor)->queue(new \App\Mail\IntroRateMilestone($released, $threshold));
                        $vendor->emailLogs()->create([
                            'kind'    => "intro_rate_{$milestone}",
                            'subject' => 'Heads-up: the introductory 10% rate is ending soon',
                            'sent_at' => now(),
                        ]);
                    }
                });
        }

        return self::SUCCESS;
    }
}
