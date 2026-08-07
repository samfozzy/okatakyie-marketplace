<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Standard Laravel entry point for `php artisan db:seed` / `migrate --seed`
 * with no explicit --seeder flag. Was missing entirely - the runbook worked
 * around it with an explicit --seeder=MarketplaceSeeder flag, but that only
 * helps if that exact command is used every time; the standard, muscle-memory
 * command would have failed with "Class DatabaseSeeder does not exist."
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MarketplaceSeeder::class);
    }
}
