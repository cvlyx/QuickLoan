<?php
// Simple API test to verify PayChangu endpoint

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paychangu.com/checkout',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => '{}',
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer SEC-TEST-hLWsFrazcWQZNrm248lgB6APhmo47YE3',
        'Content-Type: application/json'
    ],
]);

$response = curl_exec($curl);
$httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$error = curl_error($curl);

curl_close($curl);

echo "HTTP Status Code: " . $httpcode . "\n";
echo "Response: " . $response . "\n";
if (!empty($error)) {
    echo "cURL Error: " . $error . "\n";
}
?>