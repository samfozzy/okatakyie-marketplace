<?php

namespace Database\Seeders;

use App\Models\AdSlot;
use App\Models\Category;
use App\Models\CommissionRule;
use App\Models\DeliveryRate;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MarketplaceSeeder extends Seeder
{
    public function run(): void
    {
        // Launch delivery rates — Yango-benchmarked, rider-solvent (see PricingService
        // cost model). Rider's 80% of per_km beats deadhead-adjusted operating cost
        // on every vehicle; minimum fares protect short hops. Admin-editable.
        foreach ([
            ['motorbike',  1000, 200, 1800],   // GH₵10 base + GH₵2.00/km, min GH₵18
            ['pickup',     3000, 450, 6000],   // GH₵30 base + GH₵4.50/km, min GH₵60
            ['truck',      9000, 850, 15000],  // GH₵90 base + GH₵8.50/km, min GH₵150
        ] as [$vehicle, $base, $perKm, $minFare]) {
            DeliveryRate::updateOrCreate(['vehicle_type' => $vehicle],
                ['base_pesewas' => $base, 'per_km_pesewas' => $perKm,
                 'min_fare_pesewas' => $minFare, 'wait_per_min_pesewas' => 30, 'free_wait_minutes' => 5]);
        }

        // Inter-city corridors: flat consolidated rates, 1–3 days (admin-editable).
        foreach ([
            ['Kumasi', 'Accra',    4500,  7500, 15000, 1, 2],
            ['Accra',  'Kumasi',   4500,  7500, 15000, 1, 2],
            ['Accra',  'Takoradi', 5000,  8500, 16000, 1, 2],
            ['Accra',  'Tamale',   7500, 12000, 24000, 2, 3],
            ['Kumasi', 'Tamale',   6000, 10000, 20000, 1, 3],
            ['Accra',  'Cape Coast', 4000, 7000, 14000, 1, 2],
            ['Accra',  'Ho',       4500,  7500, 15000, 1, 2],
        ] as [$o, $d, $sm, $lg, $bk, $min, $max]) {
            \App\Models\IntercityRate::updateOrCreate(
                ['origin_city' => $o, 'destination_city' => $d],
                ['small_pesewas' => $sm, 'large_pesewas' => $lg, 'bulky_pesewas' => $bk,
                 'eta_days_min' => $min, 'eta_days_max' => $max]);
        }

        CommissionRule::firstOrCreate(['scope' => 'global'], ['rate_bps' => 2000]); // 20%

        // Category tree (blueprint §11) with design-system glow colors.
        foreach ([
            ['Fashion & Clothing', '#E91E8C'], ['Jewelry & Accessories', '#2979FF'],
            ['Home & Living', '#FF7A00'], ['Beauty & Personal Care', '#D2A442'],
            ['Food & Beverages', '#00C853'], ['Art & Collectibles', '#E91E8C'],
            ['Craft Supplies', '#B388FF'], ['Musical Instruments', '#FF7A00'],
            ['Books & Media', '#2979FF'], ['Electronics & Gadgets', '#B388FF'],
            ['Furniture', '#FF7A00'], ['Kids & Baby', '#00C853'],
            ['Weddings & Events', '#D2A442'], ['Agriculture & Garden', '#00C853'],
        ] as $i => [$name, $glow]) {
            Category::firstOrCreate(['slug' => Str::slug($name)],
                ['name' => $name, 'glow_color' => $glow, 'sort' => $i]);
        }

        // Homepage ad slots — created dormant, activated from the Admin panel.
        foreach ([['A1', 'homepage_top'], ['A2', 'homepage_bottom'], ['N1', 'homepage_grid_native']] as [$code, $loc]) {
            AdSlot::firstOrCreate(['code' => $code], ['location' => $loc, 'is_active' => false]);
        }

        // Legal pages as editable CMS stubs (final text: lawyer-reviewed drafts, Phase 6).
        foreach ([
            'terms-customers'   => 'Customer Terms & Conditions',
            'vendor-agreement'  => 'Vendor Agreement',
            'rider-agreement'   => 'Rider Agreement',
            'privacy-policy'    => 'Privacy Policy',
            'delivery-returns'  => 'Delivery & Returns Policy',
            'international-shipping' => 'International Shipping & Customs',
            'how-escrow-protects-you' => 'How Escrow Protects You',
        ] as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'body' => "<h1>{$title}</h1><p>Draft — edit in Admin › CMS.</p>"]);
        }


        // International courier rates — conservative ESTIMATES, admin-editable.
        // Carriers publish no flat tables (all pricing is quote-tool based), so these
        // MUST be trued against live MyDHL+/FedEx quotes before international checkout
        // opens (BLOCKING checklist item). Quotes bill CHARGEABLE weight:
        // max(actual_kg, L*W*H/5000) — decisive for light-but-large crafts.
        // per_extra_kg on the top tier extends quotes beyond 5 kg instead of failing.
        foreach ([
            // carrier, zone, max_kg, price, per_extra_kg, eta_min, eta_max
            ['dhl', 'UK/Europe',      2,  98000,     0, 3, 6], ['dhl', 'UK/Europe',      5, 175000, 16000, 3, 6],
            ['dhl', 'North America',  2, 115000,     0, 4, 7], ['dhl', 'North America',  5, 205000, 19000, 4, 7],
            ['dhl', 'China',          2, 105000,     0, 4, 8], ['dhl', 'China',          5, 190000, 17500, 4, 8],
            ['dhl', 'West Africa',    2,  52000,     0, 2, 5], ['dhl', 'West Africa',    5,  92000,  9500, 2, 5],
            ['dhl', 'Rest of World',  2, 125000,     0, 5, 9], ['dhl', 'Rest of World',  5, 225000, 21000, 5, 9],
            ['fedex', 'UK/Europe',     2, 102000,    0, 3, 6], ['fedex', 'UK/Europe',     5, 182000, 16500, 3, 6],
            ['fedex', 'North America', 2, 119000,    0, 4, 7], ['fedex', 'North America', 5, 212000, 19500, 4, 7],
            ['fedex', 'China',         2, 109000,    0, 4, 8], ['fedex', 'China',         5, 196000, 18000, 4, 8],
            ['fedex', 'Rest of World', 2, 129000,    0, 5, 9], ['fedex', 'Rest of World', 5, 232000, 21500, 5, 9],
            // SF Express consolidated air, Ghana->China only: far cheaper, slower.
            ['sf_express', 'China',    2,  31000,    0, 8, 15], ['sf_express', 'China',   5,  73000, 14000, 8, 15],
        ] as [$carrier, $zone, $maxKg, $price, $extraKg, $etaMin, $etaMax]) {
            \App\Models\CourierRate::updateOrCreate(
                ['carrier' => $carrier, 'zone' => $zone, 'max_kg' => $maxKg],
                ['price_pesewas' => $price, 'per_extra_kg_pesewas' => $extraKg,
                 'eta_days_min' => $etaMin, 'eta_days_max' => $etaMax]);
        }


        // International display currencies (rates refreshed daily by finance:update-fx).
        foreach ([
            ['USD', '$', 'US Dollar', 0.081], ['GBP', '£', 'British Pound', 0.063],
            ['EUR', '€', 'Euro', 0.074], ['CNY', '¥', 'Chinese Yuan', 0.58],
        ] as [$code, $symbol, $name, $rate]) {
            \App\Models\Currency::updateOrCreate(['code' => $code],
                ['symbol' => $symbol, 'name' => $name, 'rate_per_ghs' => $rate]);
        }

        Setting::updateOrCreate(['key' => 'escrow_hours'], ['value' => '72']);
        Setting::updateOrCreate(['key' => 'vendor_fee_pesewas'], ['value' => '30000']);
        Setting::updateOrCreate(['key' => 'welcome_popup_enabled'], ['value' => '1']);
        Setting::updateOrCreate(['key' => 'category_min_products'], ['value' => '15']);
        Setting::updateOrCreate(['key' => 'whatsapp_support_number'], ['value' => '+233249165757']);
        Setting::updateOrCreate(['key' => 'whatsapp_support_number_2'], ['value' => '+233508494941']);
        // Platform email directory (rendered in footers, contact pages, and emails)
        foreach ([
            'email_support' => 'support@okatakyie.com',   'email_disputes' => 'disputes@okatakyie.com',
            'email_vendors' => 'vendors@okatakyie.com',   'email_riders'   => 'riders@okatakyie.com',
            'email_orders'  => 'orders@okatakyie.com',    'email_noreply'  => 'noreply@okatakyie.com',
            'email_finance' => 'finance@okatakyie.com',   'email_legal'    => 'legal@okatakyie.com',
            'email_privacy' => 'privacy@okatakyie.com',   'email_stories'  => 'stories@okatakyie.com',
            'email_partners'=> 'partners@okatakyie.com',  'email_press'    => 'press@okatakyie.com',
            'email_admin'   => 'admin@okatakyie.com',
            'email_security' => 'security@okatakyie.com',
        ] as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Setting::updateOrCreate(['key' => 'developer_credit'], ['value' => 'StackVerdict (+233 249 165757)']);
        Setting::updateOrCreate(['key' => 'company_address'],
            ['value' => 'HSE21, 2nd Avenue, Community 18 Junction, Spintex Road, Accra-Ghana']);
        Setting::updateOrCreate(['key' => 'social_tiktok'], ['value' => 'https://tiktok.com/@okatakyie']);
        Setting::updateOrCreate(['key' => 'social_instagram'], ['value' => 'https://instagram.com/okatakyie']);
        Setting::updateOrCreate(['key' => 'social_youtube'], ['value' => 'https://youtube.com/@okatakyie']);
    }
}
