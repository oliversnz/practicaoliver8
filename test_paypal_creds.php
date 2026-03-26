<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$clientId = 'AcyDMveIXlYdgyUIDgELr-DgmQ8641QqWRvx329qWg-v1tzn0_10GwHdUdKOPA7iEePaCfZtcdAhGM9-';
$clientSecretBase = 'EBCL88rwz9O6XHug42I7TMEB33iqPAzYbpGSvLON0Q7Hq3xGDa468BtC55iJc3ElSxinADIUM2tU_TWo';

function testCreds($id, $secret, $baseURL) {
    $response = Illuminate\Support\Facades\Http::withBasicAuth($id, $secret)
        ->asForm()
        ->post("{$baseURL}/v1/oauth2/token", [
            'grant_type' => 'client_credentials',
        ]);
    return $response->successful();
}

$secrets = [
    $clientSecretBase,
    str_replace('ElSxin', 'EISxin', $clientSecretBase),
    str_replace('ADIUM2tU', 'ADlUM2tU', $clientSecretBase),
];

echo "Testing on REST API LIVE endpoint...\n";
foreach ($secrets as $sec) {
    if (testCreds($clientId, $sec, 'https://api-m.paypal.com')) {
        echo "SUCCESS ON LIVE API: \n$sec\n";
        exit(0);
    }
}
echo "Failed on live endpoint.\n";

echo "Generating combinations of 0/O, I/1/l for Sandbox API...\n";
// Let's replace 'O' with '0' and vice versa for the suspicious ones.
// z9O6 -> z906
// LON0Q -> LONOQ
// TWo -> TW0
// lJc3 -> iJc3 -> IJc3
$combinations = [];
// This is tedious, let's do a few manually.
$baseId = $clientId;

$sec1 = str_replace('rwz9O6', 'rwz906', $clientSecretBase);
$sec2 = str_replace('LON0Q', 'LONOQ', $clientSecretBase);
$sec3 = str_replace('TWo', 'TW0', $clientSecretBase);

$secVars = [$clientSecretBase, $sec1, $sec2, $sec3];

foreach ($secVars as $sec) {
    if (testCreds($clientId, $sec, 'https://api-m.sandbox.paypal.com')) {
        echo "SUCCESS ON SANDBOX API: \n$sec\n";
        exit(0);
    }
    // and with EISxin
    $sec_fix = str_replace('ElSxin', 'EISxin', $sec);
    if (testCreds($clientId, $sec_fix, 'https://api-m.sandbox.paypal.com')) {
        echo "SUCCESS ON SANDBOX API: \n$sec_fix\n";
        exit(0);
    }
}

echo "None worked.\n";
