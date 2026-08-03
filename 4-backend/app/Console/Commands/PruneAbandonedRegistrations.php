<?php

namespace App\Console\Commands;

use App\Models\VendorProfile;
use Illuminate\Console\Command;

/**
 * Vendor registrations that never paid and never uploaded KYC go stale after
 * 14 days. Pruning them keeps shop names available and the funnel honest.
 * (Founding vendors skip pending_payment entirely, so none are ever pruned.)
 */
class PruneAbandonedRegistrations extends Command
{
    protected $signature = 'vendors:prune-abandoned';
    protected $description = 'Remove vendor registrations stuck in pending_payment for 14+ days';

    public function handle(): int
    {
        $pruned = VendorProfile::where('status', 'pending_payment')
            ->where('created_at', '<=', now()->subDays(14))
            ->delete();

        $this->info("Pruned {$pruned} abandoned registration(s).");

        return self::SUCCESS;
    }
}
