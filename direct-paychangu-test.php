<?php
// Direct test of PayChangu API without Laravel

$curl = curl_init();

// Test data
$transactionReference = 'DEP-' . time() . '-1-1234';
$amount = 100000; // MWK 100,000

// Prepare data for PayChangu API
$data = [
    'public_key' => 'PUB-TEST-WYZvmWjgDI2j64SjunLhqNmFvGAJnSl9',
    'tx_ref' => $transactionReference,
    'amount' => $amount,
    'currency' => 'MWK',
    'callback_url' => 'https://1156a11a2790.ngrok-free.app/payment/callback',
    'return_url' => 'https://1156a11a2790.ngrok-free.app/payment/return',
    'email' => 'test@example.com',
    'first_name' => 'Test',
    'last_name' => 'User',
    'phone_number' => '0999123456',
    'country' => 'MW', // Malawi
    'voucher' => '', // Optional
    'network' => '' // Optional
];

curl_setopt_array($curl, [
    CURLOPT_URL => 'https://api.paychangu.com/checkout',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => json_encode($data),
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