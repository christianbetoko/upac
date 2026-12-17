<?php

return [

    // Assistant du site (chatbot). Sans clé API : mode simple (FAQ, filières, pages).
    'chatbot' => [
        'enabled' => env('CHATBOT_ENABLED', true),
        'name' => env('CHATBOT_NAME', 'William'),
        'api_key' => env('ANTHROPIC_API_KEY'),
        'model' => env('CHATBOT_MODEL', 'claude-opus-5-5'),
        'max_per_hour' => (int) env('CHATBOT_MAX_PER_HOUR', 30),
    ],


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

    'flexpay' => [
        'token' => env('FLEXPAY_TOKEN'),
        'merchant' => env('FLEXPAY_MERCHANT', 'UPAC'),
        // Frais d'inscription payables avec le dossier d'admission
        'admission_fee' => env('FLEXPAY_ADMISSION_FEE', 50),
        'admission_currency' => env('FLEXPAY_ADMISSION_CURRENCY', 'USD'),
    ],

];
