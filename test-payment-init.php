<?php
// Test script to verify payment initialization through ngrok

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://1156a11a2790.ngrok-free.app/payment/init-deposit',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode(['amount' => 100000]),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'X-CSRF-TOKEN: test-token',
        'Accept: application/json'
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