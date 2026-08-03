<?php

if (! function_exists('activity_log')) {
    /** Minimal audit trail; swap for spatie/laravel-activitylog at scale. */
    function activity_log(string $event, array $context = []): void
    {
        \Illuminate\Support\Facades\Log::channel('daily')->info('[AUDIT] ' . $event, $context);
    }
}
