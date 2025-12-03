<?php
// Test script to simulate the deposit process

require_once 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

// Load Laravel configuration
$config = include 'config/paychangu.php';

$client = new Client();

try {
    // Simulate creating a transaction and calling PayChangu API
    $transactionReference = 'DEP-' . time() . '-1-1234';
    $amount = 100000; // MWK 100,000
    
    // For testing purposes, let's use a publicly accessible callback URL
    // In production, you would use your actual domain
    $callbackUrl = 'https://httpbin.org/post'; // This is a test service that echoes back requests
    $returnUrl = 'https://httpbin.org/get'; // This is a test service that echoes back requests
    
    // Prepare data for PayChangu API
    $data = [
        'public_key' => $config['public_key'],
        'tx_ref' => $transactionReference,
        'amount' => $amount,
        'currency' => $config['currency'],
        'callback_url' => $callbackUrl,
        'return_url' => $returnUrl,
        'email' => 'test@example.com',
        'first_name' => 'Test',
        'last_name' => 'User',
        'phone_number' => '0999123456',
        'country' => 'MW', // Malawi
        'voucher' => '', // Optional
        'network' => '' // Optional
    ];
    
    echo "Sending request to PayChangu API...\n";
    echo "Callback URL: " . $callbackUrl . "\n";
    echo "Return URL: " . $returnUrl . "\n";
    
    // Call PayChangu API to initiate payment
    $response = $client->post($config['api_url'] . '/checkout', [
        'json' => $data,
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
            'Content-Type' => 'application/json',
        ],
        'timeout' => 30
    ]);
    
    $responseData = json_decode($response->getBody(), true);
    
    echo "PayChangu API Response Status: " . $response->getStatusCode() . "\n";
    echo "Response Data: " . json_encode($responseData, JSON_PRETTY_PRINT) . "\n";
    
    if (isset($responseData['success']) && $responseData['success']) {
        echo "\nSUCCESS: Payment initialization successful!\n";
        echo "Checkout URL: " . $responseData['data']['checkout_url'] . "\n";
    } else {
        echo "\nERROR: Payment initialization failed!\n";
        echo "Message: " . ($responseData['message'] ?? 'Unknown error') . "\n";
    }
} catch (RequestException $e) {
    echo "PayChangu API Request Error: " . $e->getMessage() . "\n";
    
    if ($e->hasResponse()) {
        $response = $e->getResponse();
        echo "Status Code: " . $response->getStatusCode() . "\n";
        echo "Response Body: " . $response->getBody() . "\n";
    }
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage() . "\n";
}
?>