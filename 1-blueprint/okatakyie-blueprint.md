# ƆKATAKYIE.COM — Complete Technical Blueprint
### Luxury Ghanaian Multi‑Vendor E‑Commerce & Delivery Platform
**Version 1.0 — July 2026**

---

## 1. Project Overview

Ɔkatakyie.com is being rebuilt from the ground up as a premium, multi‑vendor marketplace dedicated exclusively to Ghanaian products, fused with an in‑house delivery network and international shipping options. The platform serves five actors: the platform owner (Admin), Vendors, Customers, Delivery riders, and international courier partners (DHL, FedEx, SF Express).

**Business model at a glance**

| Revenue stream | Mechanism |
|---|---|
| Vendor registration | One‑time GH₵300 fee to open a shop |
| Sales commission | 20% of every product sale (vendor keeps 80%) |
| Delivery commission | 20% of every delivery fee (rider keeps 80%) |
| Standalone courier service | Yango‑style send‑anything deliveries, same 80/20 split |
| Advertising (future) | Sponsored product slots, homepage banners, email ads |

**Core promises to users**

- Customers pay into escrow — money is only released to vendors after confirmed delivery (or automatically after 3 days).
- Vendors get a self‑service shop with full product control and direct chat with buyers.
- Riders register free and earn per delivery, Bolt/Yango style.
- Everything is payable by MTN MoMo, Telecel Cash, AT Money, bank card, GhQR or Hubtel wallet.

---

## 2. Brand & Design System — "Venus Luxury × Ghanaian Heritage"

### 2.1 Design concept

The visual language blends two worlds: a futuristic, otherworldly "planet Venus" aesthetic (deep space backgrounds, neon glows, holographic surfaces, subtle glitch motion) and Ghanaian tradition (Kente‑derived color spectrum, Adinkra symbols as iconography, gold as the anchor of luxury). The result should feel like a high‑end fashion house that happens to live in the year 2050 in Accra.

### 2.2 Color palette

| Token | Hex | Usage |
|---|---|---|
| `--void` | `#0B0714` | Primary background — deep violet‑black "Venus night" |
| `--nebula` | `#1A1030` | Card and panel surfaces |
| `--royal-gold` | `#D4AF37` | Primary luxury accent — buttons, prices, logo |
| `--kente-magenta` | `#E91E8C` | Spectrum start — highlights, sale badges |
| `--kente-orange` | `#FF7A00` | Spectrum — warm accents, ratings |
| `--kente-green` | `#00C853` | Spectrum — success states, "in stock", escrow released |
| `--kente-blue` | `#2979FF` | Spectrum end — links, info states |
| `--venus-glow` | `#B388FF` | Neon hover glow, focus rings |
| `--ivory` | `#F7F3E9` | Body text on dark surfaces |

**Signature spectrum hairline:** a 2px animated gradient line (magenta → orange → green → blue) runs under the header, above the footer, and as the top border of every product card. It slowly shifts hue (20s loop) — this is the brand's visual fingerprint, echoing Kente strip‑weaving.

### 2.3 Typography

- **Display / headings:** *Clash Display* or *Monument Extended* — wide, futuristic, luxurious.
- **Body:** *Satoshi* or *Inter* — clean and highly legible on mobile.
- **Accent / numerals (prices):** *Space Grotesk* — techy, tabular figures for prices.
- All fonts self‑hosted as WOFF2 with `font-display: swap` for performance.

### 2.4 Motion & effects language

- **Periodic glitch:** hero headline and featured product names run a subtle RGB‑split glitch for 300ms every 8–12 seconds (CSS `clip-path` + `text-shadow` keyframes). Respect `prefers-reduced-motion` — disable for users who opt out.
- **Neon hover:** buttons and cards gain a `box-shadow` glow on hover, color‑matched to their category (a jewelry card glows gold, a fashion card glows magenta).
- **Glow rings:** category/division cards carry a 1px color‑matched ring that brightens on hover.
- **Custom scrollbar:** thin gold thumb on a void‑dark track, with the spectrum gradient on hover.
- **Welcome popup:** first‑visit modal styled as a holographic card — Adinkra "Akwaaba" greeting, spectrum border, gold CTA. Frequency‑capped via cookie (once per 30 days).
- **Thank‑you popup:** after successful payment, a full‑screen celebratory overlay — animated gold confetti, order number, glitch‑flash "Medaase! / Thank You", auto‑dismiss to order page.

