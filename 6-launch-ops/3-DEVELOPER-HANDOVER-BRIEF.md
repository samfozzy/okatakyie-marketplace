# OKATAKYIE — DEVELOPER HANDOVER BRIEF
### For StackVerdict (+233 249 165757)
*Everything needed to deploy and maintain Okatakyie.com without re-reading the design history. Read this top to bottom once, then keep it beside the deployment guide.*

---

## 1. WHAT THIS IS
Okatakyie is an escrow-protected, multi-vendor Ghanaian luxury marketplace with an integrated delivery network (own riders + international couriers) and an AI agent (Ohemaa). Buyers pay into escrow; vendors are paid only after the buyer confirms receipt or 72 hours pass. The whole business model depends on that trust loop working flawlessly.

## 2. STACK
- **Backend:** Laravel 11, PHP 8.2+, MySQL. Located in `4-backend/`.
- **Payments:** Hubtel (MoMo: MTN/Telecel/AT, cards, GhQR). Abstracted behind a `PaymentGateway` contract — swappable to Flutterwave/Paystack via one binding in `AppServiceProvider`.
- **Frontend:** the 15 pages in `2-design-pages/` are the approved design reference. Convert them to Blade views — `StorefrontController@home` + `resources/views/storefront/home.blade.php` is the reference pattern (keep the classes, loop real data, use `@price()` and `__()`).
- **AI agent:** Ohemaa — Claude via the Anthropic API. `OhemaaAgent.php`. Needs `ANTHROPIC_API_KEY`.
- **Realtime:** rider GPS tracking broadcasts via Pusher (`RiderLocationUpdated` event) with a polling fallback endpoint.
- **Hosting:** deploy to a VPS (see `okatakyie-bonohost-deployment-guide.md`). Do NOT run production on pure shared hosting.

## 3. FIRST-DAY SETUP (in order)
1. `composer install` in `4-backend/`.
2. Copy `.env.example` → `.env`. Fill: DB credentials, `APP_KEY` (`php artisan key:generate`), Hubtel keys + `HUBTEL_WEBHOOK_SECRET` + `HUBTEL_WEBHOOK_IPS`, `ANTHROPIC_API_KEY`, mail SMTP, Pusher keys, `GOOGLE_TRANSLATE_KEY`.
3. `php artisan migrate --seed` (seeds settings, currencies, delivery rates, corridors, CMS pages).
4. Point docroot at `/public`. Put `.env` outside web root, `chmod 600`.
5. Permanent cron: `* * * * * php artisan schedule:run` (drives escrow release, dispatch, digests, FX, sentinel).
6. `php artisan test` — everything green before going near production.

## 4. THE PARTS THAT MOVE MONEY (touch with extreme care)
- **`EscrowService`** — hold/release/freeze with row-locking. Release does the 80/20 split (product subtotal only) at the current commission rate. Idempotent — double-release is a no-op.
- **`LedgerService`** — double-entry. Refuses to post an unbalanced transaction (throws, writes nothing). Wallet balances are derived from the ledger, never set directly.
- **`PayoutService`** — debit-first (prevents double-spend), reverses the hold if Hubtel fails, queues payouts ≥ GH₵5,000 for four-eyes approval.
- **Commission logic:** 10% until 500 released orders platform-wide, then 20%. Automatic, cached, never retroactive. Founding vendors (first 50, by KYC/approved status) register free.
- **RULE:** never bypass the ledger, never set a wallet balance manually, never let escrow release without the row lock. The tests enforce these — keep them green.

## 5. THE OTP / DELIVERY FLOW (don't break this)
- Order number and the 4-digit handover OTP are **platform-generated**. The OTP is SMSed to the receiver and is **never selected from the DB into any response** — Ohemaa can't see it, no endpoint returns it.
- Rider enters the buyer's OTP on handover → `hash_equals` check → sets `delivered_at` → starts the 72h escrow window → pays the rider's 80% instantly.
- Live tracking: rider pings broadcast to `delivery.{id}` private channel (customer + vendor watch). Offline riders are invisible to dispatch.

