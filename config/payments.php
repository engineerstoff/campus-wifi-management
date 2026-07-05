<?php

return [
    'gateways' => [
        'mtn_momo' => [
            'enabled' => env('MTN_MOMO_ENABLED', false),
            'api_key' => env('MTN_MOMO_API_KEY'),
            'api_user' => env('MTN_MOMO_API_USER'),
            'environment' => env('MTN_MOMO_ENV', 'sandbox'),
            'collection_primary_key' => env('MTN_MOMO_COLLECTION_PRIMARY_KEY'),
            'collection_secondary_key' => env('MTN_MOMO_COLLECTION_SECONDARY_KEY'),
            'api_base_url' => env('MTN_MOMO_API_BASE_URL', 'https://sandbox.momodeveloper.mtn.com'),
            'callback_url' => env('MTN_MOMO_CALLBACK_URL', 'http://localhost/api/payments/mtn/callback'),
        ],

        'vodafone_cash' => [
            'enabled' => env('VODAFONE_CASH_ENABLED', false),
            'api_key' => env('VODAFONE_CASH_API_KEY'),
            'api_secret' => env('VODAFONE_CASH_API_SECRET'),
            'merchant_id' => env('VODAFONE_CASH_MERCHANT_ID'),
            'environment' => env('VODAFONE_CASH_ENV', 'sandbox'),
            'api_base_url' => env('VODAFONE_CASH_API_BASE_URL', 'https://sandbox.vodafone.com.gh/vcash'),
            'callback_url' => env('VODAFONE_CASH_CALLBACK_URL', 'http://localhost/api/payments/vodafone/callback'),
        ],

        'airtel_tigo' => [
            'enabled' => env('AIRTEL_TIGO_ENABLED', false),
            'api_key' => env('AIRTEL_TIGO_API_KEY'),
            'api_secret' => env('AIRTEL_TIGO_API_SECRET'),
            'merchant_id' => env('AIRTEL_TIGO_MERCHANT_ID'),
            'environment' => env('AIRTEL_TIGO_ENV', 'sandbox'),
            'api_base_url' => env('AIRTEL_TIGO_API_BASE_URL', 'https://sandbox.airteltigo.com.gh/money'),
            'callback_url' => env('AIRTEL_TIGO_CALLBACK_URL', 'http://localhost/api/payments/airtel/callback'),
        ],
    ],

    'default' => env('PAYMENT_DEFAULT_GATEWAY', 'mtn_momo'),

    'currency' => env('PAYMENT_CURRENCY', 'GHS'),

    'tax_rate' => env('PAYMENT_TAX_RATE', 0.15),
];