### 2.5 Homepage layout (top to bottom)

1. **Announcement bar** — spectrum hairline + rotating messages (free delivery promos, new vendors).
2. **Header** — logo (gold wordmark with Adinkra mark), mega‑menu categories, search with AI autocomplete, cart, account, language/currency.
3. **Hero slideshow** — full‑bleed auto‑playing carousel of admin‑curated product imagery, Ken Burns zoom, glitch transition between slides, headline overlay.
4. **Stylish category grid** — asymmetric masonry grid ("bento" style) of category tiles with glow rings and hover parallax.
5. **Featured products** — horizontally scrolling cards, spectrum top‑border, quick‑add to cart.
6. **New arrivals + Trending** — tabbed grid powered by real sales data.
7. **Ad slots (dormant, future‑ready)** — two banner zones and one native in‑grid slot, rendered only when Admin activates a campaign.
8. **Vendor spotlight** — rotating "Shop of the Week".
9. **Delivery strip** — "Send anything, anywhere in Ghana" CTA linking to the standalone courier page.
10. **Trust strip** — escrow badge, mobile money logos, delivery guarantee.
11. **Footer** — sitemap, T&Cs, privacy, contact, socials, spectrum hairline.

### 2.6 Responsiveness

Mobile‑first build. Breakpoints at 480 / 768 / 1024 / 1440 / 1920px. The bento grid collapses to a 2‑column mobile grid; mega‑menu becomes a slide‑in drawer; all tap targets ≥ 44px. Tested down to 320px width.

---

## 3. Technology Stack & Hosting

### 3.1 Recommended stack (BonoHost‑compatible)

BonoHost runs shared **cPanel / CloudLinux (LAMP)** infrastructure, so the stack is chosen to run perfectly there today and migrate cleanly to a VPS later.

| Layer | Technology | Why |
|---|---|---|
| Backend framework | **Laravel 11 (PHP 8.3)** | Mature, secure, runs on cPanel, huge ecosystem for marketplace features |
| Database | **MySQL 8 / MariaDB** | Native on BonoHost |
| Frontend | **Laravel Blade + Alpine.js + Tailwind CSS** (Livewire for reactive panels) | Server‑rendered = fast first paint + excellent SEO; no Node server required in production |
| Real‑time chat & notifications | **Pusher Channels** (hosted WebSockets) with **Laravel Echo** | Shared hosting cannot run a WebSocket server; Pusher free/cheap tiers cover early traffic |
| Queues & scheduled jobs | Laravel queues on **database driver** + **cPanel cron** (every minute) | Handles escrow auto‑release, emails, AI digests without Redis |
| Media storage | Local `storage/` initially → **Cloudflare R2/S3** as catalog grows | Keeps hosting light; images served via CDN |
| CDN & security edge | **Cloudflare (free tier)** in front of BonoHost | Free SSL, DDoS protection, WAF rules, caching, huge speed boost for Google scores |
| Search | MySQL full‑text initially → **Meilisearch** on VPS later | Instant, typo‑tolerant search |
| Email | Transactional via **Resend/Brevo SMTP**; marketing via Brevo | Deliverability far better than shared‑host mail |
| Maps & geolocation | **Google Maps Platform** (Places, Geocoding, Distance Matrix) | Address autocomplete, GPS pinning, distance‑based delivery pricing |
| Payments | **Hubtel** (Online Checkout + Send Money/Disbursement APIs) | MoMo + cards + GhQR + wallet in one integration |

> **Honest hosting note:** shared hosting will carry the launch, but a marketplace with chat, GPS tracking, and thousands of images will eventually outgrow it. The architecture above is deliberately portable — moving to a small VPS (with Redis, Meilisearch, and Laravel Octane) requires zero code rewrite. Budget for this upgrade around the 5,000‑orders/month mark.

### 3.2 Environments

