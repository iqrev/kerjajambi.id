<?php

return [
    'app' => [
        'version' => env('APP_VERSION', '1.1.1'),
    ],

    'ai' => [
        'enabled' => (bool) env('AI_FEATURE_ENABLED', false),
        'provider' => env('AI_PROVIDER', 'gemini'),
        'fallback_provider' => env('AI_FALLBACK_PROVIDER'),
        'api_key' => env('AI_API_KEY'),
        'model' => env('AI_MODEL'),
        'timeout' => (int) env('AI_TIMEOUT', 60),
        'max_retries' => (int) env('AI_MAX_RETRIES', 2),
    ],

    'payment' => [
        'provider' => env('PAYMENT_PROVIDER', 'midtrans'),
        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY'),
            'client_key' => env('MIDTRANS_CLIENT_KEY'),
            'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        ],
        'xendit' => [
            'secret_key' => env('XENDIT_SECRET_KEY'),
            'callback_token' => env('XENDIT_CALLBACK_TOKEN'),
        ],
        'tripay' => [
            'api_key' => env('TRIPAY_API_KEY'),
            'private_key' => env('TRIPAY_PRIVATE_KEY'),
            'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
            'is_production' => (bool) env('TRIPAY_IS_PRODUCTION', false),
        ],
    ],

    'cv' => [
        'enabled' => (bool) env('CV_FEATURE_ENABLED', false),
        'price' => (int) env('CV_PRICE', 15000),
        'download_expiry_hours' => (int) env('CV_DOWNLOAD_EXPIRY', 24),
        'retention_hours' => (int) env('CV_RETENTION_HOURS', 24),
        'max_upload_kb' => 2048,
    ],

    'upload' => [
        'poster_max_kb' => 3072,
        'logo_max_kb' => 2048,
    ],

    'rate_limits' => [
        'report_per_hour' => 5,
        'message_per_10min' => 5,
        'employer_post_per_hour' => 5,
    ],

    'ecosystem' => [
        'websitejambi_url' => env('ECOSYSTEM_WEBSITEJAMBI_URL', 'https://websitejambi.com'),
        'amerta_url' => env('ECOSYSTEM_AMERTA_URL', 'https://instagram.com/amertaphotography'),
        'manokos_url' => env('ECOSYSTEM_MANOKOS_URL', 'https://manokos.com'),
    ],
];
