@extends('layouts.app')
@section('title', 'Security Policy — Okatakyie')
@section('content')
<div class="wrap" style="max-width:760px;margin:40px auto">
<h1 style="font-family:var(--disp)">Security Policy & Responsible Disclosure</h1>

<h2>Reporting a vulnerability</h2>
<p>Email <b>security@okatakyie.com</b> (or WhatsApp +233 24 916 5757). Include steps to
reproduce, affected URLs, and impact. We acknowledge within 3 business days.</p>

<h2>Our commitment</h2>
<p>We investigate every good-faith report, keep you updated, credit you on our
acknowledgments page if you wish, and will not pursue legal action against researchers
who respect user privacy, avoid data destruction, and give us reasonable time to remediate.</p>

<h2>In scope</h2>
<p>okatakyie.com and its subdomains; the mobile web app; authentication, escrow, payout,
and KYC handling. High-priority classes: authorization/IDOR, payment tampering, KYC data
exposure, account takeover, webhook forgery.</p>

<h2>Out of scope / please don't</h2>
<p>No testing against real user data, no denial-of-service, no social engineering of our
staff or vendors, no physical attacks, no automated scanning that degrades service. Use
test accounts only. Never access, modify, or exfiltrate another person's data — demonstrate
the flaw minimally and stop.</p>

<h2>Safe harbor</h2>
<p>Good-faith research consistent with this policy is authorized; we consider it lawful and
will not report you or sue you. If in doubt, ask first at security@okatakyie.com.</p>
</div>
@endsection
