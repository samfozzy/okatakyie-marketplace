<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/** Applies the visitor's saved language to every request. Register in the web middleware group. */
class SetLocale
{
    public const SUPPORTED = ['en', 'fr', 'es', 'de', 'zh'];

    public function handle(Request $request, Closure $next)
    {
        $locale = session('locale');

        // First visit: honor the browser's Accept-Language header when we support it.
        if (! $locale) {
            $locale = $request->getPreferredLanguage(self::SUPPORTED) ?? 'en';
        }

        App::setLocale(in_array($locale, self::SUPPORTED, true) ? $locale : 'en');

        return $next($request);
    }
}
