<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS, etc. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for WhatsApp notifications via third-party service
    |
    */

    'whatsapp' => [
        'endpoint' => env('WHATSAPP_API_URL', 'https://api.whatsapp.com/v1/messages'),
        'token' => env('WHATSAPP_API_TOKEN'),
        'timeout' => env('WHATSAPP_TIMEOUT', 30),
        'retry_attempts' => env('WHATSAPP_RETRY_ATTEMPTS', 3),
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Maps Service Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for Google Maps API for location services
    |
    */

    'google_maps' => [
        'api_key' => env('GOOGLE_MAPS_API_KEY'),
        'geocoding_endpoint' => 'https://maps.googleapis.com/maps/api/geocode/json',
        'directions_endpoint' => 'https://maps.googleapis.com/maps/api/directions/json',
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for payment processing services
    |
    */

    'payment' => [
        'khalti' => [
            'merchant_id' => env('KHALTI_MERCHANT_ID'),
            'secret_key' => env('KHALTI_SECRET_KEY'),
            'test_mode' => env('KHALTI_TEST_MODE', true),
            'endpoint' => env('KHALTI_TEST_MODE', true) 
                ? 'https://a.khalti.com/api/v2/' 
                : 'https://khalti.com/api/v2/',
        ],
        'esewa' => [
            'merchant_code' => env('ESEWA_MERCHANT_CODE'),
            'secret_key' => env('ESEWA_SECRET_KEY'),
            'test_mode' => env('ESEWA_TEST_MODE', true),
        ],
    ],
];