## 6. SECURITY (already built — keep it on)
- `hubtel.verify` middleware: IP allowlist + HMAC signature (timing-safe) on the webhook, THEN controller re-verifies via Hubtel status API.
- `SecurityHeaders` on every response (CSP, HSTS, X-Frame-Options DENY).
- `EnsureTwoFactor`: mandatory TOTP 2FA for admin/finance roles (`pragmarx/google2fa`).
- `DocumentVault`: KYC files on the private disk, UUID names, 2-minute signed URLs, encryption-at-rest.
- `AuthorizationIdorTest` proves no cross-user data access — run it after any route change.
- `security.txt` at `/.well-known/`. Monitor security@okatakyie.com.

## 7. SCHEDULED JOBS (all in `routes/console.php`)
escrow release (5 min) · queue worker (1 min) · dispatch escalation · recommendation rebuild (02:30) · confirm reminders (hourly) · digests (Thu 09:00) · reconcile (06:00) · FX update (05:30) · prune abandoned vendors (03:00) · intro-rate alerts (hourly) · Ohemaa sentinel (hourly).

## 8. OHEMAA (the AI agent)
- One brain, four personas (customer/vendor/rider/admin), tools scoped by role in code.
- Constitution: `resources/agent/ohemaa-system.md`. Hard guardrails: never reveals OTPs, never moves money (drafts recommendations only), never invents data, escalates to support@.
- Endpoint: `POST /agent/chat {message, history[]}`, throttled 30/min, audit-logged.
- The live console (`okatakyie-ohemaa-live.html`) shows the intended UX; production wires the same loop to real DB tools.

## 9. FEATURES ALREADY BUILT (don't rebuild)
Currency converter (display-only, GHS settlement, daily FX) · 5-language translator (lang files + machine translation for vendor content, `SetLocale` middleware) · WhatsApp (two lines: +233 24 916 5757 / +233 50 849 4941) · Maker Stories · honest-empty states · buyer-fraud dispute protection · recommendation engine + email digests · ad slots for future advertisers.

## 10. DESIGN SYSTEM
- Navy dark theme (`--void #060D1F`, `--nebula #0E1B3A`) + gold (sampled from the lion crest: `#D2A442` core). Kente spectrum accent (magenta→orange→green→blue). Light theme for the selling floor (category/product/cart).
- Fonts: Cinzel (wordmark), Unbounded (display), Manrope (body), Space Grotesk (numerals).
- Ohemaa wordmark: `.ohemaa-mark` class (Cinzel + gold-plate). Logo at `public/images/ohemaa-logo.png`.
- Extract the shared prototype `<style>` into `public/css/okatakyie.css` once; every page then converts the same way.

## 11. KNOWN TODOs / WATCH-ITS
- International courier rates are conservative ESTIMATES — true against live DHL/FedEx before enabling international checkout.
- The logo tagline art reads "OKATAKYIE" (standard O). This is final, not a placeholder: research showed foreign customers don't recognize the Ɔ character, so all brand marks and body text use standard O throughout - do not reintroduce the Ɔ anywhere in Okatakyie or Ohemaa branding.
- `[REGISTERED BUSINESS NAME]` placeholders in legal docs need the real entity.
- Move to Redis for cache/queue at scale (currently DB/file is fine for launch).

## 12. WHERE THINGS ARE
```
1-blueprint/        — the 17-section technical spec
2-design-pages/     — 15 approved HTML prototypes (design reference)
3-brand-assets/     — logos (lion crest + Ohemaa)
4-backend/          — the Laravel application
5-legal-and-launch/ — agreements, policies, checklist, regulatory & pricing docs
launch/             — this brief, the runbook, the recruitment kit
```

Questions on intent or history: this brief + the blueprint answer most. For the deploy mechanics, follow the BonoHost guide step by step. Build the money paths exactly as specified — the tests are the contract.
