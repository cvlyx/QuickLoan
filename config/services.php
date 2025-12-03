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

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | KYC Verification Services
    |--------------------------------------------------------------------------
    */

    'smile_identity' => [
        'partner_id' => env('SMILE_PARTNER_ID'),
        'api_key' => env('SMILE_API_KEY'),
        'environment' => env('SMILE_SID_SERVER', 0), // 0 = sandbox, 1 = production
    ],

    'dojah' => [
        'app_id' => env('DOJAH_APP_ID'),
        'api_key' => env('DOJAH_API_KEY'),
        'public_key' => env('DOJAH_PUBLIC_KEY'),
        'environment' => env('DOJAH_ENVIRONMENT', 'sandbox'), // sandbox or production
    ],

];
