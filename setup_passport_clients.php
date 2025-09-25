<?php

/**
 * Script to set up Laravel Passport clients for multi-guard authentication
 * Run this script after installing Passport to create personal access clients for all guards
 */

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Laravel\Passport\Client;
use Laravel\Passport\PersonalAccessClient;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Setting up Laravel Passport clients for multi-guard authentication...\n\n";

// Guards and their providers
$guards = [
    'users' => 'Users Personal Access Client',
    'admins' => 'Admins Personal Access Client', 
    'stores' => 'Stores Personal Access Client',
    'deliveries' => 'Deliveries Personal Access Client'
];

foreach ($guards as $provider => $name) {
    echo "Creating personal access client for '{$provider}' provider...\n";
    
    // Check if client already exists
    $existingClient = Client::where('provider', $provider)
        ->where('personal_access_client', true)
        ->first();
    
    if ($existingClient) {
        echo "✓ Personal access client for '{$provider}' already exists (ID: {$existingClient->id})\n";
        continue;
    }
    
    // Create the client
    $client = Client::create([
        'user_id' => null,
        'name' => $name,
        'secret' => \Illuminate\Support\Str::random(40),
        'provider' => $provider,
        'redirect' => 'http://localhost',
        'personal_access_client' => true,
        'password_client' => false,
        'revoked' => false,
    ]);
    
    // Create personal access client record
    PersonalAccessClient::create([
        'client_id' => $client->id,
    ]);
    
    echo "✓ Created personal access client for '{$provider}' (ID: {$client->id})\n";
}

echo "\n✅ All Passport clients have been set up successfully!\n";
echo "Your multi-guard authentication API is now ready to use.\n\n";

echo "Test your API endpoints:\n";
echo "- POST /api/users/register\n";
echo "- POST /api/admins/register\n";
echo "- POST /api/stores/register\n";
echo "- POST /api/deliveries/register\n";