- **Production:** okatakyie.com on BonoHost, Cloudflare proxied, HTTPS enforced.
- **Staging:** staging.okatakyie.com (subdomain, password‑protected) for testing before releases.
- **Local:** Laravel Herd/Valet + MySQL, seeded with demo data.
- Deployment via Git → cPanel Git deploy or GitHub Actions FTP/SSH pipeline; `.env` secrets never committed.

---

## 4. System Architecture

A modular Laravel monolith with clearly separated domains — the right choice for this scale (microservices would add cost and complexity with no benefit on shared hosting).

```
app/
├── Domains/
│   ├── Catalog/        # products, categories, attributes, reviews
│   ├── Vendors/        # shops, onboarding, KYC, payouts
│   ├── Orders/         # cart, checkout, order lifecycle
│   ├── Payments/       # Hubtel integration, wallet ledger, escrow
│   ├── Delivery/       # riders, dispatch, tracking, courier service
│   ├── Chat/           # conversations, messages, attachments
│   ├── Marketing/      # AI recommendations, email campaigns, ads
│   └── Admin/          # moderation, settings, analytics
```

Every money movement is recorded in a double‑entry **ledger** table — no balance is ever a single mutable number. Every state change (order placed, escrow released, rider assigned) fires a Laravel event, which drives emails, notifications, chat system messages, and analytics. This event‑driven core is what keeps the four panels in sync.

---

## 5. The Four Panels

### 5.1 Admin Panel (`/admin`)

The command center. Admin can change **everything** on the platform without touching code.

- **Dashboard:** live KPIs — today's sales, escrow balance, pending payouts, active riders, new vendors, top products, revenue graph (day/week/month/year).
- **Vendor management:** approve/reject registrations, verify KYC documents (Ghana Card, business cert), suspend shops, view each vendor's ledger, override commission per vendor if ever needed.
- **Catalog control:** manage the category tree, approve new products (optional toggle: auto‑approve trusted vendors), feature products on the homepage, bulk edit, flag counterfeit listings.
- **Order & escrow desk:** view every order's timeline, manually release or freeze escrow, process refunds, resolve disputes with chat‑log evidence.
- **Delivery operations:** approve rider registrations (license, vehicle photos, Ghana Card), set the delivery pricing formula (base fare + per‑km rates per vehicle type), monitor live deliveries on a map, review rider ratings, deactivate riders.
- **Payments desk:** Hubtel transaction log, payout batch runs, failed‑payout retry, reconciliation report (Hubtel statement vs internal ledger).
- **Content manager (CMS):** edit homepage hero slides, category grid tiles, announcement bar, T&Cs, privacy policy, FAQ — all through a WYSIWYG editor. Activate/deactivate the future ad slots and upload ad creatives with scheduling.
- **Marketing:** view AI recommendation performance, create email campaigns, manage the automated "personalized ads" email cadence (weekly/bi‑weekly), coupon and promo‑code engine.
- **User management:** customers, staff roles & granular permissions (super‑admin, finance, support, content).
- **Reports & exports:** CSV/Excel exports of sales, VAT reports, vendor statements.
- **Audit log:** every admin action recorded (who changed what, when).

### 5.2 Vendor Panel (`/vendor`)

Self‑service shop management, inspired by Alibaba's seller center.

- **Onboarding flow:** register → pay GH₵300 via Hubtel checkout → upload KYC (Ghana Card + selfie, optional business registration) → set up shop profile (name, logo, banner, story) → await admin approval → live.
- **Product manager:** add/edit/delete products with variants (size, color), multiple images with drag‑sort, pricing, compare‑at price, stock quantities, SEO fields, per‑product delivery note ("delivery included in price" toggle — see §8.4). Bulk CSV import.
- **Order queue:** new orders appear instantly (real‑time notification + SMS/email). Vendor confirms, packs, then taps **"Request Pickup"** which alerts nearby riders (see §8.3).
- **Earnings & wallet:** running balance, escrow (pending) vs available funds, payout history, downloadable statements. Withdraw to MoMo or bank via Hubtel Send Money.
- **Chat inbox:** all customer conversations, quick replies, product-card sharing inside chat.
- **Shop analytics:** views, conversion rate, best sellers, ratings breakdown.
- **Promotions:** create shop coupons, join platform sale events.

