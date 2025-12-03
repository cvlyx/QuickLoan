<?php
// Simple PHP script to test if the user is authenticated and can access the deposit page

// Initialize cURL session
$ch = curl_init();

// First, login using the test token
$cookieFile = tempnam(sys_get_temp_dir(), 'cookies');
curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

// Login using the test token
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/test-login/MhtxH52EcbuB39gcs8u6dDBQdt7xFQgy');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "Login response HTTP code: " . $httpCode . "\n";

// Check if user is authenticated and can access deposit page
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8000/test/deposit-auth-check');
curl_setopt($ch, CURLOPT_HTTPGET, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "Deposit auth check response HTTP code: " . $httpCode . "\n";
echo "Deposit auth check response body: " . $response . "\n";

// Close cURL session
curl_close($ch);

// Clean up cookie file
unlink($cookieFile);
?>