<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Srmklive\PayPal\Services\PayPal as PayPalClient;

try {
    $provider = new PayPalClient;
    $provider->setApiCredentials(config('paypal'));
    $token = $provider->getAccessToken();
    echo "=== Access Token Result ===\n";
    echo gettype($token) . "\n";
    if (is_array($token)) {
        echo json_encode($token, JSON_PRETTY_PRINT) . "\n";
    }
    else {
        echo substr($token, 0, 60) . "...\n";
    }

    // Intentar crear una orden de prueba
    $order = $provider->createOrder([
        'intent' => 'CAPTURE',
        'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'MXN',
                    'value' => '10.00',
                ],
                'description' => 'Test',
            ]],
        'application_context' => [
            'shipping_preference' => 'NO_SHIPPING',
            'user_action' => 'PAY_NOW',
        ],
    ]);
    echo "\n=== Order Result ===\n";
    echo json_encode($order, JSON_PRETTY_PRINT) . "\n";
}
catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
