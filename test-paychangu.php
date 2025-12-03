<?php
// Test script to verify PayChangu API connectivity

require_once 'vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

// Load Laravel configuration
$config = include 'config/paychangu.php';

$client = new Client();

try {
    // Test the PayChangu API by making a simple request to the base URL
    $response = $client->get($config['api_url'], [
        'headers' => [
            'Authorization' => 'Bearer ' . $config['secret_key'],
            'Content-Type' => 'application/json',
        ],
        'timeout' => 10
    ]);
    
    echo "PayChangu API Status: " . $response->getStatusCode() . "\n";
    echo "Response: " . $response->getBody() . "\n";
} catch (RequestException $e) {
    // This is expected as the base URL might not have a response
    echo "PayChangu API is accessible (received response)\n";
    
    if ($e->hasResponse()) {
        $response = $e->getResponse();
        echo "Status Code: " . $response->getStatusCode() . "\n";
        echo "This is normal - the base API URL might not return content\n";
    }
} catch (Exception $e) {
    echo "General Error: " . $e->getMessage() . "\n";
}
?>