### 5.3 Customer Panel (`/account`)

- **Browse & discover:** category tree, filters (price, region of origin, vendor rating, delivery time), AI‑powered "For You" feed, wishlist, recently viewed.
- **Product page:** image gallery with zoom, full specifications table, vendor card with rating, reviews with photos, delivery estimate calculator (enter your area → see fee & ETA), "Chat with Vendor" button, related products.
- **Cart & checkout:** multi‑vendor cart (auto‑split into per‑vendor sub‑orders), saved addresses with GPS pin, delivery method selection per sub‑order (rider type or international courier), Hubtel payment (MoMo/card/GhQR/wallet), order review, place order.
- **Order tracking:** timeline (Paid → Vendor packing → Rider assigned → In transit → Delivered → **Confirm Receipt**), live rider location on map for local deliveries, courier tracking number for international.
- **Confirm receipt:** big, unmissable button that releases escrow — with the 3‑day auto‑release countdown clearly displayed.
- **Disputes & returns:** open a dispute before confirming receipt; freezes escrow and alerts admin.
- **Profile:** addresses, saved payment preferences, email/notification settings (including opt‑out of marketing emails — legally required), order history, reviews written.

### 5.4 Delivery Panel (`/rider`) + Standalone Courier Page (`/delivery`)

**Rider panel** (mobile‑first web app, installable as PWA):

- **Free registration:** name, phone, Ghana Card, driver's/rider's license, vehicle type (**motorbike / small pickup / cargo truck**), vehicle photos, MoMo number for payouts → admin approval.
- **Go online/offline** toggle; while online, GPS position updates every 15–30s.
- **Job feed:** pickup requests within radius, showing distance, package size, fee, and earnings (80% of fee). Accept/decline — Bolt/Yango style first‑accept dispatch.
- **Active delivery:** navigation link to pickup (vendor GPS pin), pickup confirmation with photo, navigation to customer, proof of delivery (photo + customer OTP code), completion.
- **Earnings:** per‑delivery breakdown (fee, platform 20%, net), daily/weekly totals, instant or scheduled MoMo payout.
- **Ratings:** customers rate riders; sustained low ratings trigger admin review.

**Standalone courier service** (Yango Delivery‑inspired, open to the public — not just marketplace orders):

- Anyone visits `/delivery`, enters pickup & drop‑off (Google Places autocomplete + map pin), selects package size, and sees vehicle options with live‑calculated prices (bike for parcels, pickup for medium loads, truck for cargo).
- Pays upfront via Hubtel → nearest matching rider dispatched → sender and receiver both get tracking links and the receiver gets the delivery OTP.
- Same 20% platform commission applies.

---

## 6. Vendor Economics — Fees & Commission Engine

### 6.1 Registration

GH₵300 one‑time fee, paid through Hubtel checkout during onboarding. Shop is not activated until payment confirms **and** admin approves KYC. (Admin can later introduce tiered plans — e.g., a premium tier with lower commission — the plans table is built to support this from day one.)

### 6.2 Commission calculation (Alibaba‑style)

Following Alibaba's model, commission is charged on the **product subtotal only** — never on the delivery fee (the delivery fee has its own 80/20 split with the rider) — and is deducted automatically at settlement, itemized transparently on the vendor's statement.

```
Example order:
  Product subtotal        GH₵ 500.00
  Delivery fee            GH₵  25.00   (paid by customer, separate)
  Customer pays Hubtel    GH₵ 525.00

Settlement on escrow release:
  Vendor:   500 × 80% = GH₵ 400.00  → vendor wallet
  Platform: 500 × 20% = GH₵ 100.00  → platform revenue
  Rider:     25 × 80% = GH₵  20.00  → rider wallet
  Platform:  25 × 20% = GH₵   5.00  → platform revenue
```

Rules engine details: percentages are stored in a `commission_rules` table (global default 20%, overridable per category or per vendor), rounding is half‑up to the pesewa, refunds reverse commission proportionally, and every split is written to the double‑entry ledger with the order ID as reference.

---

## 7. Payments & Escrow — Hubtel Integration

### 7.1 Payment collection

