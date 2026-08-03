# Intelligence Layer — three models that ship cold and learn live

These augment Ɔhemaa. Each runs from day one on transparent rules and upgrades
to learned behaviour automatically once real data crosses a threshold. None of
them pretends: every output is labelled with the basis/confidence it actually has.

## 1. RecommendationEngine
- **Now (0 orders):** content-based — same category, same shop, similar price.
- **~50 orders:** "frequently bought together" from real co-purchases.
- **~300 orders:** collaborative filtering — "buyers like you also bought".
- Auto-selects the highest tier the data supports. `basis` field says which.

## 2. DemandForecaster (your own 19 shops' inventory)
- **< 4 weeks sales:** 'insufficient' — reports units sold, NO forecast.
- **4+ weeks:** baseline moving average.
- **8+ weeks:** moving average + trend slope.
- Drives reorder alerts (days-of-cover vs. lead time). A human places the order.

## 3. IntentClassifier (routes Ɔhemaa's conversations)
- Typo-tolerant rule matcher NOW; logs every message to `intent_logs`.
- Sensitive intents (refund/fraud/payment) ALWAYS route to a human.
- After a few months of live logs (which staff can relabel), the `intent_logs`
  table IS the training set for a learned classifier. The scaffolding is built;
  the model trains on real traffic, never on synthetic guesses.

## Why build now if data comes later?
So they are tested, wired into Ɔhemaa and the admin dashboard, and START LEARNING
the instant the first real transactions flow — instead of being a scramble at
transaction 100. The machinery is proven; only the data is pending.

## Integration points
- Product page → RecommendationEngine::forProduct()
- Homepage "Picked for you" → RecommendationEngine::forUser()
- Admin dashboard → IntelligenceController (reorder alerts + intent volume + readiness)
- Ɔhemaa message pipeline → IntentClassifier::classify() before routing
