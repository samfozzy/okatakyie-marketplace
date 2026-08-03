<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Machine translation for vendor-written content (product names, descriptions,
 * shop stories) via Google Cloud Translation v2. UI chrome uses Laravel lang
 * files; this covers the dynamic text no dictionary can pre-translate.
 *
 * Cached forever per (text, locale): each product description costs one API
 * call per language EVER, then serves free from cache. English returns as-is;
 * failures return the original text — the site never breaks over translation.
 */
class TranslationService
{
    public function translate(string $text, string $target): string
    {
        if ($target === 'en' || trim($text) === '') {
            return $text;
        }

        $key = 'tr.' . $target . '.' . md5($text);

        return Cache::rememberForever($key, function () use ($text, $target) {
            $apiKey = config('services.google.translate_key');
            if (! $apiKey) {
                return $text;
            }

            $response = Http::timeout(10)->post(
                'https://translation.googleapis.com/language/translate/v2?key=' . $apiKey,
                ['q' => $text, 'target' => $target, 'source' => 'en', 'format' => 'html']
            );

            if (! $response->successful()) {
                Log::warning('Translation failed; serving original', ['status' => $response->status()]);
                return $text;
            }

            return $response->json('data.translations.0.translatedText') ?? $text;
        });
    }
}
