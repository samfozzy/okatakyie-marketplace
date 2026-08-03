<?php

namespace App\Services\Commerce;

use App\Models\Currency;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Display-layer currency conversion for international buyers.
 * GHS is always the base and the SETTLEMENT currency — Hubtel charges in cedis;
 * converted figures are shown to help buyers price products (with a note at
 * checkout that the card statement reflects their bank's GHS conversion).
 */
class CurrencyService
{
    public const SUPPORTED = ['USD', 'GBP', 'EUR', 'CNY'];

    /** Convert integer pesewas -> formatted foreign amount, e.g. "$ 149.85". */
    public function display(int $pesewas, string $code): string
    {
        if ($code === 'GHS') {
            return 'GH₵ ' . number_format($pesewas / 100, 2);
        }

        $currency = $this->rates()->get($code);
        if (! $currency) {
            return 'GH₵ ' . number_format($pesewas / 100, 2); // graceful fallback
        }

        return $currency->symbol . ' ' . number_format(($pesewas / 100) * (float) $currency->rate_per_ghs, 2);
    }

    public function rates()
    {
        return Cache::remember('fx.rates', now()->addHours(1),
            fn () => Currency::where('is_active', true)->get()->keyBy('code'));
    }

    /** Daily refresh from a free FX API; failures keep yesterday's rates (never zero out). */
    public function refreshRates(): void
    {
        $response = Http::timeout(15)->get('https://open.er-api.com/v6/latest/GHS');

        if (! $response->successful() || $response->json('result') !== 'success') {
            Log::warning('FX rate refresh failed; keeping previous rates', ['body' => $response->body()]);
            return;
        }

        $rates = $response->json('rates', []);

        foreach (self::SUPPORTED as $code) {
            if (isset($rates[$code]) && (float) $rates[$code] > 0) {
                Currency::where('code', $code)->update([
                    'rate_per_ghs'     => $rates[$code],
                    'rates_updated_at' => now(),
                ]);
            }
        }

        Cache::forget('fx.rates');
    }
}
