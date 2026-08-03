<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/**
 * Nudges at ~24h and ~60h after delivery, before the 72h auto-release:
 * "Confirm receipt to pay your vendor instantly — or auto-release happens {time}."
 */
class SendConfirmReminders extends Command
{
    protected $signature = 'marketing:confirm-reminders';
    protected $description = 'Remind buyers to confirm receipt before escrow auto-release';

    public function handle(): int
    {
        foreach ([[23, 25], [59, 61]] as [$from, $to]) {
            Order::where('status', 'delivered')
                ->whereBetween('delivered_at', [now()->subHours($to), now()->subHours($from)])
                ->whereDoesntHave('user.emailLogs', fn ($q) => $q
                    ->where('kind', "confirm_reminder_{$from}")
                    ->where('sent_at', '>=', now()->subHours($to)))
                ->with('user')
                ->each(function (Order $order) use ($from) {
                    Mail::to($order->user)->queue(new \App\Mail\ConfirmReceiptReminder($order));
                    $order->user->emailLogs()->create([
                        'kind' => "confirm_reminder_{$from}",
                        'subject' => "Your order {$order->number} — confirm receipt",
                        'sent_at' => now(),
                    ]);
                });
        }

        return self::SUCCESS;
    }
}