Checkout uses the **Hubtel Online Checkout API**, which accepts mobile money, debit/credit cards, GhQR and Hubtel wallet through one integration. The flow: our backend creates a checkout invoice and receives a `checkoutUrl`; the customer pays on Hubtel's secure page (or in an embedded iframe/modal via Hubtel's Checkout SDK); Hubtel then redirects the customer back and fires a server‑to‑server callback confirming payment.

Hardening rules:

- Order is marked paid **only** on the verified server callback (signature/credential‑checked), never on the browser redirect alone.
- A scheduled job re‑queries Hubtel's transaction status for any payment stuck "pending" > 10 minutes (MoMo prompts can be delayed).
- Idempotency: `clientReference` = our order UUID; duplicate callbacks are ignored.
- All amounts in pesewas (integers) internally — no floating‑point money.

### 7.2 Escrow model

Funds physically sit in the platform's Hubtel merchant account; "escrow" is enforced by our internal ledger, which tags each order's money as **HELD** until release conditions are met. This is the standard marketplace pattern (same as Alibaba's Trade Assurance).

**Order money lifecycle:**

1. `PAID` — Hubtel callback verified → ledger: customer funds HELD against order.
2. `DELIVERED` — rider/courier marks delivered → 3‑day confirmation window starts (visible countdown for the customer).
3. `RELEASED` — customer taps **Confirm Receipt**, **or** the scheduled job auto‑releases exactly 72h after delivery → ledger moves 80% to vendor wallet (available), 20% to platform revenue; rider split settles the same way.
4. `DISPUTED` — customer opens a dispute within the window → escrow frozen, admin arbitrates → full/partial refund via Hubtel or release to vendor.
5. `REFUNDED` — refund processed; commission entries reversed.

### 7.3 Payouts (vendors & riders)

Withdrawals from wallet → **Hubtel Send Money / disbursement API** to MoMo or bank. Options: instant withdrawal (small fee passed to user) or free weekly auto‑payout batch. Minimum withdrawal GH₵20. Every payout requires OTP confirmation and is logged. Daily reconciliation job compares Hubtel statements to the internal ledger and flags any mismatch to admin.

---

## 8. Delivery System

### 8.1 Geolocation backbone

- Vendors pin their shop/warehouse location on a map at onboarding (Google Maps pin + Places autocomplete); customers pin delivery addresses the same way. Coordinates stored with every address.
- Riders' live GPS (browser/PWA geolocation) streams to the server while online, powering dispatch and live tracking maps.
- **Distance Matrix API** computes real road distance and ETA between vendor and customer — this drives both pricing and the delivery‑time promise.

### 8.2 Pricing formula (admin‑configurable)

```
delivery_fee = base_fare(vehicle) + per_km(vehicle) × road_km + size_surcharge
```

Launch defaults (admin can change anytime):

| Vehicle | Base fare | Per km | Minimum fare | Typical use |
|---|---|---|---|---|
| Motorbike | GH₵ 10 | GH₵ 2.00 | GH₵ 18 | Parcels, fashion, small electronics |
| Small pickup | GH₵ 30 | GH₵ 4.50 | GH₵ 60 | Furniture pieces, bulk orders |
| Cargo truck | GH₵ 90 | GH₵ 8.50 | GH₵ 150 | Wholesale, large furniture |

*Rates are Yango-benchmarked and rider-solvent (July 2026 fuel): the rider's 80% of each per-km rate exceeds their deadhead-adjusted operating cost, so profit rises with distance. Minimum fares protect short hops; paid waiting of GH₵0.30/min applies after 5 free minutes. Inter-city legs use flat corridor rates (e.g. Kumasi↔Accra GH₵45 parcel, 1–2 days) — never per-km rider math.*

Delivery fee is **always itemized separately** from the product price — unless a vendor enables the per‑product "price includes delivery" toggle, in which case the product page states it clearly and no fee is charged at checkout for that item.

**Delivery‑time promises, computed and displayed at checkout:**

- Same city: a few hours (ETA shown from Distance Matrix).
- Inter‑city (Ghana): maximum 3 days — the platform shows "arrives by {date}".
- International: ETA depends on the chosen courier and is displayed from courier rate/transit data.

### 8.3 Dispatch flow (Bolt/Yango model)

When a vendor taps "Request Pickup" (or a courier‑page booking is paid), the system finds online riders with the matching vehicle type within an expanding radius (3 km → 7 km → 15 km), pushes the job to them, and the first to accept wins. Timeline: rider navigates to the vendor's pin → confirms pickup with a photo → in‑transit with live map for the customer → delivery confirmed by customer OTP + photo. If no rider accepts in 10 minutes, admin dispatch desk is alerted for manual assignment. Rider earnings settle to the rider wallet on delivery confirmation (80% of the fee), and the customer's escrow countdown starts.

### 8.4 International shipping

- Customers shipping outside Ghana choose **DHL or FedEx** at checkout; for **Ghana → China specifically, SF Express (Shunfeng)** is also offered.
- Phase 1 (launch): admin‑maintained rate tables per courier, per zone, per kg — checkout quotes from these tables; staff book shipments on courier portals and paste the tracking number into the order, which the customer sees in tracking.
- Phase 2: direct API integration (DHL Express API / FedEx Ship API) for live rates, label generation, and automatic tracking webhooks.
- Customs note: the checkout displays "import duties may apply in the destination country" — a required disclosure.

---

## 9. Integrated Chat System (Alibaba‑inspired)

Modeled on Alibaba's TradeManager/Message Center:

- **Contexts:** every conversation is anchored to a product or an order — the product card (image, price, link) is pinned at the top of the thread, exactly like Alibaba inquiries.
- **Real‑time:** Pusher Channels + Laravel Echo; messages persist to MySQL; unread badges across all panels; email/SMS nudge if a message is unread for 30+ minutes.
- **Rich messages:** text, images, product cards (vendor can push other products into chat), and vendor **quick replies** (saved templates: "Yes, in stock", "Delivery takes...").
- **System messages:** the order's own events post into the thread automatically ("Order paid — escrow secured", "Rider Kwame is on the way").
- **Safety & moderation:** profanity filter, auto‑masking of phone numbers/emails in early conversation (anti‑disintermediation — keeps deals on‑platform where escrow protects both sides), report/block, and admin can read any thread during dispute arbitration (disclosed in the privacy policy).
- **Rider channel:** once assigned, a lightweight order thread connects vendor ↔ rider ↔ customer for logistics coordination.

---

## 10. AI Personalization & Email Marketing

### 10.1 Behavior tracking (consent‑based)

First‑party tracking only: product views, searches, category dwell time, cart adds, wishlists, purchases — stored per account/anonymous session. Cookie‑consent banner gates non‑essential tracking; every marketing email footer has one‑click unsubscribe (legal requirement, and Gmail/Yahoo bulk‑sender rules demand it).

### 10.2 Recommendation engine (phased)

- **Phase 1 (launch):** rule‑based — "customers also bought" (co‑purchase counts), trending in your favorite categories, recently viewed + similar (shared category/attributes/price band). Runs as nightly cron jobs; effective and cheap.
- **Phase 2:** collaborative filtering (matrix factorization on the order history) refreshed weekly.
- **Phase 3 (optional):** Anthropic API integration — Claude writes personalized email copy per customer segment and powers a shopping‑assistant chat that answers "find me a gift under GH₵200 from the Volta Region".

### 10.3 Automated email program

| Email | Trigger |
|---|---|
| Order confirmation ("Medaase!") | Instantly on payment — mirrors the on‑screen thank‑you popup |
| Shipping & delivery updates | Each order status change |
| Confirm‑receipt reminder | 24h and 60h after delivery (before auto‑release) |
| Personalized picks digest | Weekly/bi‑weekly (admin‑set cadence) — AI‑selected products per user |
| Abandoned cart | 4h and 24h after abandonment |
| Win‑back | 30 days inactive |
| Vendor digest | Weekly sales & payout summary |

All templates carry the brand system (dark luxury layout, spectrum hairline, gold CTAs) with bulletproof fallbacks for Outlook/Gmail.

---

## 11. Product Catalog & Categories

Top‑level taxonomy — Etsy's structure adapted to Ghanaian production (each with curated subcategories):

1. **Fashion & Clothing** — Kente & smocks (fugu/batakari), Ankara/African print, dashikis, kaba & slit, made‑to‑measure.
2. **Jewelry & Accessories** — Krobo glass beads, gold & brass work, Adinkra pendants, bags (leather, bolga‑woven).
3. **Home & Living** — Bolga baskets, wood carvings & stools, ceramics & pottery, batik/tie‑dye textiles, wall art.
4. **Beauty & Personal Care** — Shea butter, African black soap, cocoa butter, natural hair & skincare.
5. **Food & Beverages** — Cocoa & chocolate, spices (dawadawa, prekese, grains of paradise), gari, dried fish, palm products, local honey, hibiscus (sobolo), teas & coffee.
6. **Art & Collectibles** — Paintings, sculpture, masks, contemporary Ghanaian art, photography prints.
7. **Craft Supplies** — Fabrics by the yard, beads, dyes, raw shea, carving wood.
8. **Musical Instruments** — Djembe/drums, xylophones (gyil), shakers, flutes.
9. **Books & Media** — Ghanaian literature, history, children's books, music.
10. **Electronics & Gadgets** — Locally assembled/refurbished devices, accessories.
11. **Furniture** — Handcrafted wood & rattan pieces.
12. **Kids & Baby** — Clothing, toys, cloth diapers, Ankara baby wear.
13. **Weddings & Events** — Traditional wedding attire, kente stoles, décor, favors.
14. **Agriculture & Garden** — Seeds, tools, plants, agro‑processing goods.

Attribute system per category (material, region of origin, handmade toggle, size charts). "Region of origin" is a signature filter — shop by Ashanti, Volta, Northern, Greater Accra, etc.

---

## 12. SEO & Google Performance ("pass Google tests")

Built to score green on Core Web Vitals and rank:

- **Speed:** server‑rendered pages, WebP/AVIF images with responsive `srcset` and lazy‑loading, critical CSS inlined, JS deferred, Cloudflare edge caching, target LCP < 2.5s / INP < 200ms / CLS < 0.1 on 4G mobile.
- **Structured data:** `Product` (price, availability, ratings), `Review`, `BreadcrumbList`, `Organization`, `FAQPage`, and `LocalBusiness` for vendor pages — enabling rich results (stars & prices in Google).
- **Technical SEO:** clean slugs (`/product/handwoven-bolga-basket-large`), canonical tags, XML sitemaps auto‑regenerated (products, categories, vendors, blog), robots.txt, Open Graph/Twitter cards, hreflang‑ready.
- **Indexable content:** category descriptions, vendor stories, and a blog ("Stories from the Makers") for long‑tail keywords like *authentic kente cloth online*.
- **PWA:** installable, offline shell, push notifications — helps engagement signals.
- **Accessibility (WCAG 2.1 AA):** semantic HTML, contrast‑checked palette, keyboard navigation, reduced‑motion support — Google's Lighthouse scores accessibility too.
- Google Search Console + GA4 wired from day one.

---

## 13. Security & Hardening

- **Transport & edge:** HTTPS everywhere (HSTS), Cloudflare WAF + DDoS protection + bot fight mode, rate limiting on login/checkout/chat endpoints.
- **Application:** Laravel's CSRF protection, prepared statements (no raw SQL), strict input validation, output escaping (XSS), signed URLs for sensitive links, file‑upload scanning (type/size whitelist, images re‑encoded to strip payloads).
- **Auth:** bcrypt/argon2 password hashing, optional 2FA (TOTP) for all users, **mandatory 2FA for admin and finance roles**, session hardening, login anomaly alerts, OTP verification for payouts and phone changes.
- **Money safety:** double‑entry ledger (immutable, append‑only), payout OTP, daily automated reconciliation vs Hubtel, four‑eyes approval option for payouts above a threshold.
- **Data protection:** compliance with Ghana's **Data Protection Act, 2012 (Act 843)** — register with the Data Protection Commission, minimal data collection, encrypted KYC document storage, retention policy, right‑to‑deletion workflow.
- **Ops:** automated daily off‑site database backups (in addition to BonoHost backups), dependency update policy, admin audit log, `security.txt`, staging‑first releases.

No platform is unhackable — the goal is layered defense that makes attacks expensive and detectable, with backups that make recovery fast.

---

## 14. Legal & Policy Pages (CMS‑editable)

1. **Customer Terms & Conditions** — escrow rules, 3‑day auto‑release, dispute/refund policy, prohibited items.
2. **Vendor Agreement** — GH₵300 fee, 20% commission, authenticity guarantee (Ghanaian products only), shipping SLAs, penalties for off‑platform dealing.
3. **Rider Agreement** — independent contractor status, 20% platform fee, conduct & safety standards, package liability.
4. **Privacy Policy** — what's tracked, AI personalization disclosure, chat moderation disclosure, Act 843 rights, cookie policy.
5. **Delivery & Returns Policy**, **International Shipping & Customs**, **FAQ**.

Acceptance checkboxes with timestamped consent records at registration and checkout. (Have a Ghanaian lawyer review final texts — I can draft strong first versions of all of them.)

---

## 15. Database Schema (core tables)

`users` (role: admin/vendor/customer/rider) · `vendor_profiles` (shop, KYC, status, GPS) · `rider_profiles` (vehicle type, license, GPS, online status) · `categories` (nested set) · `products` / `product_variants` / `product_images` / `product_attributes` · `carts` / `cart_items` · `orders` / `order_items` / `order_events` (timeline) · `payments` (Hubtel refs, callbacks) · `ledger_entries` (double‑entry: account, debit, credit, reference) · `wallets` (derived balances: held/available) · `payouts` · `commission_rules` · `deliveries` (rider, GPS trail, OTP, proof photos) · `delivery_rates` · `courier_shipments` (DHL/FedEx/SF tracking) · `conversations` / `messages` · `reviews` (products & riders) · `coupons` · `ad_slots` / `ad_campaigns` (dormant until activated) · `email_campaigns` / `email_events` · `browsing_events` (AI input) · `pages` (CMS) · `settings` · `audit_logs` · `disputes`.

Full column‑level schema with indexes and foreign keys will be delivered as a Laravel migration set in Phase 1 of the build.

---

## 16. Build Roadmap

| Phase | Scope | Est. duration |
|---|---|---|
| **1. Foundation** | Laravel setup, auth & roles, database migrations, design system + homepage (hero slideshow, bento grid, glitch/glow effects), category & product pages | 3–4 weeks |
| **2. Commerce core** | Vendor onboarding + GH₵300 Hubtel payment, product manager, cart, checkout, Hubtel Online Checkout, escrow ledger, thank‑you popup + emails | 3–4 weeks |
| **3. Panels** | Full admin panel, vendor earnings/payouts, customer account & order tracking, disputes | 3 weeks |
| **4. Delivery** | Rider registration & panel (PWA), dispatch engine, GPS tracking, pricing engine, standalone courier page, international courier rate tables | 3–4 weeks |
| **5. Engagement** | Chat system, reviews, AI recommendations Phase 1, email automation, coupons | 2–3 weeks |
| **6. Polish & launch** | SEO/structured data, performance to green Core Web Vitals, security audit, legal pages, staging QA, data migration from old site, go‑live on BonoHost | 2 weeks |

Ad marketplace, courier APIs (DHL/FedEx live rates), and Claude‑powered shopping assistant follow post‑launch.

---

## 17. What I Need From You Next

1. **Hubtel:** open a Hubtel merchant/business account and request API credentials (Client ID, Client Secret, Merchant Account number) — approval takes a few days, so start now.
2. **Google Maps Platform:** a Google Cloud account with billing enabled (generous free tier) for Places/Geocoding/Distance Matrix keys.
3. **Cloudflare:** point okatakyie.com's DNS through a free Cloudflare account.
4. **Company details for legal pages:** registered business name, address, support email/phone.
5. **Confirm launch delivery zones** (e.g., Accra + Kumasi first?) and the initial delivery rates in §8.2.
6. Your approval of this blueprint — then we start **Phase 1**, beginning with the design system and the Venus‑luxury homepage prototype so you can see and feel the brand before deep backend work.

---
*Prepared July 2026 · Ɔkatakyie.com Rebuild · Blueprint v1.0*
