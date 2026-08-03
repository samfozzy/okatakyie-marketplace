# Ɔkatakyie.com — Go-Live Checklist

## A. Accounts & credentials (start now — these have waiting periods)
- [ ] Hubtel merchant account approved; Client ID, Secret, Merchant Account number in `.env`; callback URL `https://okatakyie.com/webhooks/hubtel` registered in the Hubtel dashboard
- [ ] Data Protection Commission (Ghana) registration filed
- [ ] Google Cloud project with billing: Maps JavaScript, Places, Geocoding, Distance Matrix keys (restrict by domain)
- [ ] Pusher Channels app (EU cluster); Brevo/Resend SMTP with SPF, DKIM, DMARC records on the domain
- [ ] Cloudflare account; okatakyie.com nameservers moved; SSL Full (strict); WAF + Bot Fight on

## B. BonoHost deployment
- [ ] PHP 8.3 selected in cPanel; MySQL database + user created
- [ ] App uploaded outside `public_html`; docroot pointed at `/public`
- [ ] `.env` production values; `APP_DEBUG=false`; `php artisan key:generate`, `migrate --seed`, `storage:link`, `config:cache`, `route:cache`
- [ ] Cron: `* * * * * cd ~/okatakyie && php artisan schedule:run` (drives escrow auto-release, queues, digests, 06:00 reconciliation)
- [ ] Staging subdomain password-protected; production deploys only from tested staging

## C. Money — test with real pesewas before launch
- [ ] End-to-end GH₵1 order: pay (MoMo) → webhook verifies → escrow held → rider OTP delivery → confirm receipt → 80/20 split visible in ledger → vendor withdrawal arrives on MoMo
- [ ] Second GH₵1 order left unconfirmed → verify auto-release fires at exactly 72h
- [ ] Dispute flow: freeze → admin refund → money returns
- [ ] Vendor registration GH₵300 payment → status flips to pending_kyc
- [ ] `finance:reconcile` runs clean; mismatch alerting tested

## C1b. Email infrastructure (before ANY transactional email is sent)
- [ ] Create the 3 staffed mailboxes: **support@** (help), **finance@** (payouts/Hubtel/four-eyes), **admin@** (infrastructure ownership — register cPanel, Cloudflare, Hubtel, registrar with this, never a personal Gmail)
- [ ] Create forwarding aliases: disputes@→support, vendors@→support, riders@→support, orders@→support, stories@→support, partners@→admin, press@→admin, legal@→admin, privacy@→admin, noreply@ (send-only)
- [ ] Set **SPF, DKIM and DMARC** DNS records for okatakyie.com and verify with a mail tester BEFORE launch — without them, order confirmations land in spam (a silent conversion killer)
- [ ] Point Laravel at the relay: MAIL_FROM_ADDRESS=noreply@okatakyie.com via SMTP (not PHP mail()); send test order-confirmation, password-reset, and Thursday-digest emails to Gmail/Outlook/Yahoo accounts and confirm inbox placement
- [ ] Split aliases into real mailboxes as volume grows (disputes@ first — it needs its own paper trail)

## C1c. Security hardening (red-team mandated)
- [ ] **Mandatory 2FA** enrolled on EVERY admin & finance account before go-live (middleware enforces; verify no staff bypass)
- [ ] **Webhook secured**: set HUBTEL_WEBHOOK_SECRET + HUBTEL_WEBHOOK_IPS; send a forged callback and confirm it is rejected (403)
- [ ] **KYC encryption verified**: private disk only, encryption-at-rest on, documents reachable ONLY via 2-min signed URLs — try a direct/guessed path and confirm it fails
- [ ] **.env locked**: outside web root, chmod 600, NEVER in git (add to .gitignore); rotate any key ever committed
- [ ] **Professional penetration test** commissioned and all high/critical findings fixed before real money flows
- [ ] **Cloudflare WAF + rate limiting** tuned in front of everything; webhook path excepted from challenge, protected by signature instead
- [ ] `php artisan test --filter=AuthorizationIdor` green — no cross-user access
- [ ] Move off pure shared hosting to a VPS you control before launch
- [ ] security.txt live at /.well-known/security.txt; security@okatakyie.com monitored
- [ ] Force HTTPS + HSTS; confirm SecurityHeaders present on responses (check with an online header scanner)

