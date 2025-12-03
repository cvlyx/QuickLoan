<?php
// Simple PHP script to test the deposit functionality with proper authentication and debugging

// Initialize cURL session
$ch = curl_init();

// First, login using the test token
$cookieFile = tempnam(sys_get_temp_dir(), 'cookies');
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

// Login using the test token
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/test-login/MhtxH52EcbuB39gcs8u6dDBQdt7xFQgy');
$response = curl_exec($ch);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $header_size);
$body = substr($response, $header_size);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "Login response HTTP code: " . $httpCode . "\n";
echo "Login response headers: " . $header . "\n";

// Now get the deposit page to extract the CSRF token
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/payment/deposit');
curl_setopt($ch, CURLOPT_HTTPGET, true);
curl_setopt($ch, CURLOPT_POST, false);
curl_setopt($ch, CURLOPT_POSTFIELDS, null);

$response = curl_exec($ch);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $header_size);
$body = substr($response, $header_size);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// Extract CSRF token from the deposit page
preg_match('/<meta name="csrf-token" content="([^"]+)"/', $body, $matches);
$depositCsrfToken = $matches[1] ?? '';

echo "Deposit page HTTP code: " . $httpCode . "\n";
echo "Deposit CSRF token: " . $depositCsrfToken . "\n";

// Now make the deposit request with debugging
$data = json_encode(['amount' => 100000]);
echo "Sending data: " . $data . "\n";

curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/payment/init-deposit');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json',
    'X-CSRF-TOKEN: ' . $depositCsrfToken,
    'X-Requested-With: XMLHttpRequest'
]);

$response = curl_exec($ch);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $header_size);
$body = substr($response, $header_size);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "Deposit response HTTP code: " . $httpCode . "\n";
echo "Deposit response headers: " . $header . "\n";
echo "Deposit response body: " . $body . "\n";

// Close cURL session
curl_close($ch);

// Clean up cookie file
unlink($cookieFile);
?>