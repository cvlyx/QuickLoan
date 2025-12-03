<?php
// Test script to simulate a PayChangu callback

$data = [
    'tx_ref' => 'DEP-1764230662-1-4632', // This is the reference from your error message
    'status' => 'successful',
    'chargeResponseCode' => '00'
];

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
    ],
];

$context  = stream_context_create($options);
$result = file_get_contents('http://192.168.230.48/payment/callback', false, $context);

echo "Response:\n";
echo $result;
?>