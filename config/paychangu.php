<?php

return [
    // API Keys - Use environment variables
    'public_key' => env('PAYCHANGU_PUBLIC_KEY'),
    'secret_key' => env('PAYCHANGU_SECRET_KEY'),
    
    // API Configuration
    'api_url' => 'https://api.paychangu.com',
    'mode' => env('PAYCHANGU_MODE', 'test'), // 'test' or 'live'
    
    // Currency
    'currency' => 'MWK',
    
    // URLs - Must be HTTPS for live mode
    // For development, we need to ensure the callback URL is accessible from external services
    'callback_url' => env('PAYCHANGU_CALLBACK_URL', env('APP_URL') . '/payment/callback'),
    'return_url' => env('PAYCHANGU_RETURN_URL', env('APP_URL') . '/payment/return'),
    
    // Webhook Secret for signature validation
    'webhook_secret' => env('PAYCHANGU_WEBHOOK_SECRET'),
    
    // Minimum amounts
    'min_deposit' => 10000, // MWK 10,000
    'min_withdrawal' => 5000, // MWK 5,000
    
    // Transaction fees (adjust based on PayChangu's fee structure)
    'deposit_fee_percent' => 0, // No fee for deposits
    'withdrawal_fee_percent' => 2.5, // 2.5% withdrawal fee
    'withdrawal_fee_min' => 500, // Minimum MWK 500 fee
];