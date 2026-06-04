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

    'esp32_camera' => [
        'ip' => env('ESP32_CAMERA_IP', null),
        'port' => env('ESP32_CAMERA_PORT', 81),
        // partial: alarm jika missing_count >= threshold
        // all_incomplete: alarm jika missing_count >= required_count
        'alarm_mode' => env('ESP32_ALARM_MODE', 'partial'),
        'alarm_missing_threshold' => env('ESP32_ALARM_MISSING_THRESHOLD', 2),
        'alarm_required_count' => env('ESP32_ALARM_REQUIRED_COUNT', 5),
    ],

    'cameras' => [
        'frame1' => [
            'name' => 'Frame 1 - Helm, Rompi, Sepatu, Masker',
            'ip' => env('CAMERA_FRAME1_IP', '192.168.1.100'),
            'port' => env('CAMERA_FRAME1_PORT', 81),
            'enabled' => env('CAMERA_FRAME1_ENABLED', true),
        ],
        'frame2' => [
            'name' => 'Frame 2 - Earmuff',
            'ip' => env('CAMERA_FRAME2_IP', '10.116.153.54'),
            'port' => env('CAMERA_FRAME2_PORT', 81),
            'enabled' => env('CAMERA_FRAME2_ENABLED', true),
        ],
    ],

    'yolo_server' => [
        'url' => env('YOLO_SERVER_URL', 'http://127.0.0.1:8001'),
    ],

];
