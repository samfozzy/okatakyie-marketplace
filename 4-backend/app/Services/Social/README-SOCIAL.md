# Social & Blog Layer

This directory holds the social-media publishing and AI-blog system:

- **SocialHub.php** — publish once, fan out to Facebook, Instagram, X, LinkedIn,
  TikTok, and WhatsApp channel simultaneously (per-platform adapters).
- **OhemaaContentStudio.php** — Ohemaa drafts daily social posts + daily blog
  articles from real platform data on a rotating 7-topic plan. Drafts only —
  a human approves before anything publishes.
- **SocialInbox.php** — comments/DMs from all platforms in one inbox; Ohemaa
  drafts replies; sensitive topics (refund/fraud/complaint) escalate to a human.
- **NewsCurator.php** — legal news curation: reads only headlines+links from
  permitted feeds, Ohemaa writes ORIGINAL commentary, links back with credit.
  Never reproduces others' text or images.
- **ImagePicker.php** — hero/post images from OUR OWN library first, then
  LICENSED stock (Unsplash/Pexels) with photographer credit. Never scrapes.

Scheduled (routes/console.php):
- Daily 05:45 — draft a journal article (rotating topic plan)
- Daily 06:30 — draft the day's social post
- Every 15 min — publish approved+scheduled posts
- Weekly Tue 07:00 — curated news commentary

Config needed in .env: FB/IG/X/LinkedIn/TikTok/WhatsApp tokens,
UNSPLASH_ACCESS_KEY, PEXELS_API_KEY, NEWS_FEEDS.

NOTE: The full implementation source is documented in the developer handover
brief. This layer was added after the base backend snapshot; if regenerating,
see 6-launch-ops/3-DEVELOPER-HANDOVER-BRIEF.md and the social section.
