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

    'simrs' => [
        'jadwal_url' => env('SIMRS_JADWAL_API_URL', 'https://apirstjokro.purworejokab.go.id/gos2_plus/web/rsudapi/daftar-umum/list-jadwal'),
    ],

    'library_pdf_proxy' => [
        'allowed_hosts' => array_values(array_filter(array_map(
            static fn (string $host): string => strtolower(trim($host)),
            explode(',', env(
                'LIBRARY_PDF_ALLOWED_HOSTS',
                'drive.google.com,drive.usercontent.google.com,.googleusercontent.com,apirstjokro.purworejokab.go.id'
            ))
        ))),
        'max_bytes' => 25 * 1024 * 1024,
    ],

    'siputri' => [
        'preview_allowed_hosts' => array_values(array_filter(array_map(
            static fn (string $host): string => strtolower(trim($host)),
            explode(',', env('SIPUTRI_PREVIEW_ALLOWED_HOSTS', 'drive.google.com,docs.google.com'))
        ))),
    ],

];
