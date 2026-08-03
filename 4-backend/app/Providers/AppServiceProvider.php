<?php

namespace App\Providers;

use App\Services\Commerce\CurrencyService;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Gateway binding — switch providers here (and only here) in a freeze event.
        $this->app->bind(\App\Contracts\PaymentGateway::class, \App\Services\Hubtel\HubtelClient::class);
    }

    public function boot(): void
    {
        /**
         * Site-wide currency rendering. Every price in every Blade view is written as
         * @price($product->price_pesewas) — it renders in whatever currency the visitor
         * picked, session-persisted, so one selection on the homepage follows them
         * through category, product, cart, and checkout pages automatically.
         */
        Blade::directive('price', function (string $expression) {
            return "<?php echo app(\App\Services\Commerce\CurrencyService::class)"
                 . "->display($expression, session('currency', 'GHS')); ?>";
        });

        // Header partial always knows the active currency + the options to render.
        View::composer('partials.header', function ($view) {
            $view->with('activeCurrency', session('currency', 'GHS'))
                 ->with('currencies', ['GHS' => 'GH₵', 'USD' => '$', 'GBP' => '£', 'EUR' => '€', 'CNY' => '¥']);
        });
    }
}
