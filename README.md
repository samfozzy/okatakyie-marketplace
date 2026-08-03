# Okatakyie — Escrow-Protected Ghanaian Luxury Marketplace
### Complete Platform Package

A multi-vendor marketplace with escrow payments, an integrated delivery network
(own riders + international couriers), multi-currency & multi-language support,
an AI agent (**Ohemaa**), social-media automation, and an AI-written journal.

## Repository structure
| Folder | Contents |
|---|---|
| `1-blueprint/` | Technical specification |
| `2-design-pages/` | Design prototypes — homepage, all dashboards, **19 vendor shops**, journal, social studio, Ohemaa console |
| `3-brand-assets/` | Logos (lion crest + Ohemaa) |
| `4-backend/` | Laravel 11 application — escrow, ledger, payouts, dispatch, agent, security, social layer |
| `5-legal-and-launch/` | Agreements, policies, launch checklist, regulatory & pricing docs |
| `6-launch-ops/` | Launch runbook, vendor recruitment kit, developer handover brief, operations manual |
| `Okatakyie-Platform-Proposal.docx` | Client proposal (for reselling the platform) |

## The 19 vendor shops
Adaka Weaves (baskets) · Adinkra Metalworks (jewellery) · Adwini Sculpture ·
Akasaa Gourds · Akosua Couture (bags) · Batakari Heritage (smocks) ·
Dua Nkwa Woodcraft (carvings) · Dwa Tables · Fugu Royale (smocks) ·
Kente & Co. (accessories) · Kenten Baskets · Krobo Bead Studio ·
Kuku Pottery · Nkyinkyim Drums · Nsuo Beads · Ɔdum Carvings ·
Okofo Regalia · Sankɔfa Djembe · Sika Dwa Stools

## Quick start (developers)
See `6-launch-ops/3-DEVELOPER-HANDOVER-BRIEF.md`.

```bash
cd 4-backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan test        # all money & security suites must pass
```

## Important notes
- **Never commit `.env`.** KYC documents live on a private disk only. Mandatory
  2FA for staff. Report security issues to security@okatakyie.com.
- The social/blog automation layer (`4-backend/app/Services/Social/`) is
  documented in the developer brief; some source was added after the last full
  backend snapshot — see the README in that folder.
- Prices across shops reflect the latest agreed ranges (Aug 2026).

---
Built for Okatakyie · Developer: StackVerdict (+233 249 165 757)
