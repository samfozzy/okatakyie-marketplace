<?php

namespace App\Console\Commands;

use App\Services\Marketing\RecommendationService;
use Illuminate\Console\Command;

class RebuildRecommendations extends Command
{
    protected $signature = 'marketing:rebuild-recommendations';
    protected $description = 'Nightly materialization of co-purchase and similar-product pairs';

    public function handle(RecommendationService $recs): int
    {
        $recs->rebuild();
        return self::SUCCESS;
    }
}
