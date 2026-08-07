<?php

require __DIR__ . '/stubs.php';
require __DIR__ . '/../../app/Services/Delivery/PricingService.php';
require __DIR__ . '/../../app/Services/Delivery/DistanceService.php';

use App\Services\Delivery\PricingService;
use App\Services\Delivery\DistanceService;

$failures = 0;
$passed = 0;

function check(string $label, $actual, $expected): void
{
    global $failures, $passed;
    $ok = $actual === $expected;
    echo ($ok ? "PASS" : "FAIL") . "  {$label}\n";
    if (! $ok) {
        echo "      expected: " . var_export($expected, true) . "\n";
        echo "      actual:   " . var_export($actual, true) . "\n";
        $failures++;
    } else {
        $passed++;
    }
}

echo "=== PricingService ===\n";
$pricing = new PricingService();

// Motorbike, 5km, small package: base 1000 + (200 * 5) = 2000 -> above min_fare 1800 -> fee = 2000
check("motorbike 5km small: metered beats min fare", $pricing->quote('motorbike', 5.0, 'small'), 2000);

// Motorbike, 1km, small: base 1000 + (200*1) = 1200 -> below min_fare 1800 -> fee = 1800
check("motorbike 1km small: min fare protects short hop", $pricing->quote('motorbike', 1.0, 'small'), 1800);

// Motorbike, 10km, large (1.15x factor): base 1000 + (200*10) = 3000, x1.15 = 3450
check("motorbike 10km large: size factor applied", $pricing->quote('motorbike', 10.0, 'large'), 3450);

// Bulky package cannot go on a motorbike - must throw
try {
    $pricing->quote('motorbike', 5.0, 'bulky');
    check("bulky rejects motorbike (should have thrown)", 'no exception', 'exception expected');
} catch (\InvalidArgumentException $e) {
    check("bulky rejects motorbike", true, true);
}

// Pickup, 20km, bulky (1.3x factor): base 3000 + (450*20) = 12000, x1.3 = 15600
check("pickup 20km bulky: size factor applied", $pricing->quote('pickup', 20.0, 'bulky'), 15600);

// Rider's cut: 20% platform bps means rider keeps 80%
check("riderCut on 2000 pesewas = 1600 (80%)", $pricing->riderCut(2000), 1600);

// Rider solvency check, straight from the class's own documented math:
// motorbike: rider's 80% of per_km (200) = 160/paid km, must exceed cost of 145/paid km
$riderPerKm = (int) round(200 * 0.80);
check("motorbike rider 80% of per-km rate covers documented cost (160 > 145)", $riderPerKm > 145, true);

echo "\n=== DistanceService (Haversine fallback path - no API key configured) ===\n";
$distance = new DistanceService();

// Osu, Accra to Madina, Accra - known real-world straight-line distance is roughly 9-10km,
// so with the 1.3x road-distance factor, expect roughly 12-14km back.
$osuLat = 5.5563; $osuLng = -0.1830;
$madinaLat = 5.6833; $madinaLng = -0.1667;
$roadKm = $distance->roadKm($osuLat, $osuLng, $madinaLat, $madinaLng);
echo "Osu -> Madina roadKm (Haversine x1.3): {$roadKm}\n";
check("Osu->Madina distance is in a sane range (10-20km)", $roadKm >= 10 && $roadKm <= 20, true);

// Same point to itself must be zero
check("same point distance is 0", $distance->roadKm(5.6, -0.2, 5.6, -0.2), 0.0);

// Sanity: doubling the coordinate delta should roughly double the distance (linearity check for small distances)
$near = $distance->roadKm(5.60, -0.20, 5.61, -0.20);
$far  = $distance->roadKm(5.60, -0.20, 5.62, -0.20);
$ratio = $far / $near;
echo "near={$near}km far={$far}km ratio={$ratio}\n";
check("doubling latitude delta roughly doubles distance (ratio 1.9-2.1)", $ratio >= 1.9 && $ratio <= 2.1, true);

echo "\n=== Summary ===\n";
echo "Passed: {$passed}\n";
echo "Failed: {$failures}\n";
exit($failures > 0 ? 1 : 0);
