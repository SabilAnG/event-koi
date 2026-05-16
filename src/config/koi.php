<?php

return [
    'app' => [
        'invoice_prefix'      => env('KOI_INVOICE_PREFIX', 'KS'),
        'registration_prefix' => env('KOI_REGISTRATION_PREFIX', 'REG'),
        'qr_prefix'           => env('KOI_QR_PREFIX', 'KOI'),
    ],

    'scoring' => [
        'min_judges_per_class' => env('KOI_MIN_JUDGES', 3),
        'drop_high_low'        => env('KOI_SCORING_DROP_HIGH_LOW', true),
        'tie_breaker'          => env('KOI_TIE_BREAKER', 'oldest_first'),

        'awards' => [
            'Best Body'     => ['score_category_code' => 'BODY'],
            'Best Color'    => ['score_category_code' => 'COLOR'],
            'Best Pattern'  => ['score_category_code' => 'PATTERN'],
            'Best Elegance' => ['score_category_code' => 'ELEG'],
        ],
    ],

    'media' => [
        'contestant_photo_max_kb' => 5120,
        'event_banner_max_kb'     => 5120,
    ],

    'metrics' => [
        // Optional bearer token to protect the /metrics endpoint.
        // Leave empty to allow unauthenticated scrapes (recommended only on private networks).
        'token' => env('METRICS_TOKEN', ''),
    ],
];
