<?php

return [
    'supported_locales' => ['en', 'id'],
    'default_locale' => env('APP_LOCALE', 'en'),
    'usd_to_idr_rate' => (float) env('USD_TO_IDR_RATE', 16000),
];
