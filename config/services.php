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

    // VdoCipher — secure DRM video hosting. https://www.vdocipher.com/docs/swagger/
    'vdocipher' => [
        'api_secret' => env('VDOCIPHER_API_SECRET'),
        'video_id' => env('VDOCIPHER_VIDEO_ID', 'a69b203eb0fe4c5196ecf06e6261c66c'),
        // Dynamic watermark text overlaid on playback (deters screenshots/recording). Empty = off.
        'watermark' => env('VDOCIPHER_WATERMARK', 'Bodhira.ai'),
    ],

];
