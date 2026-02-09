<?php

declare(strict_types=1);

return [
    'api_url' => env('EXCHANGE_RATE_API_URL', 'https://api.exchangerate.host/latest'),
    'cache_ttl_seconds' => (int) env('EXCHANGE_RATE_CACHE_TTL', 3600),
    'fallback' => [
        'eur_try' => (float) env('EXCHANGE_RATE_EUR_TRY', 35.0),
        'gbp_try' => (float) env('EXCHANGE_RATE_GBP_TRY', 41.0),
    ],
];
