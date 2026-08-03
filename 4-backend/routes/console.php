<?php

use Illuminate\Support\Facades\Schedule;

// Money — never late
Schedule::command('escrow:release-due')->everyFiveMinutes();
Schedule::command('queue:work --stop-when-empty --max-time=50')->everyMinute()->withoutOverlapping();

// Delivery ops
Schedule::call(fn () => app(\App\Services\Delivery\DispatchService::class)->escalateStale())->everyFiveMinutes();

// Marketing & data
Schedule::command('marketing:rebuild-recommendations')->dailyAt('02:30');
Schedule::command('marketing:confirm-reminders')->hourly();
Schedule::command('marketing:send-digests')->weeklyOn(4, '09:00'); // Thursday mornings
Schedule::command('finance:reconcile')->dailyAt('06:00');
Schedule::command('finance:update-fx')->dailyAt('05:30');
Schedule::command('vendors:prune-abandoned')->dailyAt('03:00');
Schedule::command('marketing:intro-rate-alerts')->hourly();

Schedule::command('ohemaa:sentinel')->hourly();
