
$baseUrl = 'http://localhost:8000/api'; // Change this to your actual API URL

// Test data
$testUser = [
    'name' => 'Test User',
    'email' => 'testuser@example.com',
    'password' => 'password123'
];

echo "=== Testing Multilingual API ===\n\n";

// Function to make HTTP requests
function makeRequest($url, $data = null, $headers = []) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge([
        'Content-Type: application/json'
    ], $headers));
    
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

// Test 1: Register user with English language
echo "1. Testing user registration with English language:\n";
$response = makeRequest("$baseUrl/users/register", $testUser, ['Accept-Language: en']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test 2: Try to register same user again with Arabic language (should fail)
echo "2. Testing duplicate registration with Arabic language:\n";
$response = makeRequest("$baseUrl/users/register", $testUser, ['Accept-Language: ar']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test 3: Login with invalid credentials in English
echo "3. Testing invalid login with English language:\n";
$invalidLogin = [
    'email' => 'testuser@example.com',
    'password' => 'wrongpassword'
];
$response = makeRequest("$baseUrl/users/login", $invalidLogin, ['Accept-Language: en']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test 4: Login with invalid credentials in Arabic
echo "4. Testing invalid login with Arabic language:\n";
$response = makeRequest("$baseUrl/users/login", $invalidLogin, ['Accept-Language: ar']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test 5: Validation error with missing fields in English
echo "5. Testing validation error with English language:\n";
$invalidData = [
    'name' => '',
    'email' => 'invalid-email',
    'password' => 'short'
];
$response = makeRequest("$baseUrl/users/register", $invalidData, ['Accept-Language: en']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test 6: Validation error with missing fields in Arabic
echo "6. Testing validation error with Arabic language:\n";
$response = makeRequest("$baseUrl/users/register", $invalidData, ['Accept-Language: ar']);
echo "Status Code: " . $response['code'] . "\n";
echo "Response: " . json_encode($response['body'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

echo "=== Testing Complete ===\n";
echo "Note: Make sure your Laravel server is running on the specified URL\n";
echo "Run: php artisan serve\n";
