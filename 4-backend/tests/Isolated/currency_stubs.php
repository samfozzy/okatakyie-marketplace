<?php

namespace {
    function now()
    {
        return new class {
            public function addHours($h) { return $this; }
        };
    }

    $GLOBALS['__currencies'] = [
        'USD' => (object) ['code' => 'USD', 'symbol' => '$', 'rate_per_ghs' => 0.081, 'is_active' => true],
        'GBP' => (object) ['code' => 'GBP', 'symbol' => '£', 'rate_per_ghs' => 0.063, 'is_active' => true],
        'EUR' => (object) ['code' => 'EUR', 'symbol' => '€', 'rate_per_ghs' => 0.074, 'is_active' => true],
        'CNY' => (object) ['code' => 'CNY', 'symbol' => '¥', 'rate_per_ghs' => 0.58,  'is_active' => true],
    ];
}

namespace Illuminate\Support\Facades {
    class Cache
    {
        public static function remember(string $key, $ttl, callable $callback)
        {
            return $callback(); // no real caching needed for a logic test
        }
        public static function forget(string $key) {}
    }
}

namespace App\Models {
    class Currency
    {
        public static function where(string $col, $val)
        {
            return new class {
                public function get()
                {
                    $items = array_values($GLOBALS['__currencies']);
                    return new class($items) {
                        public function __construct(private array $items) {}
                        public function keyBy(string $key)
                        {
                            $out = [];
                            foreach ($this->items as $item) { $out[$item->{$key}] = $item; }
                            return new class($out) {
                                public function __construct(private array $map) {}
                                public function get($k) { return $this->map[$k] ?? null; }
                            };
                        }
                    };
                }
            };
        }
    }
}
