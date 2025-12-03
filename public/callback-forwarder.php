<?php
// This file forwards callback requests from port 80 to port 8000
// It's a workaround for local development when PayChangu can't access port 8000 directly

// Get the raw POST data
$postData = file_get_contents('php://input');

// Forward the request to the Laravel application running on port 8000
$ch = curl_init();

// Set the URL to forward to (your Laravel app on port 8000)
curl_setopt($ch, CURLOPT_URL, 'http://192.168.230.48:8000/payment/callback');

// Set method to POST
curl_setopt($ch, CURLOPT_POST, true);

// Set the POST data
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);

// Forward headers
$headers = [];
foreach (getallheaders() as $key => $value) {
    $headers[] = "$key: $value";
}
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

// Return the response instead of outputting it
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Get HTTP status code
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Close cURL session
curl_close($ch);

// Set the same HTTP status code
http_response_code($httpCode);

// Output the response
echo $response;
?>