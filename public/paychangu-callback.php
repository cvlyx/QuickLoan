<?php
// This script forwards PayChangu callbacks to the Laravel application running on port 8000

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log the incoming request for debugging
file_put_contents('callback-log.txt', date('Y-m-d H:i:s') . " - Callback received\n", FILE_APPEND);

// Get the raw POST data
$postData = file_get_contents('php://input');

// Log the raw data
file_put_contents('callback-log.txt', "POST Data: " . $postData . "\n", FILE_APPEND);

// Forward the request to the Laravel application running on port 8000
$ch = curl_init();

// Set the URL to forward to (your Laravel app on port 8000)
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/payment/callback');

// Set method to POST
curl_setopt($ch, CURLOPT_POST, true);

// Set the POST data
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

// Forward headers
$headers = [];
foreach (getallheaders() as $key => $value) {
    $headers[] = "$key: $value";
    file_put_contents('callback-log.txt', "Header: $key: $value\n", FILE_APPEND);
}
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Return the response instead of outputting it
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Get HTTP status code
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Log the response
file_put_contents('callback-log.txt', "Response Code: " . $httpCode . "\n", FILE_APPEND);
file_put_contents('callback-log.txt', "Response: " . $response . "\n---\n", FILE_APPEND);

// Close cURL session
curl_close($ch);

// Set the same HTTP status code
http_response_code($httpCode);

// Output the response
echo $response;
?>