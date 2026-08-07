# Local Development Setup

This is for running the platform on your own machine to actually test it —
faster than deploying to BonoHost first, and the right place to catch
problems before they show up in production. `5-BONOHOST-GO-LIVE-RUNBOOK.md`
is for the real deployment; this is for testing on `localhost` right now.

## Prerequisites

- **PHP 8.2 or newer**, with the extensions Laravel needs: `mbstring`, `xml`,
  `curl`, `zip`, `pdo_sqlite` (or `pdo_mysql` if you'd rather use MySQL locally
  — see the database note below). Check what you have:
  ```bash
  php -v
  php -m | grep -E "mbstring|curl|zip|pdo_sqlite|pdo_mysql"
  ```
- **Composer** — [getcomposer.org](https://getcomposer.org), or on Mac:
  `brew install composer`.

## 1. Get the code and install dependencies

```bash
git clone https://github.com/samfozzy/okatakyie-marketplace.git
cd okatakyie-marketplace/4-backend
composer install
```

This is the step that genuinely could not be tested in the environment this
platform was built in — it needs to reach Packagist to download Laravel and
every dependency. If this fails, the error message will tell you exactly
which package or PHP extension is missing, which is itself useful
information; fix that first before continuing.

## 2. Environment file

```bash
cp .env.example .env
php artisan key:generate
```

`key:generate` fills in `APP_KEY` automatically — don't skip it, sessions
and encrypted fields (KYC document paths, 2FA secrets) won't work without a
real key.

Then open `.env` and set:

```
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

`APP_DEBUG=true` matters here specifically — it's what turns Laravel's
generic error page into the real stack trace when something breaks, which
is exactly what you want while testing locally. Leave it `false` in
production (BonoHost).

## 3. Database — SQLite is the fastest path

You don't need to install or configure MySQL to test this locally. SQLite
needs no server, no credentials, and no setup beyond a single file:

```bash
touch database/database.sqlite
```

Then in `.env`, replace the `DB_*` block with just:

```
DB_CONNECTION=sqlite
```

(Delete or comment out the `DB_HOST`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD`
lines — they're not needed for SQLite and having them set doesn't hurt, but
`DB_CONNECTION=sqlite` is the only line that matters here.)

If you'd rather test against MySQL specifically (closer to what BonoHost
will actually run), install it locally and set `DB_CONNECTION=mysql` plus
the standard `DB_HOST`/`DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` — same as
Step 5 in the BonoHost runbook, just pointing at `127.0.0.1` instead of a
remote host.

## 4. Migrate, seed, and link storage

```bash
php artisan migrate --seed --seeder=Database\\Seeders\\MarketplaceSeeder
php artisan storage:link
```

If this is the first time these migrations have actually run against a real
database, this step alone is worth watching closely — it's the first real
test of every migration in this project, including the session/cache/queue
tables added in the most recent deployment-readiness pass.

## 5. Start the server

```bash
php artisan serve
```

Visit **http://localhost:8000**. If the homepage loads, styled correctly,
you've just confirmed the single most important fix from the last audit —
that `AppServiceProvider` actually loads and the `@price` directive works,
since the homepage uses it.

## What won't work locally, and why that's expected

A few features depend on real external credentials this environment won't
have yet. None of these are bugs — they're expected gaps until you add real
keys to `.env`:

- **Checkout won't complete a real payment.** Without real `HUBTEL_CLIENT_ID`/
  `HUBTEL_CLIENT_SECRET`, the redirect to Hubtel's hosted checkout will fail
  with an authentication error from Hubtel's side. You can still test
  everything up to that point — cart, address, delivery quote, order
  creation — the failure happens specifically at the external handoff.
- **Delivery distance falls back to a straight-line estimate.** Without
  `GOOGLE_MAPS_KEY`, `DistanceService` uses the documented Haversine
  fallback (×1.3 for road-distance approximation) instead of real road
  distance. Quotes will still appear, just less precisely.
- **Chat won't push live between two open tabs.** Sending a message works
  and appears immediately for the sender; a second tab open to the same
  conversation needs a manual refresh to see it, regardless of Pusher
  credentials — this is a known scope limit from how chat was built, not
  something `PUSHER_*` keys would fix.
- **Emails won't actually send** unless you set real `MAIL_*` credentials.
  Set `MAIL_MAILER=log` in `.env` instead to have emails write to
  `storage/logs/laravel.log` so you can read the content without needing a
  real mail server.

## If something fails

`storage/logs/laravel.log` is the first place to look — with
`APP_DEBUG=true` you'll also see the full trace directly in the browser.

Once this boots cleanly and you've clicked through a few pages, move to
**`6-SMOKE-TEST-CHECKLIST.md`** for the full ordered walkthrough — register,
become a vendor, list a product, buy it, deliver it, chat about it.
