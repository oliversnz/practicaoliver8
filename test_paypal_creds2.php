<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$clientId = env('PAYPAL_SANDBOX_CLIENT_ID');
$clientSecret = env('PAYPAL_SANDBOX_CLIENT_SECRET');
$baseURL = 'https://api-m.sandbox.paypal.com';

echo "Testing credentials from .env...\n";
echo "ID: $clientId\n";
echo "Secret: $clientSecret\n";

$response = Illuminate\Support\Facades\Http::withBasicAuth($clientId, $clientSecret)
    ->asForm()
    ->post("{$baseURL}/v1/oauth2/token", [
        'grant_type' => 'client_credentials',
    ]);

if ($response->successful()) {
    echo "SUCCESS! Access Token retrieved.\n";
} else {
    echo "FAILED!\n";
    echo $response->body() . "\n";
}
