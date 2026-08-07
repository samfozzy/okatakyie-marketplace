# First-Boot Smoke Test Checklist

Run this after getting the app booted somewhere — either locally via
`7-LOCAL-DEV-SETUP.md` (faster, recommended first) or on BonoHost via
`5-BONOHOST-GO-LIVE-RUNBOOK.md` — and before telling anyone the platform is
live.

**Why this exists:** every piece of this platform has been verified statically —
every route traced against the real routes file, every controller's data
checked against its actual schema, every PHP file parses cleanly. What
*hasn't* been verified is a live request-response cycle in a real browser,
because the sandbox this was built in cannot reach Packagist to install
Laravel itself. Sixteen executed unit tests confirmed the pricing, distance,
and currency math is correct in isolation (see note at the bottom) — this
checklist covers everything that only shows up when the whole stack runs
together: routing, sessions, the database, and the AJAX-heavy flows in
particular.

Use two browser sessions (or one normal + one incognito) throughout, since
several steps need a customer and a vendor/rider/admin acting at once.

---

## Phase 0 — Base sanity

- [ ] Visiting `/` loads the homepage with real styling (not raw unstyled HTML —
      this specifically confirms the CSS-loading fix from earlier holds)
- [ ] `/login` and `/register` render styled, not as bare text (same check —
      these were found broken and fixed mid-session)
- [ ] Register a new account. Confirm you land logged in, not on an error page.
- [ ] Log out, then use "Forgot password?" → check the email arrives → click
      the link → confirm the reset form shows (not a blank page) → set a new
      password → log in with it

## Phase 1 — Customer: browse, buy, track

- [ ] Browse the homepage, click into a category, click into a product
- [ ] On the product page: image gallery thumbnails swap the main image;
      quantity +/− buttons work; if variants exist, selecting one changes
      the selected option
- [ ] Click "Add to Cart" → confirm you land on `/cart` with the item showing
      the correct price and quantity
- [ ] On `/cart`, change the quantity and confirm the line total updates
- [ ] Click "Proceed to Delivery & Payment" (log in first if prompted)
- [ ] **On `/account`, add a delivery address first if you don't have one** —
      checkout will not proceed without one
- [ ] On `/checkout`: confirm a live delivery quote appears per vendor in your
      cart (this calls the real distance+pricing services — if it errors or
      shows nothing, check `storage/logs/laravel.log` first)
- [ ] Select a delivery vehicle, click "Place Order & Pay Securely"
- [ ] You should land on Hubtel's hosted checkout page — **use Hubtel's test/
      sandbox credentials here, not a real card**, unless this is genuinely
      going live with real money
- [ ] After completing (or cancelling) payment, confirm you land back on
      `/checkout/return` showing a real order number and status — not a
      generic error
- [ ] Go to `/account` — confirm the order appears in Order History with the
      correct status and total

## Phase 2 — Vendor: sign up, get approved, sell

- [ ] From a fresh account, go to `/sell` — confirm it shows real founding-
      cohort availability (a number, not a placeholder)
- [ ] Submit the shop registration form (shop name, region, GPS coordinates)
- [ ] Upload KYC documents (Ghana Card or passport, per nationality selected)
- [ ] Confirm you land on a "pending review" page that actually reflects your
      real status — not a static "thanks" message
- [ ] **Switch to an admin account** → go to Admin → Vendor Approvals →
      confirm the new vendor appears with their uploaded documents viewable
      → click Approve
- [ ] Switch back to the vendor account → refresh `/sell/pending` → confirm it
      now shows "approved" with a working link to the dashboard
- [ ] On the vendor dashboard: confirm real GH₵0.00 balances show correctly
      for a brand-new vendor (not an error from dividing by zero or similar)
- [ ] Go to Products → add a new product with at least one photo → submit
- [ ] Confirm the product appears in the vendor's product list with status
      "pending review"
