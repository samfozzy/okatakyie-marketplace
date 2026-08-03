# OKATAKYIE — LAUNCH DAY RUNBOOK
### From empty server to first live order, in order
*Owner: ______  ·  Target launch date: ______  ·  Print this. Tick every box. Do not skip ahead.*

This is the single ordered path. Items marked **🔴 BLOCKING** stop the launch until cleared — no exceptions. Everything references the detailed docs in `5-legal-and-launch/`.

---

## PHASE 0 — Legal & regulatory clearance (weeks before launch)
*Nothing else matters if this isn't done. Start here.*
- [ ] 🔴 **Register the business** and confirm the legal entity name (fill the `[REGISTERED BUSINESS NAME]` placeholders in the Privacy Policy and Vendor Agreement).
- [ ] 🔴 **Regulatory opinion in hand** — give `7-regulatory-briefing.md` to a fintech-literate Ghanaian lawyer. Get their written view on Act 987 (escrow float, wallet balances). Decide the `AUTO_PAYOUT_ON_RELEASE` setting based on their answer.
- [ ] Have counsel review the Customer Terms, Vendor Agreement, Rider Agreement, and Privacy Policy. Publish the final versions.
- [ ] Confirm the escrow float arrangement counsel recommends (agent-of-merchant, Hubtel escrow product, or own licence).

## PHASE 1 — Accounts & credentials (the keys to the kingdom)
- [ ] 🔴 Create **admin@okatakyie.com** FIRST. Register everything below under it — never a personal Gmail.
- [ ] Create **support@** and **finance@** mailboxes; set all other addresses as forwarding aliases (see email directory).
- [ ] 🔴 Set **SPF, DKIM, DMARC** DNS records. Verify with a mail-tester before sending a single email.
- [ ] 🔴 **Hubtel merchant account** approved and live. Record the API keys, and set the webhook secret + IP allowlist.
- [ ] Domain (okatakyie.com) pointed, SSL ready, Cloudflare account created.
- [ ] Open **sandbox accounts at Flutterwave and Paystack** now (gateway contingency — you may never use them, but you want them ready).

## PHASE 2 — Server & deployment
- [ ] 🔴 Provision a **VPS you control** (not pure shared hosting — you cannot secure a server you don't own). Follow `okatakyie-bonohost-deployment-guide.md` Track B.
- [ ] Deploy the Laravel backend; run migrations and the seeder.
- [ ] 🔴 Put the `.env` **outside the web root**, `chmod 600`, and confirm it is in `.gitignore` and never committed.
- [ ] Set the permanent cron: `* * * * * php artisan schedule:run`.
- [ ] Cloudflare **Full-strict SSL + WAF + rate limiting** on. Add the webhook-path exception (signature-protected, not challenged).
- [ ] Force HTTPS + HSTS. Confirm `SecurityHeaders` appear via an online header scanner.

## PHASE 3 — Security gate (red-team mandated)
- [ ] 🔴 **Mandatory 2FA enrolled** on every admin & finance account. Verify no staff bypass.
- [ ] 🔴 **Professional penetration test** commissioned; all high/critical findings fixed.
- [ ] 🔴 **KYC encryption verified**: try to reach a document by a guessed/direct path — confirm it fails. Confirm signed URLs expire in ~2 minutes.
- [ ] Forge a fake Hubtel webhook — confirm it is rejected (403).
- [ ] Run `php artisan test` on MySQL — **all suites green** (Ledger, Escrow, Payout, Pricing, IDOR, Founding). Money code never ships red.
- [ ] `security.txt` live at `/.well-known/security.txt`; security@ monitored.

## PHASE 4 — Money tests with REAL cash (tiny amounts)
- [ ] 🔴 One **GH₵1 real payment** each via **MTN MoMo, Telecel Cash, AT Money** through Hubtel. All three must succeed.
- [ ] 🔴 One **GH₵1 real payout** each to MTN, Telecel, AT. Confirm arrival.
- [ ] Foreign-card test: run real UK, US, and China Visa/Mastercard through checkout. Record decline rates. If poor, evaluate a cross-border processor before promising the diaspora.
- [ ] Full **escrow dry-run**: place a real order → mark delivered → confirm receipt → verify the 80/20 split lands correctly in the ledger and the vendor is paid.
- [ ] Run the **72-hour auto-release** on a test order (temporarily shorten the timer) and confirm it fires and pays out.
- [ ] Open a **test dispute** → confirm money freezes, evidence attaches, and admin can resolve both ways.

## PHASE 5 — Content & merchandising (no empty shelves)
- [ ] 🔴 **International courier rates trued** against live MyDHL+/FedEx quotes (2kg & 5kg to UK, US, China). Verify volumetric billing with the basket test. Until done, international prices show as estimates.
- [ ] Recruit and fully onboard the **first founding vendors** (see Recruitment Kit). Target: enough live products that no category launches below ~15 items.
- [ ] Every product meets the **§2A Photography Standard** (1200px+, clean background). Offer founding vendors the free shoot.
- [ ] Publish 3–5 **Maker Stories** (phone-shot vertical video is fine). Assign the owner + weekly cadence.
- [ ] Replace every remaining placeholder (business name, any leftover `[ ]` fields). Confirm both WhatsApp lines answer.

## PHASE 6 — Rider network (Accra only)
- [ ] Recruit and approve Accra riders (licence + Ghana Card / certified passport verified).
- [ ] Field-test rider economics with 5 real riders on real routes. Confirm the pay feels fair.
- [ ] 🔴 **Do NOT enable Kumasi or any second city** until Accra holds 90%+ of jobs accepted within 5 minutes for 2 straight weeks.

## PHASE 7 — Go-live
- [ ] Soft launch: invite a small group (friends, the founding vendors' own networks). Watch the north-star metric — **weekly escrow-released orders**.
- [ ] Ohemaa live: set `ANTHROPIC_API_KEY`; confirm she answers and refuses OTP/money requests.
- [ ] Monitor the Ohemaa Sentinel alerts (dispatch, payouts, disputes) daily.
- [ ] Announce publicly only after the soft launch completes a full clean escrow loop end-to-end.

---
### The one number that matters
Everything above serves **weekly escrow-released orders** — paid → delivered → confirmed → vendor paid. When that number grows week over week, the machine works. Watch it above all vanity metrics.

### If something breaks on launch day
- Payment issues → check Hubtel status first, then the webhook logs. Gateway down for hours → the runbook's Flutterwave/Paystack swap (one binding change).
- Site down → Cloudflare "Under Attack" mode buys time; check the VPS and the `.env`.
- A security report arrives → acknowledge at security@ within 3 days; don't panic, triage by severity.
