<?php

namespace App\Console\Commands;

use App\Services\Commerce\CurrencyService;
use Illuminate\Console\Command;

class UpdateExchangeRates extends Command
{
    protected $signature = 'finance:update-fx';
    protected $description = 'Refresh GHS exchange rates for USD, GBP, EUR, CNY';

    public function handle(CurrencyService $fx): int
    {
        $fx->refreshRates();
        return self::SUCCESS;
    }
}