- [ ] **As admin or by direct DB update**, approve the product so it becomes
      purchasable, then complete a purchase of it as a customer (Phase 1)
- [ ] Back on the vendor dashboard: confirm the new order appears under
      "Orders Needing Action" with a working "Request Pickup" button

## Phase 3 — Rider: sign up, get approved, deliver

- [ ] From a third account, go to `/ride` → submit the registration form
      (vehicle type, registration number, licence, vehicle photo)
- [ ] Confirm the pending page shows real status
- [ ] As admin, approve the rider (no dedicated rider-approval UI was in
      scope this session — check `4-OPERATIONS-MANUAL.md` or update the
      rider's status directly if no approval screen exists yet)
- [ ] As the rider, go to the dashboard → toggle Online
      - [ ] **Browser will prompt for location permission — allow it.** If
        denied, the job feed and location updates silently won't work; this
        is the single most likely real-device snag
- [ ] Confirm the job feed shows the pending pickup from Phase 2 (or book a
      standalone courier delivery per Phase 4 to generate one)
- [ ] Click Accept → confirm the page moves into the Active Trip view with
      real pickup/dropoff text showing
- [ ] Upload a pickup photo → confirm the trip advances to "in transit"
- [ ] As the customer, find the order's OTP (check the order confirmation
      email/SMS, or the database directly if SMS isn't wired up yet) → give
      it to "the rider" → as the rider, enter the 4-digit code → confirm
      completion, and that the rider's wallet balance increases
- [ ] On the rider dashboard, try withdrawing — confirm both a successful
      withdrawal *and* an over-the-balance attempt (should show a clear error,
      not a blank page or 500)

## Phase 4 — Courier: standalone "send anything"

- [ ] Go to `/delivery` (logged in)
- [ ] Enter pickup and drop-off coordinates (use real Ghana coordinates —
      Google Maps right-click gives you these), pick a package size
- [ ] Click "Get Quote" → confirm real vehicle options with real GH₵ prices
      appear (not blank, not stuck loading)
- [ ] Select a vehicle → confirm "Find a Rider" becomes clickable → submit
- [ ] Confirm a booking confirmation with a real reference number appears

## Phase 5 — Chat

- [ ] From a product page, click "Chat with Vendor"
- [ ] Confirm a conversation opens (not a 404 or blank page)
- [ ] Send a message → confirm it appears immediately without a page reload
- [ ] As the vendor, go to Chat → confirm the conversation and message appear
      → reply
- [ ] As the customer, confirm the vendor's reply is visible (note: this
      needs a manual refresh to see the vendor's reply right now — live push
      via Pusher/Echo wasn't wired this session, only send-and-display for
      the sender's own messages)

## Phase 6 — Admin oversight

- [ ] Dashboard: confirm GMV, revenue, and escrow-held figures are non-error
      real numbers (zero is fine for a fresh install; a crash is not)
- [ ] Chat Oversight: search for the conversation from Phase 5 by order
      number → open it → confirm the transcript displays correctly
- [ ] Growth: if any campaigns exist, confirm draft campaigns can be approved
- [ ] Intelligence: confirm the readiness panel shows real order counts
      against the unlock thresholds, not placeholder text

---

## If something breaks

Check, in order:
1. `storage/logs/laravel.log` — almost every failure shows up here with a
   full stack trace
2. Whether the specific route needed a migration this environment hasn't run
   yet (`php artisan migrate:status`)
3. Whether `GOOGLE_MAPS_KEY` is set — if not, distance calculations fall back
   to a straight-line estimate (documented behavior, not a bug, but worth
   knowing when a delivery quote looks a little off)

## What was already verified without a live server

Sixteen executed tests (not just read — actually run, with real assertions)
against the exact pricing, distance, and currency-conversion logic, using the
real seeded rate values from `MarketplaceSeeder`. All 16 passed. This confirms
the money math itself is correct; it does not confirm routing, sessions, the
database layer, or any AJAX flow, which is what this checklist is for.
