# ƆKATAKYIE — OPERATIONS MANUAL
### The playbook for the team running the platform day-to-day
*Phase 2: this is how Ɔkatakyie runs once the founder hands over. Every role, every routine, every "what do I do when…". Keep it current — when a process changes, change it here.*

---

## 1. THE ONE NUMBER
Everything the team does serves **weekly escrow-released orders** — orders that went paid → delivered → confirmed → vendor paid. Check it every Monday. If it grows week over week, the machine works. Everything below protects that number.

---

## 2. ROLES & WHO OWNS WHAT
Assign a real name to each. No role should be "everyone", because "everyone" means no one.

| Role | Owns | Backup |
|---|---|---|
| **Operations Lead** | The whole platform runs; escalations stop here | Founder |
| **Finance Officer** | Payouts, escrow releases, reconciliation, disputes over money | Ops Lead |
| **Support Officer** | support@ inbox, WhatsApp lines, customer questions | Ops Lead |
| **Dispatch Coordinator** | Rider network, delivery problems, Accra zones | Ops Lead |
| **Vendor Manager** | Onboarding, KYC review, vendor questions (Phase 3+) | Ops Lead |
| **Content Owner** | Maker Stories, product photography standard, homepage | Support Officer |

**Rule of two for money:** any payout ≥ GH₵5,000 needs two people (Finance + Ops Lead). This is built into the system — never disable it.

---

## 3. THE DAILY RHYTHM
**Morning (first 30 min):**
- Read Ɔhemaa's Sentinel email (sent hourly overnight). Action anything flagged.
- Check the admin dashboard: new orders, open disputes, failed payouts, unclaimed deliveries.
- Clear the support@ inbox and both WhatsApp lines from overnight.

**Through the day:**
- Support answers within **2 hours** in business hours (target). Nothing sits overnight unacknowledged.
- Finance reviews any escrow release that auto-flagged, and any payout in the queue.
- Dispatch watches for deliveries unclaimed >15 min and nudges riders / reassigns.

**End of day:**
- Confirm no order is stuck in a state it shouldn't be (paid but not dispatched, delivered but not releasing).
- Note anything unusual in the team log.

**Weekly (Monday):**
- Review the north-star number and the week's disputes.
- Reconcile the ledger against the payment gateway (Finance).
- One content push: a new Maker Story or homepage refresh.

---

## 4. THE ESCROW LIFECYCLE (know this cold)
Every order moves through states. The team's job is to keep them moving and step in when one stalls.
```
PAID → HELD (in escrow) → DELIVERED (OTP handover) → [72h window] → RELEASED (vendor paid)
                                          ↘ DISPUTED → frozen → admin resolves
```
- **Paid but not dispatched >2h:** Dispatch checks why — vendor not notified? No rider? Push it.
- **Delivered but not releasing after 72h:** Finance checks the auto-release job ran. Should be automatic.
- **Disputed:** freezes the money. Goes to the dispute desk (section 6). Never ignore — disputes rot trust fastest.
- **The OTP:** platform-generated, SMSed to the buyer, entered by the rider at handover. **No one on the team can see it or should ever ask for it.** If a buyer says they didn't get it, resend via the system — never read it out.

---

## 5. HANDLING THE COMMON SITUATIONS
**"Where is my order?"** → Check order status in admin, give the honest state. If delivery is slow, tell Dispatch.

**"I paid but nothing happened."** → Check the webhook logged the payment. If money left the buyer but the order shows unpaid, escalate to Finance immediately — do not tell them to pay again.

**"The item arrived damaged / not as described."** → This is a dispute. Guide them to open it in-app so evidence attaches. Don't promise a refund — the dispute desk decides (section 6).

**"I'm a vendor, where's my money?"** → Money releases after the buyer confirms or 72h passes. Check the order's release state. If released but not arrived, Finance checks the payout to their MoMo.

**A rider no-shows / can't complete delivery.** → Dispatch reassigns. If the item is en route and stuck, keep the buyer informed proactively — silence is what makes people angry, not delays.

**Someone asks for another person's details.** → Never. Contact info is masked until delivery by design. No exceptions, even if they sound legitimate.

---

## 6. THE DISPUTE DESK (the trust-critical process)
Disputes are where a marketplace lives or dies. Handle them fast, fairly, and on evidence.
1. **Money is already frozen** the moment a dispute opens — good. No rush born of panic.
2. **Ɔhemaa drafts a recommendation** — facts, evidence weighed, suggested ruling, confidence. **She does not decide.** A human rules.
3. **Finance/Ops Lead reviews** the evidence bundle: vendor's pickup photo, proof-of-delivery photo, buyer's photos, both parties' history.
4. **Decide** within **48 hours**: release to vendor, refund to buyer, or partial split. Record the reason.
5. **Communicate** the decision warmly to both sides. Explain it. People accept fair decisions they understand.
6. **Watch for patterns:** a buyer who disputes everything, or a vendor with repeat complaints, gets flagged. Repeat bad-faith actors get removed.

**Fairness rule:** you are not on the buyer's side or the vendor's side. You are on the side of the evidence and the platform's long-term trust.

---

## 7. WHEN SOMETHING BREAKS (incident response)
**Payments failing:** Check Hubtel's status first (their outage, not yours, usually). If sustained >1h, post a notice and consider the gateway contingency (Finance + Ops Lead only).
**Site down:** Cloudflare "Under Attack" mode buys time; check the VPS and alert the developer (StackVerdict, +233 249 165757).
**A security report arrives at security@:** Acknowledge within 3 days. Triage by severity. Never ignore, never threaten the reporter — they're helping. Loop in the developer.
**Suspected fraud / money moving wrong:** Freeze first, investigate second. Finance + Ops Lead. Better to pause a real payout an hour than release a fraudulent one.
**A data concern (someone's KYC/details exposed):** This is the most serious. Escalate to the founder immediately. Document what, when, who. This has legal weight under Act 843.

---

## 8. WHAT THE TEAM MUST NEVER DO
- Never reveal or ask for a delivery OTP.
- Never move money outside the system (no "I'll just send it via MoMo directly").
- Never share one user's contact or KYC data with another party.
- Never disable the two-person rule on large payouts.
- Never resolve a dispute without looking at the evidence.
- Never commit the `.env` file or share credentials in chat/WhatsApp.
- Never promise a refund, delivery time, or outcome you haven't verified.

---

## 9. ƆHEMAA — YOUR AI TEAMMATE
Ɔhemaa handles the first line: order questions, vendor listing help, dispute drafts, ops alerts. Treat her as a fast junior who never sleeps but never has final authority. She escalates emotional or complex cases to support@. Read her Sentinel alerts every morning. She makes the small team feel like a big one — but a human always owns the decision.

---

## 10. THE HANDOVER CHECKLIST (founder → team)
Before the founder steps back, confirm the team has:
- [ ] Named owners for every role in section 2, with backups.
- [ ] Admin logins created, **2FA enrolled on each** (mandatory).
- [ ] Access to support@ and both WhatsApp lines.
- [ ] Walked through one full order, one dispute, one payout in a test.
- [ ] Read this manual and know where the runbook and developer brief live.
- [ ] The developer's contact for anything technical (StackVerdict).
- [ ] A weekly check-in with the founder for the first 8 weeks — hand over gradually, not all at once.

---
*This manual is a living document. The first time something happens that isn't covered here, add it. The team that writes down what it learns becomes the team that can run without the founder.*
