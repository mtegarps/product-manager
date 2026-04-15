<?php
// Test login via actual HTTP - simulating what a browser does
$baseUrl = 'http://127.0.0.1:8000';

// Step 1: GET login page to get session cookie and CSRF token
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $baseUrl . '/admin/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_COOKIEJAR, '/tmp/cookies.txt');
curl_setopt($ch, CURLOPT_COOKIEFILE, '/tmp/cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "=== Step 1: GET /admin/login ===" . PHP_EOL;
echo "HTTP Code: " . $httpCode . PHP_EOL;

// Extract CSRF token from the HTML
preg_match('/name="csrf-token" content="([^"]+)"/', $response, $csrfMatches);
$csrfToken = $csrfMatches[1] ?? '';
echo "CSRF Token: " . ($csrfToken ?: 'NOT FOUND') . PHP_EOL;

// Extract wire:id 
preg_match('/wire:id="([^"]+)"/', $response, $wireMatches);
$wireId = $wireMatches[1] ?? '';
echo "Wire ID: " . ($wireId ?: 'NOT FOUND') . PHP_EOL;

// Extract the Livewire snapshot
preg_match('/wire:snapshot="([^"]+)"/', $response, $snapMatches);
$snapshotEncoded = $snapMatches[1] ?? '';
echo "Snapshot found: " . ($snapshotEncoded ? 'YES (' . strlen($snapshotEncoded) . ' chars)' : 'NO') . PHP_EOL;

if (!$csrfToken || !$wireId) {
    echo "FATAL: Could not get CSRF token or Wire ID" . PHP_EOL;
    exit(1);
}

// Step 2: Send Livewire update (authenticate) - this is what the browser does
$snapshot = html_entity_decode($snapshotEncoded);

// Modify snapshot to include email and password
$snapshotData = json_decode($snapshot, true);
$snapshotData['data']['data'][0]['email'] = 'admin@admin.com';
$snapshotData['data']['data'][0]['password'] = 'Admin1234';

$updatedSnapshot = json_encode($snapshotData);

$livewirePayload = json_encode([
    '_token' => $csrfToken,
    'components' => [
        [
            'snapshot' => $updatedSnapshot,
            'updates' => new \stdClass(),
            'calls' => [
                [
                    'path' => '',
                    'method' => 'authenticate',
                    'params' => [],
                ]
            ],
        ]
    ],
]);

echo PHP_EOL . "=== Step 2: POST Livewire authenticate ===" . PHP_EOL;

$ch2 = curl_init();
curl_setopt($ch2, CURLOPT_URL, $baseUrl . '/livewire/update');
curl_setopt($ch2, CURLOPT_POST, true);
curl_setopt($ch2, CURLOPT_POSTFIELDS, $livewirePayload);
curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch2, CURLOPT_HEADER, true);
curl_setopt($ch2, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: text/html, application/xhtml+xml',
    'X-Livewire: true',
    'X-CSRF-TOKEN: ' . $csrfToken,
]);
curl_setopt($ch2, CURLOPT_COOKIEFILE, '/tmp/cookies.txt');
curl_setopt($ch2, CURLOPT_COOKIEJAR, '/tmp/cookies.txt');
$response2 = curl_exec($ch2);
$httpCode2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
curl_close($ch2);

echo "HTTP Code: " . $httpCode2 . PHP_EOL;

// Check if redirect (login success) or error
if ($httpCode2 === 302 || $httpCode2 === 303) {
    echo "RESULT: LOGIN SUCCESS (redirect)" . PHP_EOL;
} else {
    // Check for error in response
    if (str_contains($response2, 'credentials do not match')) {
        echo "RESULT: LOGIN FAILED - credentials do not match" . PHP_EOL;
    } elseif (str_contains($response2, 'redirect')) {
        echo "RESULT: LOGIN SUCCESS (redirect in response)" . PHP_EOL;
    } else {
        echo "RESULT: UNKNOWN" . PHP_EOL;
    }
    
    // Show relevant part of response body
    $headerSize = curl_getinfo($ch2, CURLINFO_HEADER_SIZE) ?: 0;
    $body = substr($response2, $headerSize);
    // Show just the first 2000 chars of body for debugging
    echo PHP_EOL . "Response body (first 2000 chars):" . PHP_EOL;
    echo substr($body, 0, 2000) . PHP_EOL;
}

// cleanup
@unlink('/tmp/cookies.txt');
