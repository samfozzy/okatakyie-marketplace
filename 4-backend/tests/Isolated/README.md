# Isolated logic tests

These are standalone PHP scripts, not PHPUnit — they run the *real*
`PricingService`, `DistanceService`, and `CurrencyService` files directly
(via `require`, pointing at the actual `app/Services/...` files, not a copy)
with minimal hand-written stubs for the few Laravel pieces they touch
(`config()`, `Cache`, `now()`, and the `DeliveryRate`/`Currency` models).

They exist because these three services are the "if this number is wrong,
real money is wrong" code in the platform, and they were built and verified
without ever being able to run `composer install` (the environment that
built this had no access to Packagist). Running these confirms the actual
math is correct, independent of whether the full Laravel app can boot.

## Running

```bash
cd 4-backend
php tests/Isolated/run_tests.php          # PricingService + DistanceService
php tests/Isolated/run_currency_tests.php # CurrencyService
```

Both need only plain PHP — no `vendor/`, no database, no `.env`.

## Re-run these if you ever change

- `app/Services/Delivery/PricingService.php` — vehicle rates, size factors,
  minimum fares
- `app/Services/Delivery/DistanceService.php` — the Haversine fallback
  factor, or the Google Distance Matrix integration
- `app/Services/Commerce/CurrencyService.php` — the conversion/display logic
- The seeded values in `database/seeders/MarketplaceSeeder.php` — the stub
  files (`stubs.php`, `currency_stubs.php`) hard-code those seeded numbers,
  so they'll need updating to match if the seeder changes

## What these do *not* cover

Routing, middleware, the database layer, sessions, or any AJAX flow — see
`6-launch-ops/6-SMOKE-TEST-CHECKLIST.md` for those, which needs an actual
running server.
