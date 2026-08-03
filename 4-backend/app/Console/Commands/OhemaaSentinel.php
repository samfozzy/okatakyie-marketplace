<?php

namespace App\Console\Commands;

use App\Models\Delivery;
use App\Models\Dispute;
use App\Models\Payout;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * OPS SENTINEL: hourly anomaly watch with hard thresholds — numbers, never vibes.
 * Anomalies email admin@ with the metric, the threshold, and the first move.
 */
class OhemaaSentinel extends Command
{
    protected $signature = 'ohemaa:sentinel';
    protected $description = 'Hourly operational anomaly watch';

    public function handle(): int
    {
        $alerts = [];

        $searching = Delivery::where('status', 'searching')->where('created_at', '<=', now()->subMinutes(15))->count();
        if ($searching > 3) $alerts[] = "DISPATCH: {$searching} jobs unclaimed >15 min — check rider density / consider zone alert.";

        $failed = Payout::where('status', 'failed')->where('updated_at', '>=', now()->subHours(2))->count();
        if ($failed > 2) $alerts[] = "PAYOUTS: {$failed} Hubtel failures in 2h — check gateway status; reserve runbook if sustained.";

        $disputes = Dispute::whereNull('resolved_at')->where('created_at', '>=', now()->subDay())->count();
        if ($disputes > 5) $alerts[] = "TRUST: {$disputes} disputes opened in 24h — review before pattern hardens.";

        if ($alerts) {
            Mail::raw("OHEMAA SENTINEL — anomalies detected:\n\n- " . implode("\n- ", $alerts),
                fn ($m) => $m->to(config('mail.admin_address', 'admin@okatakyie.com'))
                    ->subject('⚠ Ohemaa Sentinel: ' . count($alerts) . ' anomaly(ies)'));
        }

        $this->info(count($alerts) . ' alert(s).');
        return self::SUCCESS;
    }
}
