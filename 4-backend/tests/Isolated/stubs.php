<?php

// ── Minimal stubs: just enough for the REAL, unmodified service classes to
//    run outside Laravel. Not reimplementations of the business logic -
//    those files are copied verbatim from the actual codebase.

namespace {
    $GLOBALS['__config'] = [
        'marketplace.delivery_platform_bps' => 2000, // 20% platform cut - PricingService's riderCut() doc says rider keeps 80%
        'services.google_maps.key' => null, // force the Haversine fallback path - the one testable without a live API call
    ];

    function config(string $key, $default = null)
    {
        return $GLOBALS['__config'][$key] ?? $default;
    }

    // Seeded delivery_rates, copied exactly from database/seeders/MarketplaceSeeder.php
    $GLOBALS['__delivery_rates'] = [
        'motorbike' => (object) ['base_pesewas' => 1000, 'per_km_pesewas' => 200, 'min_fare_pesewas' => 1800, 'wait_per_min_pesewas' => 30, 'free_wait_minutes' => 5],
        'pickup'    => (object) ['base_pesewas' => 3000, 'per_km_pesewas' => 450, 'min_fare_pesewas' => 6000, 'wait_per_min_pesewas' => 30, 'free_wait_minutes' => 5],
        'truck'     => (object) ['base_pesewas' => 9000, 'per_km_pesewas' => 850, 'min_fare_pesewas' => 15000, 'wait_per_min_pesewas' => 30, 'free_wait_minutes' => 5],
    ];
}

namespace App\Models {
    class DeliveryRate
    {
        public static function where(string $col, $val)
        {
            return new class($val) {
                public function __construct(private $val) {}
                public function firstOrFail()
                {
                    if (! isset($GLOBALS['__delivery_rates'][$this->val])) {
                        throw new \RuntimeException("No seeded rate for vehicle_type={$this->val}");
                    }
                    return $GLOBALS['__delivery_rates'][$this->val];
                }
            };
        }
    }
}
