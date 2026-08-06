<?php

return [
    'anthropic' => ['key' => env('ANTHROPIC_API_KEY')],
    'google_maps' => ['key' => env('GOOGLE_MAPS_KEY')],
    'ads' => [
        'meta'   => ['ad_account_id' => env('META_AD_ACCOUNT_ID'), 'token' => env('META_ADS_TOKEN')],
        'google' => ['token' => env('GOOGLE_ADS_TOKEN'), 'customer_id' => env('GOOGLE_ADS_CUSTOMER_ID')],
    ],

    'hubtel' => [
        'webhook_secret' => env('HUBTEL_WEBHOOK_SECRET'),
        'webhook_ips'    => env('HUBTEL_WEBHOOK_IPS'),
    ],
];
