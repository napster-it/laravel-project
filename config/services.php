<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'epharma_superadmin' => [
        'name' => env('EPHARMA_SUPERADMIN_NAME', 'Super Admin'),
        'email' => env('EPHARMA_SUPERADMIN_EMAIL'),
        'password' => env('EPHARMA_SUPERADMIN_PASSWORD'),
    ],

    'epharma_admin' => [
        'name' => env('EPHARMA_ADMIN_NAME', 'Admin de test'),
        'email' => env('EPHARMA_ADMIN_EMAIL', 'admin@epharma.test'),
        'password' => env('EPHARMA_ADMIN_PASSWORD'),
    ],

    'epharma_client' => [
        'name' => env('EPHARMA_CLIENT_NAME', 'Client de test'),
        'email' => env('EPHARMA_CLIENT_EMAIL', 'client@epharma.test'),
        'password' => env('EPHARMA_CLIENT_PASSWORD'),
    ],
];
