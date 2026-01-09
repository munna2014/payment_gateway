<?php

return [
    'merchant_id' => env('PHONEPE_MERCHANT_ID', 'PGTESTPAYUAT'),
    'salt_key' => env('PHONEPE_SALT_KEY', '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399'),
    'salt_index' => env('PHONEPE_SALT_INDEX', 1),
    'env' => env('PHONEPE_ENV', 'sandbox'),
    
    'urls' => [
        'sandbox' => 'https://api-preprod.phonepe.com/apis/pg-sandbox',
        'production' => 'https://api.phonepe.com/apis/hermes'
    ]
];