<?php

return [
    // Escrow: hours after delivered_at before automatic release to the vendor. 72h = 3 days.
    'escrow_hours' => (int) env('ESCROW_HOURS', 72),

    // Default platform commission in basis points (2000 = 20%). Vendor keeps the remainder.
    // Overridable per vendor/category via the commission_rules table.
    'commission_bps' => (int) env('COMMISSION_BPS', 2000),

    // One-time vendor registration fee in pesewas (30000 = GH₵300).
    'vendor_registration_fee_pesewas' => (int) env('VENDOR_FEE_PESEWAS', 30000),

    // Founding-vendor programme: the first N vendors register free (fee auto-reinstates after).
    'founding_vendor_limit' => (int) env('FOUNDING_VENDOR_LIMIT', 50),

    // Introductory commission: this rate applies until the platform completes
    // `intro_purchase_threshold` released orders, then the standard rate takes over.
    'commission_bps_intro'      => (int) env('COMMISSION_BPS_INTRO', 1000), // 10%
    'intro_purchase_threshold'  => (int) env('INTRO_PURCHASE_THRESHOLD', 500),

    // Delivery: platform's cut of every delivery fee (rider keeps the remainder).
    'delivery_platform_bps' => (int) env('DELIVERY_PLATFORM_BPS', 2000),

    // Rider dispatch: expanding search radii in km, and minutes before admin alert.
    'dispatch_radii_km' => [3, 7, 15],
    'dispatch_timeout_minutes' => 10,

    'min_withdrawal_pesewas' => 2000, // GH₵20

    // Regulatory float lever: when true, each escrow release immediately queues a
    // MoMo payout of the vendor's cut instead of parking it in a wallet balance.
    // Minimizes stored-value held on-platform — flip per counsel's BoG advice.
    'auto_payout_on_release' => env('AUTO_PAYOUT_ON_RELEASE', false),
];
