# Okatakyie — BonoHost Go-Live Runbook

Written directly against the current codebase (commit `135d0e0` on
`samfozzy/okatakyie-marketplace`), not generic Laravel deployment advice.
Follow in order — later steps assume earlier ones are done.

I can't execute any of this myself (my sandbox can't reach BonoHost's
servers), but I can walk through it with you interactively: run a step,
paste me the output or any error, and I'll tell you exactly what to do
next.

---

## 0. Before you start — gather these

You cannot go live without real values for the *required* group below.
The rest can go in later without blocking launch.

**Required to go live:**
- BonoHost cPanel login
- A MySQL database name/user/password (you'll create these in cPanel, see Step 2)
- Hubtel merchant dashboard: Client ID, Client Secret, Merchant Account number
- A domain pointed at BonoHost (or BonoHost's temporary URL, if testing first)

**Needed for full functionality, can follow within the first week:**
- SMTP credentials (Brevo or Resend — for order confirmation emails)
- Google Maps Platform key (delivery address autocomplete/geocoding)
- Pusher Channels app (real-time chat)
- Anthropic API key (Ohemaa agent)

**Needed only when you actually turn those features on — not launch blockers:**
- Facebook/Instagram/X/LinkedIn/TikTok/WhatsApp tokens (Social Studio)
- Unsplash/Pexels keys (stock images for auto-generated posts)
- Meta Ads / Google Ads tokens (Growth engine ad campaigns)

---

## 1. Upload the code — vendor/ is already built, no Composer needed here

This package is self-contained — it now includes `artisan`,
`public/index.php`, `public/.htaccess`, and the full `storage/` and
`bootstrap/cache/` directory structure. You do **not** need to run
`composer create-project` first or merge folders into a separate fresh
install; that was an earlier packaging gap, now fixed.

**Confirmed directly: BonoHost has the PHAR extension disabled, so
Composer cannot run on the server at all** — not a version issue, a hard
limitation regardless of PHP version. `vendor/` is built on a machine with
real internet access and committed to the repo instead (see
`8-VENDOR-DEPENDENCIES-WORKFLOW.md` for the full build-and-commit steps).
That means this step is simpler than it would otherwise be:

Via cPanel → Terminal (or SSH if BonoHost gives you shell access):

```bash
cd ~
git clone https://github.com/samfozzy/okatakyie-marketplace.git okatakyie
cd okatakyie/4-backend
```

That's it for this step — `vendor/` arrives already populated with the
clone, since it's tracked in the repo. No `composer install` command runs
on BonoHost at any point in this deployment.

If `composer.json` ever changes after this initial deploy (a new package
added), don't try to run Composer here to pick it up — rebuild `vendor/`
on your own machine per `8-VENDOR-DEPENDENCIES-WORKFLOW.md`, push, then
`git pull` here to bring the updated `vendor/` down.

**Document root:** point the domain to `~/okatakyie/4-backend/public`, not
`~/okatakyie/4-backend` itself. In cPanel → Domains, this is usually a document
root field; if BonoHost doesn't let you set a custom document root
outside `public_html`, move the *contents* of `public/` into
`public_html/` and adjust the two path lines at the top of
`public_html/index.php` to point at `../okatakyie/4-backend/vendor/autoload.php`
and `../okatakyie/4-backend/bootstrap/app.php`.

---

## 2. Database

cPanel → MySQL Database Wizard:
1. Create a database (e.g. `okatakyie`)
2. Create a user with a strong, generated password
3. Add that user to the database with **All Privileges**

Note the full names cPanel generates — it usually prefixes both with
your cPanel username, e.g. `bonouser_okatakyie` and `bonouser_dbuser`.

---

## 3. Environment file

```bash
cd ~/okatakyie/4-backend
cp .env.example .env
php artisan key:generate
```

Then edit `.env` directly (cPanel File Manager's code editor, or `nano
.env` in Terminal). Here's what every block is for and what's actually
required before you flip the site live:

```
APP_NAME="Okatakyie"
APP_ENV=production
APP_DEBUG=false                    # MUST be false in production - true leaks stack traces
APP_URL=https://okatakyie.com      # your real domain

DB_DATABASE=bonouser_okatakyie     # from Step 2
DB_USERNAME=bonouser_dbuser
DB_PASSWORD=                       # from Step 2

QUEUE_CONNECTION=database          # correct for shared hosting, don't change
CACHE_STORE=database
SESSION_DRIVER=database

# REQUIRED — from Hubtel's merchant dashboard
HUBTEL_CLIENT_ID=
HUBTEL_CLIENT_SECRET=
HUBTEL_MERCHANT_ACCOUNT=
HUBTEL_WEBHOOK_SECRET=             # you set this value yourself, then register the
                                    # SAME value in Hubtel's dashboard - see Step 8
HUBTEL_WEBHOOK_IPS=                # Hubtel publishes their webhook source IPs;
                                    # get the current list from their docs before launch

# Needed for email, maps, chat, and the AI agent - can follow within the first week
MAIL_HOST=
MAIL_USERNAME=
MAIL_PASSWORD=
GOOGLE_MAPS_KEY=
GOOGLE_TRANSLATE_KEY=
PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
ANTHROPIC_API_KEY=

# Everything below (FB_*, IG_*, X_*, LINKEDIN_*, TIKTOK_*, WA_*, NEWS_FEEDS,
# UNSPLASH_*, PEXELS_*, META_AD_*, GOOGLE_ADS_*) is Social Studio and Growth
# engine config - leave blank at launch. Each requires its own separate
# business verification with that platform; add them as each is approved.
```

**Do not skip `HUBTEL_WEBHOOK_SECRET` and `HUBTEL_WEBHOOK_IPS`.** Without
them, `routes/web.php`'s webhook endpoint has no way to verify a
callback actually came from Hubtel and not from anyone who finds the
URL.

---

## 4. Verify the role middleware is registered

This is already done in `bootstrap/app.php` (an earlier version of this
package required adding it by hand — that's no longer the case, but
worth a 10-second check since a missing middleware alias breaks every
admin route silently rather than with an obvious error):

```bash
grep "'role'" bootstrap/app.php
```

You should see `'role' => \App\Http\Middleware\EnsureRole::class,` in
the output. If it's missing, add it inside the `->withMiddleware()`
block's `alias([...])` array.

---

## 5. Migrate and seed

```bash
php artisan migrate --seed --seeder=Database\\Seeders\\MarketplaceSeeder
php artisan storage:link
```

`storage:link` matters specifically here — vendor KYC documents and
product photos are served through it; without it, uploaded images will
404.

Set permissions if BonoHost's default upload doesn't preserve them:

```bash
chmod -R 755 storage bootstrap/cache
```

---

## 6. Cron — the only background process this app needs

cPanel → Cron Jobs → Add New Cron Job, **every minute**:

```
* * * * * cd /home/YOURCPANELUSER/okatakyie/4-backend && php artisan schedule:run >> /dev/null 2>&1
```

Replace `YOURCPANELUSER` with your actual cPanel username (check the
path cPanel shows you when creating the database in Step 2 if unsure).

This single cron line covers everything — escrow auto-release, the
queue worker (`queue:work --stop-when-empty` runs *from* the schedule,
not as a separate persistent process, which is exactly right for shared
hosting without a dedicated worker slot), delivery escalation, daily
finance reconciliation and FX updates, vendor cleanup, and — once you
add the relevant API keys — the Social Studio and Journal automation.
You do not need to add anything else to cron; `routes/console.php`
already defines the full schedule.

---

## 7. SSL and domain

Put the domain behind Cloudflare (free tier is enough): SSL, a basic
WAF, and caching for static assets. BonoHost's own free SSL (usually
AutoSSL via cPanel → SSL/TLS Status) works too if you'd rather not add
Cloudflare — either way, **the site must be HTTPS-only before you take
real payments.**

---

## 8. Hubtel webhook

In Hubtel's merchant dashboard, register:
```
https://okatakyie.com/webhooks/hubtel
```
using the exact `HUBTEL_WEBHOOK_SECRET` value you set in Step 3.

---

## 9. First login and 2FA

Log in with the seeded admin account (check `MarketplaceSeeder` for the
default credentials, or set your own directly in the database before
first login). The `EnsureTwoFactor` middleware automatically redirects
any `admin` or `finance` role to a mandatory 2FA setup screen on first
protected-route access — there's no separate manual step, just follow
the prompt.

---

## 10. Before you tell anyone the site is live — smoke test

- [ ] Place a real, small test order through Hubtel and confirm the
      webhook actually updates the order (check `HUBTEL_WEBHOOK_IPS`
      and `HUBTEL_WEBHOOK_SECRET` are both correct if it doesn't)
- [ ] Confirm `php artisan schedule:run` is actually firing — check
      `storage/logs/laravel.log` a few minutes after setup for any
      scheduled-command errors
- [ ] Upload a test product image and confirm it displays (tests
      `storage:link`)
- [ ] Log in as a vendor and a rider test account, not just admin
- [ ] Confirm `APP_DEBUG=false` — visit a deliberately broken URL and
      make sure you see a generic error page, not a stack trace
- [ ] Register a test account and confirm the order confirmation email
      actually arrives (tests `MAIL_*`)

---

## If something breaks

`storage/logs/laravel.log` is the first place to look, always. If you
get stuck on any specific step, tell me exactly what you ran and what
error came back — I can debug from the error text even though I can't
reach the server directly.
