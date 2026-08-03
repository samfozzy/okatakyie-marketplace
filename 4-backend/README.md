# Okatakyie Backend — Phase 2 Foundation

Laravel 11 foundation implementing the blueprint: full database schema, four-role
auth, Hubtel payments, the double-entry ledger, and the escrow engine with 3-day
auto-release.

## What's inside

| Path | Purpose |
|---|---|
| `database/migrations/` | 30+ tables: users & KYC profiles, catalog, orders/escrow, payments & double-entry ledger, delivery & courier, chat, marketing, CMS, ads |
| `database/seeders/MarketplaceSeeder.php` | Launch delivery rates, 20% commission rule, 14 categories, dormant ad slots, legal-page stubs |
| `app/Services/Hubtel/HubtelClient.php` | Online Checkout, transaction status verification, Send Money payouts |
| `app/Services/Payments/LedgerService.php` | Balanced double-entry postings; wallet balance sync |
| `app/Services/Payments/EscrowService.php` | Hold on payment → release (80/20) on confirm or auto at 72h → freeze on dispute; rider fee split |
| `app/Services/Delivery/PricingService.php` | base + per‑km × road‑km pricing with size factors |
| `app/Console/Commands/ReleaseDueEscrows.php` | The 3-day auto-release, run by the scheduler |
| `app/Http/Controllers/` | Checkout initiation + hardened Hubtel webhook (verify-then-trust, idempotent, amount-checked) |
| `app/Http/Middleware/EnsureRole.php` | `role:admin|vendor|rider` route guard |
| `app/Models/` | 34 Eloquent models with relationships |

## Install into a fresh Laravel app

```bash
composer create-project laravel/laravel okatakyie
cd okatakyie
# copy this bundle's app/, config/, database/, routes/ over the fresh install
cp .env.example .env && php artisan key:generate
# fill in DB + HUBTEL_* credentials in .env
php artisan migrate --seed --seeder=Database\\Seeders\\MarketplaceSeeder
```

Register the middleware alias in `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias(['role' => \App\Http\Middleware\EnsureRole::class]);
})
```

Schedule the escrow release in `routes/console.php`:
```php
Schedule::command('escrow:release-due')->everyFiveMinutes();
Schedule::command('queue:work --stop-when-empty')->everyMinute(); // shared-hosting queue driver
```

## Deploying on BonoHost (cPanel)

1. Upload the project outside `public_html`; point the domain's document root to `/public` (or move `public/*` into `public_html` and adjust `index.php` paths).
2. Create the MySQL database + user in cPanel; set them in `.env`.
3. cPanel → Cron Jobs → every minute:
   `cd /home/USER/okatakyie && php artisan schedule:run >> /dev/null 2>&1`
4. Put Cloudflare (free) in front of the domain: SSL, WAF, caching.
5. In the Hubtel dashboard, register the callback URL: `https://okatakyie.com/webhooks/hubtel`.

## Money rules (do not break)

- All amounts are **integer pesewas**. Never floats. Convert to cedis only at display and at the Hubtel API boundary.
- An order is paid **only** when the webhook re-verifies via the Status API. The browser return page is cosmetic.
- Every movement goes through `LedgerService::post()` — balanced legs or it throws.
- `EscrowService::release()` locks the order row; the buyer button and the cron can race safely.
- Commission applies to the **product subtotal only**; delivery fees split separately with the rider (both 80/20).

## Currency (site-wide)
Visitors pick a currency once (header selector). The choice is session-persisted via
`POST /currency`, and every Blade view renders prices with the `@price($pesewas)`
directive — so the selection follows the customer across home, category, product,
cart, and checkout automatically. Rates refresh daily at 05:30 (`finance:update-fx`).
Settlement remains GHS via Hubtel; show the standard "charged in GHS" note at checkout.

## Languages (site-wide)
Two layers: (1) UI strings via Laravel localization — `lang/{fr,es,de,zh}.json`,
templates use `__('Add to Cart')`; (2) vendor content (names, descriptions) via
`TranslationService` (Google Cloud Translation, cached forever per text+locale).
The visitor picks once (header selector → `POST /language`, or auto-detected from
their browser on first visit); `SetLocale` middleware applies it to every page.
Register the middleware in `bootstrap/app.php`:
```php
$middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
```
Set `GOOGLE_TRANSLATE_KEY` in `.env` (same Google Cloud project as Maps).

## Testing (money code never ships red)
```bash
php artisan test                       # full suite
php artisan test --filter=Escrow       # escrow splits, race idempotency, dispute freeze
```
Run against MySQL (matching production) before every deploy. `PricingSolvencyTest`
doubles as a guardrail: if admin-edited delivery rates drop below rider solvency,
the suite fails.

## Prototype → Blade integration pattern
`StorefrontController@home` + `resources/views/storefront/home.blade.php` are the
reference conversion: keep the prototype's classes, replace hardcoded content with
model loops, render prices via `@price()`, wrap UI strings in `__()`. Extract the
prototypes' shared `<style>` block once into `public/css/okatakyie.css` and every
remaining page converts the same way. Note the honest-empty branches (`@forelse`)
— empty states are designed, not accidental.

## Email directory
Staffed: support@ (help; disputes/vendors/riders/orders/stories alias here at launch),
finance@ (payouts, Hubtel, four-eyes approvals, 06:00 reconciliation alerts),
admin@ (infrastructure ownership; partners/press/legal/privacy alias here at launch).
Send-only: noreply@ = MAIL_FROM for password resets, digests, intro-rate alerts;
orders@ = from-address for order/escrow lifecycle emails. Configure SPF/DKIM/DMARC
before first send (checklist C1b). All addresses live in settings (email_* keys).

## Ohemaa — the AI agent council
One Claude brain (`OhemaaAgent`), seven duties, four personas (customer/vendor/
rider/admin), tools wired to live data, and a constitution at
`resources/agent/ohemaa-system.md`. Hard guardrails IN CODE, not just prompt:
OTPs never leave the database (never even selected), contact masking enforced by
regex redaction both directions, money and dispute rulings are DRAFTS for humans,
role-scoped tool registry, every exchange audit-logged, 30 req/min throttle.
Endpoint: POST /agent/chat {message, history[]}. Hourly `ohemaa:sentinel`
watches dispatch/payout/dispute anomalies and emails admin@ with numbers.
Set ANTHROPIC_API_KEY in .env.

## Security layer
- Webhook: `hubtel.verify` middleware — IP allowlist + HMAC-SHA256 signature (timing-safe), THEN controller re-verifies via status API (defence in depth).
- Headers: `SecurityHeaders` on every response (CSP, HSTS, X-Frame-Options DENY, nosniff, Referrer-Policy).
- Staff 2FA: `EnsureTwoFactor` blocks admin/finance routes until TOTP enrolled + session-verified (`pragmarx/google2fa`). Recovery codes encrypted.
- KYC: `DocumentVault` — private disk, UUID filenames, 2-min signed URLs, encryption-at-rest via filesystem/bucket.
- Tests: `AuthorizationIdorTest` proves no cross-user access to orders, disputes, tracking, earnings, or admin routes.
- Disclosure: `/.well-known/security.txt` + `/security-policy` with safe harbor. Contact security@okatakyie.com.
- Trusted proxies configured for Cloudflare so client IPs are accurate behind the WAF.
