<?php

return [
    'client_id'     => env('HUBTEL_CLIENT_ID'),
    'client_secret' => env('HUBTEL_CLIENT_SECRET'),
    'merchant_id'   => env('HUBTEL_MERCHANT_ACCOUNT'),   // POS Sales / merchant account number
    'checkout_url'  => env('HUBTEL_CHECKOUT_URL', 'https://payproxyapi.hubtel.com/items/initiate'),
    'status_url'    => env('HUBTEL_STATUS_URL', 'https://api-txnstatus.hubtel.com/transactions'),
    'send_money_url'=> env('HUBTEL_SEND_MONEY_URL', 'https://smp.hubtel.com/api/merchants'),
    'callback_url'  => env('APP_URL') . '/webhooks/hubtel',
    'return_url'    => env('APP_URL') . '/checkout/return',
    'cancel_url'    => env('APP_URL') . '/checkout/cancelled',
];
