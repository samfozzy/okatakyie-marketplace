# Delivery Pricing Model — Okatakyie.com
*The single source of truth for every delivery fee on the platform. Wrong numbers here destroy trust faster than anything else; every equation below is implemented in `PricingService` / `CourierQuoteService` and guarded by the `DeliveryPricingModelTest` suite.*

## 0. Item sizes and vehicle eligibility
| Size | Examples | Allowed vehicles | Fee factor |
|---|---|---|---|
| Envelope | documents, jewelry | motorbike, pickup, truck | ×1.00 |
| Small | shea sets, sandals, beads | motorbike, pickup, truck | ×1.00 |
| Large | strapped box, kente bolt, drum | motorbike, pickup, truck | ×1.15 |
| Bulky | stools, furniture, wholesale | **pickup, truck only** | ×1.30 |

*A bulky stool can never be quoted on a motorbike — the code throws, the UI disables the option. The old ×1.3-on-anything model produced physically impossible quotes.*

## 1. Same-city (rider network)
**fee = max(min_fare, base + per_km × road_km) × size_factor**

| Vehicle | Base | Per km | Min fare |
|---|---|---|---|
| Motorbike | GH₵10 | GH₵2.00 | GH₵18 |
| Pickup | GH₵30 | GH₵4.50 | GH₵60 |
| Truck | GH₵90 | GH₵8.50 | GH₵150 |

Paid waiting: GH₵0.30/min after 5 free minutes. Rider keeps 80%.
**Solvency rule (tested):** rider's 80% of per_km must exceed deadhead-adjusted operating cost (moto 1.60 > 1.45; pickup 3.60 > 3.31; truck 6.80 > 6.24 at July 2026 fuel). Re-run when NPA windows move fuel >10%. Benchmark: Yango Accra (pickup GH₵7.20 + ~1.6–2.2/km + 0.25/min wait; cargo from GH₵75).

## 2. Inter-city (corridors — NEVER per-km rider math)
**hub-to-hub = corridor rate** (customer collects at partner depot)
**door-to-door = corridor + 2 × local leg** (GH₵12/end parcel; GH₵25/end bulky, since bulky legs need a pickup)

| Corridor | Small | Large | Bulky | ETA |
|---|---|---|---|---|
| Kumasi ↔ Accra | GH₵45 | GH₵75 | GH₵150 | 1–2 days |
| Accra → Takoradi | GH₵50 | GH₵85 | GH₵160 | 1–2 days |
| Accra → Tamale | GH₵75 | GH₵120 | GH₵240 | 2–3 days |
| Accra → Cape Coast | GH₵40 | GH₵70 | GH₵140 | 1–2 days |
*(7 corridors seeded; all admin-editable.)*
Worked example: Kumasi→Accra small, door-to-door = 45 + 12 + 12 = **GH₵69**.
Sanity anchor: 250 km at moto per-km would be GH₵510 — which is why corridors exist.

## 3. International (DHL / FedEx / SF Express)
**chargeable_kg = max(actual_kg, L×W×H ÷ 5000)** ← volumetric rule; carriers bill size OR weight, whichever is greater
**price = tier price covering chargeable_kg**, or above the top tier: **top price + per_extra_kg × (chargeable − 5)**

Why volumetric is non-negotiable: a bolga basket at 1.2 kg actual but 45×45×35 cm = **14.2 kg chargeable**. Quoting on actual weight undercharges ~10× — the platform or a furious customer eats the difference at handover.

Seeded estimates (GH₵): DHL UK/Europe 2 kg 980 / 5 kg 1,750 / +160 per extra kg; N. America 1,150 / 2,050 / +190; China 1,050 / 1,900 / +175; SF Express consolidated Ghana→China 2 kg 310 / 5 kg 730 / +140 (8–15 days).
**Status: ESTIMATES.** Carriers publish no flat tables — everything is quote-tool priced. Before international checkout opens (BLOCKING checklist item): pull live MyDHL+ / FedEx quotes for 2 kg and 5 kg to UK, US and China and true these numbers to within ±10%. Until then every UI surface says *"estimate — exact quote at checkout."* Duties/taxes are the recipient's responsibility (stated at checkout).

## 4. Review cadence
Fuel-linked rider rates: every NPA window >10%. Corridors: monthly against VIP/STC parcel desks. International: monthly against live carrier quotes, or per shipment via carrier APIs when volume justifies integration.
