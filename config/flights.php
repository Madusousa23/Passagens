<?php

return [
    // fake = preços simulados (desenvolvimento) | travelpayouts = Data API real
    'provider' => env('FLIGHTS_PROVIDER', 'fake'),

    'default_currency' => 'BRL',

    // Anti-spam: só reavisa se o preço cair >= min_drop_percent
    // desde o último aviso, ou se passarem renotify_hours.
    'renotify_hours' => (int) env('FLIGHTS_RENOTIFY_HOURS', 72),
    'min_drop_percent' => 3,

    'max_active_alerts_per_email' => 5,
    'max_window_days' => 92,

    'travelpayouts' => [
        'token' => env('TRAVELPAYOUTS_TOKEN'),
        'base_url' => 'https://api.travelpayouts.com',
    ],
];
