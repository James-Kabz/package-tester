<?php

return [
    'consumer_key' => env('MPESA_CONSUMER_KEY'),
    'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
    'base_url' => env('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke'),
    'short_code' => env('MPESA_SHORT_CODE'),
    'passkey' => env('MPESA_PASSKEY'),
];
