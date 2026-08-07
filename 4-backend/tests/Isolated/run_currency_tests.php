<?php

require __DIR__ . '/currency_stubs.php';
require __DIR__ . '/../../app/Services/Commerce/CurrencyService.php';

use App\Services\Commerce\CurrencyService;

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

echo "=== CurrencyService ===\n";
$currency = new CurrencyService();

// GHS is always the base - no conversion needed, format is "GH₵ X.XX"
check("GHS 185000 pesewas -> GH₵ 1,850.00", $currency->display(185000, 'GHS'), 'GH₵ 1,850.00');

// USD: 185000 pesewas = GH₵1850.00, x 0.081 rate = $149.85
check("USD conversion: 185000 pesewas at 0.081 rate", $currency->display(185000, 'USD'), '$ 149.85');

// GBP: GH₵1850.00 x 0.063 = £116.55
check("GBP conversion: 185000 pesewas at 0.063 rate", $currency->display(185000, 'GBP'), '£ 116.55');

// CNY: GH₵1850.00 x 0.58 = ¥1073.00
check("CNY conversion: 185000 pesewas at 0.58 rate", $currency->display(185000, 'CNY'), '¥ 1,073.00');

// Unsupported/unknown currency code should gracefully fall back to GHS display, not crash
check("Unknown currency code falls back to GHS gracefully", $currency->display(185000, 'XYZ'), 'GH₵ 1,850.00');

// Zero amount edge case
check("Zero pesewas GHS", $currency->display(0, 'GHS'), 'GH₵ 0.00');

echo "\n=== Summary ===\n";
echo "Passed: {$passed}\n";
echo "Failed: {$failures}\n";
exit($failures > 0 ? 1 : 0);
