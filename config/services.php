<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    // ... other services
    
    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'currency' => env('STRIPE_CURRENCY', 'usd'),
    ],

        'notchpay' => [
        'secret_key' => env('NOTCHPAY_SECRET_KEY'),
        'public_key' => env('NOTCHPAY_PUBLIC_KEY'),
        'currency' => env('NOTCHPAY_CURRENCY', 'XAF'),
        'callback_url' => env('NOTCHPAY_CALLBACK_URL'),
        'webhook_url' => env('NOTCHPAY_WEBHOOK_URL'),
        'channels' => env('NOTCHPAY_CHANNELS', 'cm.mobile,cm.card'),
        'test_mode' => env('NOTCHPAY_TEST_MODE', true),
        'base_url' => env('NOTCHPAY_BASE_URL', 'https://api.notchpay.co'),
        ],

];
