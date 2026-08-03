# Regulatory Briefing for Counsel — Okatakyie.com
### Escrow, wallets and the Payment Systems and Services Act, 2019 (Act 987)
*Correspondence: **legal@okatakyie.com**. Prepared for a fintech-literate Ghanaian lawyer. This memo frames the questions; it is not legal advice. **Launch is blocked until counsel's written opinion is received** (see checklist item C2).*

## 1. What the platform actually does with money
1. Customers pay order totals via **Hubtel** (a Bank of Ghana–licensed PSP) into the platform's Hubtel merchant account.
2. The platform's internal ledger tags those funds **HELD** ("escrow") until the buyer confirms receipt or 72 hours pass after verified delivery.
3. On release, the ledger credits **vendor and rider wallet balances** (80/20 split), which owners withdraw to MoMo/bank via Hubtel Send Money — or, if `auto_payout_on_release` is enabled, the platform pays out immediately and holds no balances.
4. At steady state the platform therefore holds third-party funds in two forms: **escrow float** (undelivered orders) and, optionally, **wallet balances** (released but unwithdrawn).

## 2. Questions requiring counsel's written opinion
1. Does the escrow-and-release model constitute a **payment service or electronic-money issuance** under Act 987 requiring our own BoG licence (e.g., Enhanced/Medium PSP or DEMI), or does operating strictly through Hubtel's licensed rails keep us within a merchant/marketplace exemption?
2. Do **vendor/rider wallet balances** amount to stored value/e-money? If yes, is the mitigation of enabling **auto-payout on release** (platform never holds released funds — the code lever exists) sufficient to stay outside DEMI territory?
3. Is there a **float threshold, trust-account, or safeguarding requirement** applicable to the escrow balance, and should escrow funds sit in a designated/segregated account?
4. Are our **T&Cs' escrow disclosures** adequate, and is "escrow" itself a regulated term we should qualify?
5. AML/KYC: are our Ghana-Card checks on vendors/riders sufficient, and do payout patterns trigger any **reporting obligations** to the FIC?
6. Anything in the **Borrowers and Lenders Act / consumer-protection directives** touching the 72-hour auto-release or dispute arbitration?

## 3. Structural options to discuss (cheapest first)
- **Option A — Agent of the merchant:** platform receives funds solely as Hubtel merchant; auto-payout on release ON; no wallets. Smallest regulatory surface.
- **Option B — Hubtel escrow/partner arrangement:** ask Hubtel whether a split-settlement or managed-escrow product lets the licensed entity hold the float.
- **Option C — Own licence:** budget and timeline for a PSP/DEMI application if counsel deems it necessary at scale.

## 4. Facts counsel will ask for
Projected monthly GMV (launch: modest; year 1 target TBD), average escrow hold time (≤ 5 days), maximum projected float, corporate structure, and Hubtel merchant agreement (attach).
