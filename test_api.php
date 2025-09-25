<?php

/**
 * Simple test script to verify multi-guard authentication API
 */

$baseUrl = 'http://127.0.0.1:8000/api';

echo "=== Testing Multi-Guard Authentication API ===\n\n";

// Test data for each guard
$testData = [
    'users' => [
        'name' => 'Test User',
        'email' => 'user@example.com',
        'password' => 'password123'
    ],
    'admins' => [
        'name' => 'Test Admin',
        'email' => 'admin@example.com',
        'password' => 'password123'
    ],
    'stores' => [
        'name' => 'Test Store',
        'store_name' => 'My Store',
        'email' => 'store@example.com',
        'password' => 'password123'
    ],
    'deliveries' => [
        'name' => 'Test Delivery',
        'phone' => '+1234567890',
        'email' => 'delivery@example.com',
        'password' => 'password123'
    ]
];

// Function to make HTTP requests
function makeRequest($url, $data = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    if ($data) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => json_decode($response, true)
    ];
}

// Test each guard
foreach ($testData as $guard => $data) {
    echo "Testing {$guard} registration:\n";
    
    $response = makeRequest("{$baseUrl}/{$guard}/register", $data);
    
    echo "Status Code: {$response['code']}\n";
    
    if ($response['code'] === 201) {
        echo "✅ SUCCESS: {$guard} registered successfully\n";
        if (isset($response['body']['data']['token'])) {
            echo "✅ Token generated successfully\n";
        }
    } else {
        $message = isset($response['body']['message']) ? $response['body']['message'] : 'Unknown error';
        echo "❌ FAILED: {$message}\n";
        if (isset($response['body']['errors'])) {
            echo "Errors: " . json_encode($response['body']['errors']) . "\n";
        }
    }
    
    echo "\n";
}

echo "=== Test Complete ===\n";
echo "If all tests show ✅ SUCCESS, your multi-guard API is working correctly!\n";