## C2. Critic-mandated pre-launch items
- [ ] **BLOCKING — Regulatory clearance:** obtain a fintech lawyer's written opinion using `7-regulatory-briefing.md` (Act 987: escrow float, wallet balances, safeguarding). Decide the `AUTO_PAYOUT_ON_RELEASE` setting per that opinion. Do not launch without this in hand.
- [ ] **Money test suite green:** `php artisan test` passes all Ledger/Escrow/Payout/Pricing/Founding suites on the production database engine (MySQL, not just SQLite) — money code never ships red
- [ ] **Gateway contingency runbook:** open sandbox accounts at Flutterwave and Paystack now; document the PaymentGateway swap procedure (one binding in AppServiceProvider); keep an operating reserve outside the Hubtel flow equal to 2 weeks of vendor payouts; know your Hubtel account manager's direct line
- [ ] **Buyer-fraud policy live:** repeat-disputer flags render in the admin escrow desk, and the customer T&Cs abuse clause (below) is in the published version
- [ ] **WhatsApp support lines configured** (+233 24 916 5757 primary, +233 50 849 4941 secondary — wired in the float chooser, footer, and settings): send a test message to BOTH lines and confirm someone answers; set WhatsApp Business profiles (logo, hours, greeting) on each
- [ ] **BLOCKING — International rate truing:** pull live MyDHL+/FedEx quotes (2 kg & 5 kg to UK, US, China) and set courier_rates within ±10% before enabling international checkout; verify volumetric billing (basket test: 45×45×35 cm) matches the carrier's chargeable weight; until then all international prices display as estimates
- [ ] MoMo network matrix test: one real GH₵1 checkout AND one payout each via MTN MoMo, Telecel Cash, and AT Money through Hubtel (all three route through the single Hubtel integration — nothing network-specific to build, but each must be proven live)
- [ ] Foreign-card acceptance test: run real UK, US, and China-issued Visa/Mastercard through Hubtel checkout; if decline rates are poor, evaluate a cross-border processor before promising the diaspora
- [ ] Rider network launches **Accra only** — do not enable Kumasi until Accra dispatch density holds (target: 90%+ jobs accepted within 5 minutes for 2 straight weeks)
- [ ] Rider economics field check: rates are computed rider-solvent at petrol GH₵14/L (moto min GH₵18, GH₵2.00/km; see PricingService cost model) — still validate with 5 real Accra riders, and re-run the solvency math whenever an NPA pricing window moves fuel >10%
- [ ] Photography: offer founding vendors a free product shoot (light backgrounds mandatory — dark-luxury frames punish bedsheet photos); no listing goes live below the photo standard
- [ ] Stories from the Makers: assign one owner, one story per founding vendor, phone-shot vertical video, weekly publishing cadence from launch day
- [ ] Performance budget: first load under 1.5MB on the homepage — verify in Lighthouse on a throttled 4G profile; fonts already subset to 8 weights
- [ ] Vendor Agreement v1.1 (with Introductory Terms clause §1A) is the version loaded into CMS — the v1.0 without it contradicts the platform

## D. Content & legal
- [ ] All five legal documents lawyer-reviewed, loaded into Admin › CMS, acceptance checkboxes live
- [ ] Hero slides (3), category tiles, welcome popup copy + 10% first-order coupon created
- [ ] At least 10 founding vendors onboarded with real product photography before public launch
- [ ] Email templates test-rendered in Gmail, Outlook, Apple Mail

## E. Google readiness
- [ ] Search Console verified; sitemap.xml submitted; GA4 connected
- [ ] Lighthouse on 4G mobile: Performance / SEO / Accessibility / Best Practices all green (LCP < 2.5s)
- [ ] Rich Results Test passes on a product page (Product + AggregateRating)
- [ ] robots.txt allows storefront, disallows /admin, /vendor, /rider, /account

## F. Security final pass
- [ ] 2FA enforced on all admin/finance accounts; strong unique DB and cPanel passwords
- [ ] Rate limits verified on login, checkout, chat, beacon endpoints
- [ ] Daily off-site DB backup job confirmed restoring successfully (test one restore!)
- [ ] `security.txt` published; audit log reviewed after test period

## G. Launch week
- [ ] Migrate/redirect old okatakyie.com URLs (301s) to preserve any existing SEO
- [ ] Soft launch: 48h with founding vendors + friendly buyers, watch logs and reconciliation
- [ ] Public launch + social announcement using the Venus-background logo assets
- [ ] Week-1 daily ritual: check reconciliation output, dispute queue, rider coverage map
