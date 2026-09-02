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


    //  'payhere' => [
    //     'merchant_id' => trim(env('PAYHERE_MERCHANT_ID')),
    //     'merchant_secret' => trim(env('PAYHERE_MERCHANT_SECRET')),
    //     'sandbox' => env('PAYHERE_SANDBOX', true),
    // ],
    'payhere' => [
        'merchant_id' => env('PAYHERE_MERCHANT_ID'),
        'merchant_secret' => env('PAYHERE_MERCHANT_SECRET'),
        'sandbox' => env('PAYHERE_SANDBOX', true),
        'notify_url' => env('PAYHERE_NOTIFY_URL'),
        
    ],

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

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
    ],

    'cybersource' => [
        'secret_key' => env('CYBERSOURCE_SECRET_KEY'),
        'access_key' => env('CYBERSOURCE_ACCESS_KEY'),
        'profile_id' => env('CYBERSOURCE_PROFILE_ID'),
        'environment' => env('CYBERSOURCE_ENVIRONMENT', 'sandbox'),

        ],

    'sms_lenz' => [
        'user_id' => env('SMS_LENZ_USER_ID'),
        'api_key' => env('SMS_LENZ_API_KEY'),
        'sender_id' => env('SMS_LENZ_SENDER_ID'),
        'enabled' => env('SMS_LENZ_ENABLED', false),
    ],

];
