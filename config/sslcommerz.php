<?php

$mode = strtolower((string) env('SSLCOMMERZ_MODE', 'sandbox'));
if (! in_array($mode, ['sandbox', 'live'], true)) {
    $mode = 'sandbox';
}

$baseUrl = $mode === 'live'
    ? 'https://securepay.sslcommerz.com'
    : 'https://sandbox.sslcommerz.com';

return [
    'mode' => $mode,
    'store_id' => env('SSLCOMMERZ_STORE_ID'),
    'store_password' => env('SSLCOMMERZ_STORE_PASSWORD'),
    'session_url' => env('SSLCOMMERZ_SESSION_URL', $baseUrl.'/gwprocess/v4/api.php'),
    'validation_url' => env(
        'SSLCOMMERZ_VALIDATION_URL',
        $baseUrl.'/validator/api/validationserverAPI.php'
    ),
    'currency' => 'BDT',
    'min_amount' => (float) env('SSLCOMMERZ_MIN_AMOUNT', 1),
    'max_amount' => (float) env('SSLCOMMERZ_MAX_AMOUNT', 1000000),
];
