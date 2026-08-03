<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\Payments\EscrowService;
use Illuminate\Console\Command;

/**
 * The 3-day auto-release. Scheduled every five minutes (routes/console.php or
 * Kernel schedule; on BonoHost shared hosting, a cPanel cron running
 * `php artisan schedule:run` every minute drives it).
 */
class ReleaseDueEscrows extends Command
{
    protected $signature = 'escrow:release-due';
    protected $description = 'Release escrow for delivered orders past the confirmation window';

    public function handle(EscrowService $escrow): int
    {
        Order::where('status', 'delivered')
            ->whereNotNull('escrow_release_due_at')
            ->where('escrow_release_due_at', '<=', now())
            ->orderBy('escrow_release_due_at')
            ->limit(200) // batch-friendly on shared hosting
            ->each(fn (Order $order) => $escrow->release($order, auto: true));

        return self::SUCCESS;
    }
}
